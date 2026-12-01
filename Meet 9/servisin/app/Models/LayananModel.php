<?php

namespace App\Models;

use CodeIgniter\Model;

class LayananModel extends Model
{
    protected $table         = 'layanan';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'nama_layanan', 'slug', 'kategori', 'harga',
        'estimasi_jam', 'deskripsi', 'foto', 'is_aktif',
    ];

    protected $validationRules = [
        'nama_layanan' => 'required|min_length[3]|max_length[120]',
        'kategori'     => 'required|in_list[Berkala,Mesin,Kaki-kaki,Kelistrikan]',
        'harga'        => 'required|integer|greater_than[0]',
        'estimasi_jam' => 'required|decimal|greater_than[0]',
        'deskripsi'    => 'required|min_length[10]',
    ];

    protected $validationMessages = [
        'nama_layanan' => [
            'required'   => 'Nama layanan wajib diisi.',
            'min_length' => 'Nama layanan minimal 3 karakter.',
        ],
        'kategori' => [
            'required' => 'Kategori wajib dipilih.',
            'in_list'  => 'Kategori tidak valid.',
        ],
        'harga' => [
            'required'     => 'Harga wajib diisi.',
            'integer'      => 'Harga harus berupa angka bulat.',
            'greater_than' => 'Harga harus lebih besar dari nol.',
        ],
        'estimasi_jam' => [
            'required'     => 'Estimasi durasi wajib diisi.',
            'greater_than' => 'Estimasi durasi harus lebih dari nol.',
        ],
        'deskripsi' => [
            'required'   => 'Deskripsi layanan wajib diisi.',
            'min_length' => 'Deskripsi minimal 10 karakter.',
        ],
    ];

    public function generateSlug(string $nama, ?int $ignoreId = null): string
    {
        $base = url_title($nama, '-', true);
        $slug = $base;
        $num  = 2;

        while (true) {
            $builder = $this->where('slug', $slug);
            if ($ignoreId !== null) {
                $builder->where('id !=', $ignoreId);
            }
            if ($builder->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $num;
            $num++;
        }
    }
}
