<?php

namespace App\Models;

use CodeIgniter\Model;

class DosenModel extends Model
{
    protected $table         = 'dosen';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'prodi_id', 'nidn', 'nama', 'keahlian'];

    public function withProdi(): array
    {
        return $this->select('dosen.*, prodi.nama AS nama_prodi')
            ->join('prodi', 'prodi.id = dosen.prodi_id')
            ->orderBy('dosen.nama', 'ASC')
            ->findAll();
    }
}
