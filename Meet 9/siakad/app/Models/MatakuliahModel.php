<?php

namespace App\Models;

use CodeIgniter\Model;

class MatakuliahModel extends Model
{
    protected $table         = 'matakuliah';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['prodi_id', 'dosen_id', 'kode', 'nama', 'sks', 'semester', 'kuota', 'jadwal'];

    public function withRelasi(?int $dosenId = null): array
    {
        $builder = $this->select('matakuliah.*, prodi.nama AS nama_prodi, dosen.nama AS nama_dosen')
            ->join('prodi', 'prodi.id = matakuliah.prodi_id')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id')
            ->orderBy('matakuliah.kode', 'ASC');

        if ($dosenId !== null) {
            $builder->where('matakuliah.dosen_id', $dosenId);
        }

        return $builder->findAll();
    }
}
