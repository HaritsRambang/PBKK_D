<?php

namespace App\Controllers;

use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    public function index()
    {
        $orders = (new OrderModel())
            ->where('user_id', (int) session()->get('user_id'))
            ->orderBy('id', 'DESC')
            ->findAll();

        return view('shop/pesanan_index', [
            'title'  => 'Riwayat Pesanan | KopiLoka',
            'orders' => $orders,
        ]);
    }

    public function detail(int $id)
    {
        $order = (new OrderModel())->find($id);
        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Pesanan tidak ditemukan.');
        }

        return view('shop/pesanan_detail', [
            'title' => 'Pesanan ' . $order['invoice'] . ' | KopiLoka',
            'order' => $order,
            'items' => (new OrderItemModel())->where('order_id', $id)->findAll(),
        ]);
    }

    public function uploadBukti(int $id)
    {
        $model = new OrderModel();
        $order = $model->find($id);
        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Pesanan tidak ditemukan.');
        }

        if (! $this->validate(['bukti_bayar' => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|mime_in[bukti_bayar,image/jpg,image/jpeg,image/png,image/webp]|max_size[bukti_bayar,2048]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file   = $this->request->getFile('bukti_bayar');
        $folder = WRITEPATH . 'uploads/bukti';
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }
        $nama = 'bukti_' . $file->getRandomName();
        $file->move($folder, $nama);

        $model->update($id, [
            'bukti_bayar' => $nama,
            'status'      => 'menunggu_verifikasi',
        ]);

        return redirect()->to('/pesanan/' . $id)->with('success', 'Bukti transfer berhasil diunggah dan menunggu verifikasi admin.');
    }

    public function cancel(int $id)
    {
        $model = new OrderModel();
        $order = $model->find($id);
        if (! $order || (int) $order['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Pesanan tidak ditemukan.');
        }
        if ($order['status'] !== 'menunggu_pembayaran') {
            return redirect()->back()->with('error', 'Pesanan hanya bisa dibatalkan sebelum pembayaran diverifikasi.');
        }

        $res = $model->ubahStatus($id, 'dibatalkan');

        return redirect()->to('/pesanan/' . $id)->with($res['ok'] ? 'success' : 'error', $res['pesan']);
    }
}
