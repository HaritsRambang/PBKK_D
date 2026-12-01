<?php

namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    protected $table         = 'mahasiswa';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['user_id', 'prodi_id', 'dosen_wali_id', 'nim', 'nama', 'angkatan', 'alamat'];

    public function withRelasi(?int $dosenWaliId = null): array
    {
        $builder = $this->select('mahasiswa.*, prodi.nama AS nama_prodi, dosen.nama AS nama_dosen_wali')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->orderBy('mahasiswa.nim', 'ASC');

        if ($dosenWaliId !== null) {
            $builder->where('mahasiswa.dosen_wali_id', $dosenWaliId);
        }

        return $builder->findAll();
    }

    public function findByUserId(int $userId): ?array
    {
        return $this->select('mahasiswa.*, prodi.nama AS nama_prodi, prodi.fakultas, dosen.nama AS nama_dosen_wali')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->join('dosen', 'dosen.id = mahasiswa.dosen_wali_id', 'left')
            ->where('mahasiswa.user_id', $userId)
            ->first();
    }
}
