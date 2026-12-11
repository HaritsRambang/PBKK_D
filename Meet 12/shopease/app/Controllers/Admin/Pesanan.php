<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderItemModel;
use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pesanan extends BaseController
{
    public function pembayaran()
    {
        $model = new OrderModel();
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $model->groupStart()->like('invoice', $q)->orLike('nama_penerima', $q)->groupEnd();
        }
        return view('admin/pesanan_index', [
            'title' => 'Antrean Verifikasi | ShopEase',
            'status' => 'menunggu_verifikasi',
            'orders' => $model->where('status', 'menunggu_verifikasi')->orderBy('id', 'DESC')->paginate(10, 'pesanan'),
            'pager' => $model->pager,
            'q' => $q,
            'verificationQueue' => true,
        ]);
    }

    public function index()
    {
        $status = trim((string) $this->request->getGet('status'));
        $model  = new OrderModel();
        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') $model->groupStart()->like('invoice', $q)->orLike('nama_penerima', $q)->groupEnd();
        if ($status !== '') {
            $model->where('status', $status);
        }

        return view('admin/pesanan_index', [
            'title'  => 'Kelola Pesanan | ShopEase Admin',
            'orders' => $model->orderBy('id', 'DESC')->paginate(10, 'pesanan'),
            'pager' => $model->pager,
            'q' => $q,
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
            'title'   => 'Pesanan ' . $order['invoice'] . ' | ShopEase Admin',
            'order'   => $order,
            'items'   => (new OrderItemModel())->where('order_id', $id)->findAll(),
            'events' => (new OrderModel())->events($id),
            'allowed' => array_values(array_filter(OrderModel::ALUR[$order['status']] ?? [], static fn ($s) => session()->get('role') === 'admin' ? $s !== 'menunggu_verifikasi' : in_array($s, ['dikirim', 'selesai'], true))),
        ]);
    }

    public function updateStatus(int $id)
    {
        $statusBaru = (string) $this->request->getPost('status');
        $resi       = trim((string) $this->request->getPost('nomor_resi'));
        $res        = (new OrderModel())->ubahStatus($id, $statusBaru, $resi ?: null, trim((string) $this->request->getPost('catatan')), trim((string) $this->request->getPost('kurir')));

        return redirect()->to('/admin/pesanan/' . $id)->with($res['ok'] ? 'success' : 'error', $res['pesan']);
    }
}
