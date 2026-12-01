<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kode_booking', 'user_id', 'layanan_id', 'plat_nomor', 'tipe_kendaraan',
        'merk_kendaraan', 'tanggal_servis', 'jam_servis', 'keluhan',
        'total_biaya', 'status_servis', 'status_bayar', 'bukti_bayar',
        'nama_mekanik', 'catatan_mekanik',
    ];

    public function generateKode(): string
    {
        $prefix = 'SRV-' . date('Ymd') . '-';
        $last   = $this->select('kode_booking')
            ->like('kode_booking', $prefix, 'after')
            ->orderBy('kode_booking', 'DESC')
            ->first();

        $next = $last ? ((int) substr($last['kode_booking'], strlen($prefix)) + 1) : 1;

        return $prefix . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
    }

    public function withRelasi(?int $userId = null, ?string $status = null): array
    {
        $builder = $this->select('bookings.*, users.nama AS nama_pelanggan, users.no_hp, layanan.nama_layanan, layanan.kategori')
            ->join('users', 'users.id = bookings.user_id')
            ->join('layanan', 'layanan.id = bookings.layanan_id')
            ->orderBy('bookings.created_at', 'DESC');

        if ($userId !== null) {
            $builder->where('bookings.user_id', $userId);
        }
        if ($status !== null && $status !== '') {
            $builder->where('bookings.status_servis', $status);
        }

        return $builder->findAll();
    }

    public function findDetail(int $id): ?array
    {
        return $this->select('bookings.*, users.nama AS nama_pelanggan, users.no_hp, layanan.nama_layanan, layanan.kategori, layanan.estimasi_jam')
            ->join('users', 'users.id = bookings.user_id')
            ->join('layanan', 'layanan.id = bookings.layanan_id')
            ->where('bookings.id', $id)
            ->first();
    }
}
