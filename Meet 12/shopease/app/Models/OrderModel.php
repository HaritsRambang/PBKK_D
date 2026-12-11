<?php
namespace App\Models;
use CodeIgniter\Model;

class OrderModel extends Model
{
    public const ALUR = [
        'menunggu_pembayaran' => ['menunggu_verifikasi', 'dibatalkan'],
        'menunggu_verifikasi' => ['diproses', 'menunggu_pembayaran', 'dibatalkan'],
        'diproses' => ['dikirim', 'dibatalkan'],
        'dikirim' => ['selesai'], 'selesai' => [], 'dibatalkan' => [],
    ];
    protected $table = 'orders';
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['invoice', 'user_id', 'nama_penerima', 'no_hp', 'alamat_pengiriman',
        'subtotal', 'ongkir', 'total', 'status', 'bukti_bayar', 'nomor_resi', 'kurir',
        'catatan_pembayaran', 'verified_by', 'verified_at'];

    public function generateInvoice(): string
    {
        return 'SE-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(4)));
    }
    public function events(int $id): array
    {
        return $this->db->table('order_events')->where('order_id', $id)->orderBy('id')->get()->getResultArray();
    }
    public function ubahStatus(int $id, string $next, ?string $resi = null, string $note = '', ?string $kurir = null, ?string $proof = null): array
    {
        $role = session()->get('role');
        $actor = (int) session()->get('user_id');
        $db = $this->db;
        $db->transBegin();
        try {
            // Kunci baris agar pembatalan bersamaan tidak mengembalikan stok dua kali.
            $order = $db->query('SELECT * FROM orders WHERE id = ? FOR UPDATE', [$id])->getRowArray();
            if (! $order || ! in_array($next, self::ALUR[$order['status']] ?? [], true)) {
                throw new \RuntimeException('Transisi status pesanan tidak diizinkan.');
            }
            $owner = $role === 'pembeli' && (int) $order['user_id'] === $actor;
            $buyerAction = $owner && $order['status'] === 'menunggu_pembayaran' && in_array($next, ['menunggu_verifikasi', 'dibatalkan'], true);
            $operatorAction = $role === 'operator' && in_array($next, ['dikirim', 'selesai'], true);
            if ($role !== 'admin' && ! $buyerAction && ! $operatorAction) {
                throw new \RuntimeException('Peran Anda tidak berhak menjalankan aksi ini.');
            }
            $now = date('Y-m-d H:i:s');
            $update = ['status' => $next, 'updated_at' => $now];
            if ($next === 'menunggu_verifikasi') {
                if (! $owner || ! $proof) throw new \RuntimeException('Bukti transfer harus diunggah oleh pemilik pesanan.');
                $update['bukti_bayar'] = $proof;
                $update['catatan_pembayaran'] = null;
            }
            if ($order['status'] === 'menunggu_verifikasi' && in_array($next, ['diproses', 'menunggu_pembayaran'], true)) {
                if ($role !== 'admin' || ! $order['bukti_bayar']) throw new \RuntimeException('Verifikasi memerlukan admin dan bukti transfer.');
                if ($next === 'menunggu_pembayaran' && trim($note) === '') throw new \RuntimeException('Alasan penolakan wajib diisi.');
                $update['catatan_pembayaran'] = $note;
                $update['verified_by'] = $actor;
                $update['verified_at'] = date('Y-m-d H:i:s');
            }
            if ($next === 'dikirim') {
                if (! trim((string) $resi) || ! trim((string) $kurir) || strlen($resi) > 60 || strlen($kurir) > 40) {
                    throw new \RuntimeException('Isi kurir (maks. 40 karakter) dan resi (maks. 60 karakter).');
                }
                $update['nomor_resi'] = trim($resi);
                $update['kurir'] = trim($kurir);
                $update['shipped_at'] = $now;
            }
            if ($next === 'selesai') {
                $update['completed_at'] = $now;
            }
            if (strlen($note) > 500) throw new \RuntimeException('Catatan maksimal 500 karakter.');
            if ($next === 'dibatalkan') {
                foreach ((new OrderItemModel())->where('order_id', $id)->findAll() as $item) {
                    if ($item['produk_id']) $db->table('produk')->where('id', $item['produk_id'])->set('stok', 'stok + ' . (int) $item['qty'], false)->update();
                }
            }
            $db->table('orders')->where('id', $id)->update($update);
            $db->table('order_events')->insert(['order_id' => $id, 'actor_id' => $actor,
                'status_awal' => $order['status'], 'status_akhir' => $next, 'catatan' => $note,
                'created_at' => $now]);
            if (! $db->transStatus()) throw new \RuntimeException('Pembaruan database gagal.');
            $db->transCommit();
            return ['ok' => true, 'pesan' => 'Status diperbarui menjadi ' . str_replace('_', ' ', $next) . '.'];
        } catch (\Throwable $e) {
            $db->transRollback();
            return ['ok' => false, 'pesan' => $e->getMessage()];
        }
    }
}
