<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;

class Checkout extends BaseController
{
    public function index()
    {
        $cart = Cart::hydrate();
        if ($cart['items'] === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang belanja masih kosong.');
        }

        $addresses = (new \App\Models\AddressModel())->where('user_id', session()->get('user_id'))->findAll();
        $cart['addresses'] = $addresses;
        $cart['address'] = [];
        foreach ($addresses as $address) {
            if ((int) $address['id'] === (int) $this->request->getGet('alamat')) $cart['address'] = $address;
        }
        $cart['checkoutToken'] = bin2hex(random_bytes(24));
        session()->set('checkout_token', $cart['checkoutToken']);
        $cart['title'] = 'Checkout Pesanan | ShopEase';

        return view('shop/checkout', $cart);
    }

    public function saveAddress()
    {
        if (!$this->validate(['nama_penerima' => 'required|min_length[3]|max_length[100]', 'no_hp' => 'required|min_length[9]|max_length[20]', 'alamat_pengiriman' => 'required|min_length[10]|max_length[1000]'])) return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        $id = (new \App\Models\AddressModel())->insert(['user_id' => session()->get('user_id'), 'nama_penerima' => trim((string) $this->request->getPost('nama_penerima')), 'no_hp' => trim((string) $this->request->getPost('no_hp')), 'alamat_pengiriman' => trim((string) $this->request->getPost('alamat_pengiriman'))]);
        return redirect()->to('/checkout?alamat=' . $id)->with('success', 'Alamat tersimpan.');
    }

    public function process()
    {
        $token = (string) session()->get('checkout_token');
        if ($token === '' || !hash_equals($token, (string) $this->request->getPost('checkout_token'))) return redirect()->to('/keranjang')->with('error', 'Form checkout kedaluwarsa atau sudah diproses.');
        $cart = Cart::hydrate();
        if ($cart['items'] === []) {
            return redirect()->to('/keranjang')->with('error', 'Keranjang belanja kosong.');
        }

        $rules = [
            'nama_penerima'     => 'required|min_length[3]|max_length[100]',
            'no_hp'             => 'required|min_length[9]|max_length[20]',
            'alamat_pengiriman' => 'required|min_length[10]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $db         = db_connect();
        $orderModel = new OrderModel();
        $itemModel  = new OrderItemModel();

        $db->transBegin();
        try {
            foreach ($cart['items'] as $item) {
                $db->table('produk')
                    ->set('stok', 'stok - ' . (int) $item['qty'], false)
                    ->where('id', (int) $item['produk_id'])
                    ->where('stok >=', (int) $item['qty'])
                    ->where('is_aktif', 1)
                    ->where('harga', $item['harga'])
                    ->update();

                if ($db->affectedRows() !== 1) {
                    throw new \RuntimeException('Stok tidak mencukupi untuk ' . $item['nama'] . '.');
                }
            }

            $invoice = $orderModel->generateInvoice();
            $orderId = $orderModel->insert([
                'invoice'           => $invoice,
                'user_id'           => (int) session()->get('user_id'),
                'nama_penerima'     => trim((string) $this->request->getPost('nama_penerima')),
                'no_hp'             => trim((string) $this->request->getPost('no_hp')),
                'alamat_pengiriman' => trim((string) $this->request->getPost('alamat_pengiriman')),
                'subtotal'          => $cart['subtotal'],
                'ongkir'            => $cart['ongkir'],
                'total'             => $cart['total'],
                'status'            => 'menunggu_pembayaran',
            ]);

            if (!$orderId) throw new \RuntimeException('Pesanan gagal disimpan.');
            foreach ($cart['items'] as $item) {
                $itemModel->insert([
                    'order_id'    => $orderId,
                    'produk_id'   => $item['produk_id'],
                    'nama_produk' => $item['nama'],
                    'varian'  => $item['varian'],
                    'harga'       => $item['harga'],
                    'qty'         => $item['qty'],
                    'subtotal'    => $item['subtotal'],
                ]);
            }

            $db->table('order_events')->insert(['order_id' => $orderId, 'actor_id' => session()->get('user_id'), 'status_awal' => 'baru', 'status_akhir' => 'menunggu_pembayaran', 'catatan' => 'Checkout berhasil.', 'created_at' => date('Y-m-d H:i:s')]);
            if (!$db->transStatus()) throw new \RuntimeException('Checkout gagal disimpan.');
            $db->transCommit();
            session()->remove('checkout_token');
            session()->remove('cart');

            return redirect()->to('/pesanan/' . $orderId)->with('success', 'Pesanan ' . $invoice . ' berhasil dibuat. Silakan unggah bukti pembayaran.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/keranjang')->with('error', $e->getMessage());
        }
    }
}
