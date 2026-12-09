<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\OrderModel;

class Laporan extends BaseController
{
    public function index()
    {
        $from = (string) ($this->request->getGet('mulai') ?: date('Y-m-01'));
        $to = (string) ($this->request->getGet('akhir') ?: date('Y-m-d'));
        foreach ([$from, $to] as $date) {
            $parsed = \DateTimeImmutable::createFromFormat('!Y-m-d', $date);
            if (! $parsed || $parsed->format('Y-m-d') !== $date) return redirect()->to('/admin/laporan')->with('error', 'Tanggal tidak valid.');
        }
        if ($from > $to) return redirect()->to('/admin/laporan')->with('error', 'Tanggal mulai harus sebelum tanggal akhir.');
        $status = (string) $this->request->getGet('status');
        $model = (new OrderModel())->where('created_at >=', $from . ' 00:00:00')->where('created_at <=', $to . ' 23:59:59');
        if (isset(OrderModel::ALUR[$status])) $model->where('status', $status);
        $orders = $model->orderBy('created_at', 'DESC')->findAll();
        $paid = array_filter($orders, static fn ($o) => in_array($o['status'], ['diproses', 'dikirim', 'selesai'], true));
        $daily = [];
        foreach ($paid as $o) {
            $day = substr($o['created_at'], 0, 10);
            $daily[$day] = ($daily[$day] ?? 0) + (int) $o['subtotal'];
        }
        ksort($daily);
        return view('admin/laporan', ['title' => 'Laporan Penjualan | ShopEase', 'orders' => $orders,
            'from' => $from, 'to' => $to, 'status' => $status, 'daily' => $daily,
            'omzet' => array_sum(array_column($paid, 'subtotal')), 'ongkir' => array_sum(array_column($paid, 'ongkir'))]);
    }
}
