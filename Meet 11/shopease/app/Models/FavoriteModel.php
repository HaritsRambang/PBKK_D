<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table         = 'favorites';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'produk_id', 'created_at'];

    public function idsByUser(int $userId): array
    {
        $rows = $this->select('produk_id')->where('user_id', $userId)->findAll();

        return array_map(static fn ($r) => (int) $r['produk_id'], $rows);
    }
}
