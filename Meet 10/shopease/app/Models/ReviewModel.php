<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table         = 'reviews';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $allowedFields = ['user_id', 'produk_id', 'rating', 'komentar', 'created_at'];

    public function forProduk(int $produkId): array
    {
        return $this->select('reviews.*, users.nama AS nama_user')
            ->join('users', 'users.id = reviews.user_id')
            ->where('reviews.produk_id', $produkId)
            ->orderBy('reviews.id', 'DESC')
            ->findAll();
    }

    public function terbaru(int $limit = 6): array
    {
        return $this->select('reviews.*, users.nama AS nama_user, produk.nama AS nama_produk, produk.slug')
            ->join('users', 'users.id = reviews.user_id')
            ->join('produk', 'produk.id = reviews.produk_id')
            ->orderBy('reviews.id', 'DESC')
            ->findAll($limit);
    }
}
