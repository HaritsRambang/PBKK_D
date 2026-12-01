<?php

namespace App\Models;

use CodeIgniter\Model;

class OrderModel extends Model
{
    public const ALUR = [
        'menunggu_pembayaran' => ['menunggu_verifikasi', 'dibatalkan'],
        'menunggu_verifikasi' => ['diproses', 'menunggu_pembayaran', 'dibatalkan'],
        'diproses'            => ['dikirim', 'dibatalkan'],
        'dikirim'             => ['selesai'],
        'selesai'             => [],
        'dibatalkan'          => [],
    ];

    protected $table         = 'orders';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'invoice', 'user_id', 'nama_penerima', 'no_hp', 'alamat_pengiriman',
        'subtotal', 'ongkir', 'total', 'status', 'bukti_bayar', 'nomor_resi',
    ];

    public function generateInvoice(): string
    {
        $prefix = 'KL-' . date('Ymd') . '-';
        $last   = $this->select('invoice')->like('invoice', $prefix, 'after')->orderBy('invoice', 'DESC')->first();
        $next   = $last ? ((int) substr($last['invoice'], strlen($prefix)) + 1) : 1;

        return $prefix . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }

    public function ubahStatus(int $orderId, string $statusBaru, ?string $resi = null): array
    {
        $order = $this->find($orderId);
        if (! $order) {
            return ['ok' => false, 'pesan' => 'Pesanan tidak ditemukan.'];
        }

        $allowed = self::ALUR[$order['status']] ?? [];
        if (! in_array($statusBaru, $allowed, true)) {
            return ['ok' => false, 'pesan' => 'Perubahan status dari ' . $order['status'] . ' ke ' . $statusBaru . ' tidak diizinkan oleh alur pesanan.'];
        }

        $db = db_connect();
        $db->transStart();

        if ($statusBaru === 'dibatalkan') {
            $items = (new OrderItemModel())->where('order_id', $orderId)->findAll();
            foreach ($items as $it) {
                if (! empty($it['produk_id'])) {
                    $db->table('produk')
                        ->set('stok', 'stok + ' . (int) $it['qty'], false)
                        ->where('id', (int) $it['produk_id'])
                        ->update();
                }
            }
        }

        $update = ['status' => $statusBaru];
        if ($resi !== null && $resi !== '') {
            $update['nomor_resi'] = $resi;
        }
        $this->update($orderId, $update);
        $db->transComplete();

        if (! $db->transStatus()) {
            return ['ok' => false, 'pesan' => 'Gagal memperbarui status pesanan.'];
        }

        return ['ok' => true, 'pesan' => 'Status pesanan diperbarui menjadi ' . str_replace('_', ' ', $statusBaru) . '.'];
    }
}
