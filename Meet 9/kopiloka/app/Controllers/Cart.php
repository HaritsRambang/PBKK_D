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
                $grind = is_array($entry) ? (string) ($entry['grind'] ?? 'Biji Utuh') : 'Biji Utuh';
                $qty   = min(max(1, $qtyIn), max(0, (int) $p['stok']));
                if ($qty <= 0) {
                    continue;
                }
                $line       = $qty * (int) $p['harga'];
                $clean[$id] = ['qty' => $qty, 'grind' => $grind];
                $sub        += $line;
                $items[]    = [
                    'produk_id' => $id,
                    'nama'      => $p['nama'],
                    'slug'      => $p['slug'],
                    'origin'    => $p['origin'],
                    'grind'     => $p['roast_level'] === 'Non-Kopi' ? 'Standar' : $grind,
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
        $data['title'] = 'Keranjang Belanja | KopiLoka';

        return view('shop/keranjang', $data);
    }

    public function add()
    {
        $id    = (int) $this->request->getPost('produk_id');
        $qty   = max(1, (int) $this->request->getPost('qty'));
        $grind = trim((string) $this->request->getPost('grind_size')) ?: 'Biji Utuh';
        $p     = (new ProdukModel())->where('id', $id)->where('is_aktif', 1)->first();

        if (! $p || (int) $p['stok'] <= 0) {
            return redirect()->back()->with('error', 'Stok produk sedang kosong.');
        }

        $cart      = (array) (session()->get('cart') ?? []);
        $prevQty   = isset($cart[$id]) ? (is_array($cart[$id]) ? (int) $cart[$id]['qty'] : (int) $cart[$id]) : 0;
        $cart[$id] = [
            'qty'   => min($prevQty + $qty, (int) $p['stok']),
            'grind' => $p['roast_level'] === 'Non-Kopi' ? 'Standar' : $grind,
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
                $grind     = is_array($cart[$id] ?? null) ? ($cart[$id]['grind'] ?? 'Biji Utuh') : 'Biji Utuh';
                $cart[$id] = ['qty' => $q, 'grind' => $grind];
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
