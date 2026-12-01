<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

class Khs extends BaseController
{
    public function index()
    {
        $mhs   = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $rekap = $mhs ? (new KrsModel())->rekapKhs((int) $mhs['id']) : ['semester' => [], 'total_sks' => 0, 'total_mutu' => 0, 'ipk' => 0.0];

        return view('mahasiswa/khs', [
            'title' => 'Kartu Hasil Studi (KHS) | SIAKAD Mahasiswa',
            'mhs'   => $mhs,
            'rekap' => $rekap,
        ]);
    }

    public function cetak()
    {
        $mhs   = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $rekap = $mhs ? (new KrsModel())->rekapKhs((int) $mhs['id']) : ['semester' => [], 'total_sks' => 0, 'total_mutu' => 0, 'ipk' => 0.0];

        return view('mahasiswa/khs_cetak', [
            'title' => 'Cetak KHS | SIAKAD',
            'mhs'   => $mhs,
            'rekap' => $rekap,
        ]);
    }
}
