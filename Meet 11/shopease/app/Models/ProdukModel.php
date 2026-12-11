<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table         = 'produk';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'kategori_id', 'nama', 'slug', 'merek', 'jenis_produk',
        'berat_gram', 'spesifikasi', 'harga', 'stok', 'deskripsi', 'foto', 'is_aktif',
    ];

    public function terlaris(int $limit = 3): array
    {
        return $this->db->table('order_items i')->select('p.id, p.nama, p.slug, p.foto, p.harga, p.stok, SUM(i.qty) AS terjual')
            ->join('orders o', 'o.id = i.order_id')->join('produk p', 'p.id = i.produk_id')
            ->whereIn('o.status', ['diproses', 'dikirim', 'selesai'])->where('p.is_aktif', 1)
            ->groupBy(['p.id', 'p.nama', 'p.slug', 'p.foto', 'p.harga', 'p.stok'])->orderBy('terjual', 'DESC')->limit($limit)->get()->getResultArray();
    }

    public function generateSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = url_title($nama, '-', true);
        $slug = $base;
        $n    = 2;
        while (true) {
            $b = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $b->where('id !=', $ignoreId);
            }
            if ($b->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $n;
            $n++;
        }
    }
}
