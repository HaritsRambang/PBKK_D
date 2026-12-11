<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class Cart extends BaseController
{
    public const ONGKIR_FLAT       = 18000;
    public const GRATIS_ONGKIR_MIN = 200000;

    public static function hydrate(): array
    {
        $raw   = (array) (session()->get('cart') ?? []);
        $items = [];
        $clean = [];
        $sub   = 0;

        if ($raw !== []) {
            $ids    = array_map('intval', array_keys($raw));
            $produk = (new ProdukModel())->whereIn('id', $ids)->where('is_aktif', 1)->findAll();
            $byId   = [];
            foreach ($produk as $p) {
                $byId[(int) $p['id']] = $p;
            }

            foreach ($raw as $id => $entry) {
                $id = (int) $id;
                if (! isset($byId[$id])) {
                    continue;
                }
                $p     = $byId[$id];
                $qtyIn = is_array($entry) ? (int) ($entry['qty'] ?? 1) : (int) $entry;
                $varian = is_array($entry) ? (string) ($entry['varian'] ?? 'Standar') : 'Standar';
                $qty   = min(max(1, $qtyIn), max(0, (int) $p['stok']));
                if ($qty <= 0) {
                    continue;
                }
                $line       = $qty * (int) $p['harga'];
                $clean[$id] = ['qty' => $qty, 'varian' => $varian];
                $sub        += $line;
                $items[]    = [
                    'produk_id' => $id,
                    'nama'      => $p['nama'],
                    'slug'      => $p['slug'],
                    'merek'    => $p['merek'],
                    'varian'     => $varian,
                    'harga'     => (int) $p['harga'],
                    'stok'      => (int) $p['stok'],
                    'qty'       => $qty,
                    'subtotal'  => $line,
                ];
            }
        }

        session()->set('cart', $clean);
        $ongkir = $sub === 0 ? 0 : ($sub >= self::GRATIS_ONGKIR_MIN ? 0 : self::ONGKIR_FLAT);

        return [
            'items'    => $items,
            'subtotal' => $sub,
            'ongkir'   => $ongkir,
            'total'    => $sub + $ongkir,
        ];
    }

    public function index()
    {
        $data          = self::hydrate();
        $data['title'] = 'Keranjang Belanja | ShopEase';

        return view('shop/keranjang', $data);
    }

    public function add()
    {
        $id    = (int) $this->request->getPost('produk_id');
        $qty   = filter_var($this->request->getPost('qty'), FILTER_VALIDATE_INT);
        if ($qty === false || $qty < 1) return redirect()->back()->with('error', 'Jumlah harus bilangan bulat minimal satu.');
        $varian = trim((string) $this->request->getPost('varian')) ?: 'Standar';
        $p     = (new ProdukModel())->where('id', $id)->where('is_aktif', 1)->first();

        if (! $p || (int) $p['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok produk sedang kosong.');
        }

        $cart      = (array) (session()->get('cart') ?? []);
        $prevQty   = isset($cart[$id]) ? (is_array($cart[$id]) ? (int) $cart[$id]['qty'] : (int) $cart[$id]) : 0;
        if ($prevQty + $qty > (int) $p['stok']) return redirect()->back()->with('error', 'Jumlah melebihi stok tersedia.');
        if (!in_array($varian, ['Standar', 'Hitam', 'Biru', 'Putih'], true)) return redirect()->back()->with('error', 'Pilihan varian tidak valid.');
        $cart[$id] = [
            'qty'   => min($prevQty + $qty, (int) $p['stok']),
            'varian' => $varian,
        ];
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', $p['nama'] . ' ditambahkan ke keranjang.');
    }

    public function update()
    {
        $qtys = (array) $this->request->getPost('qty');
        $cart = (array) (session()->get('cart') ?? []);
        foreach ($qtys as $id => $q) {
            $id = (int) $id;
            $q  = (int) $q;
            if ($q <= 0) {
                unset($cart[$id]);
            } else {
                $varian     = is_array($cart[$id] ?? null) ? ($cart[$id]['varian'] ?? 'Standar') : 'Standar';
                $cart[$id] = ['qty' => $q, 'varian' => $varian];
            }
        }
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Jumlah item di keranjang diperbarui.');
    }

    public function remove(int $produkId)
    {
        $cart = (array) (session()->get('cart') ?? []);
        unset($cart[$produkId]);
        session()->set('cart', $cart);

        return redirect()->to('/keranjang')->with('success', 'Item dihapus dari keranjang.');
    }
}
