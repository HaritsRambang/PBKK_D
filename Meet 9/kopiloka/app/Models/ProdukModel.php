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
        'kategori_id', 'nama', 'slug', 'origin', 'roast_level',
        'berat_gram', 'tasting_note', 'harga', 'stok', 'deskripsi', 'foto', 'is_aktif',
    ];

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
