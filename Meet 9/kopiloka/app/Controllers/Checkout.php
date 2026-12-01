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

        $cart['title'] = 'Checkout Pesanan | KopiLoka';

        return view('shop/checkout', $cart);
    }

    public function process()
    {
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

            foreach ($cart['items'] as $item) {
                $itemModel->insert([
                    'order_id'    => $orderId,
                    'produk_id'   => $item['produk_id'],
                    'nama_produk' => $item['nama'],
                    'grind_size'  => $item['grind'],
                    'harga'       => $item['harga'],
                    'qty'         => $item['qty'],
                    'subtotal'    => $item['subtotal'],
                ]);
            }

            $db->transCommit();
            session()->remove('cart');

            return redirect()->to('/pesanan/' . $orderId)->with('success', 'Pesanan ' . $invoice . ' berhasil dibuat. Silakan unggah bukti pembayaran.');
        } catch (\Throwable $e) {
            $db->transRollback();

            return redirect()->to('/keranjang')->with('error', $e->getMessage());
        }
    }
}
