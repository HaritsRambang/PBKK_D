<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    public function index()
    {
        $status = trim((string) $this->request->getGet('status'));
        $model  = new OrderModel();
        if ($status !== '') {
            $model->where('status', $status);
        }

        return view('admin/pesanan_index', [
            'title'  => 'Kelola Pesanan | KopiLoka Admin',
            'orders' => $model->orderBy('id', 'DESC')->findAll(),
            'status' => $status,
        ]);
    }

    public function detail(int $id)
    {
        $order = (new OrderModel())->find($id);
        if (! $order) {
            throw new PageNotFoundException('Pesanan tidak ditemukan.');
        }

        return view('admin/pesanan_detail', [
            'title'   => 'Pesanan ' . $order['invoice'] . ' | KopiLoka Admin',
            'order'   => $order,
            'items'   => (new OrderItemModel())->where('order_id', $id)->findAll(),
            'allowed' => OrderModel::ALUR[$order['status']] ?? [],
        ]);
    }

    public function updateStatus(int $id)
    {
        $statusBaru = (string) $this->request->getPost('status');
        $resi       = trim((string) $this->request->getPost('nomor_resi'));
        $res        = (new OrderModel())->ubahStatus($id, $statusBaru, $resi ?: null);

        return redirect()->to('/admin/pesanan/' . $id)->with($res['ok'] ? 'success' : 'error', $res['pesan']);
    }
}
