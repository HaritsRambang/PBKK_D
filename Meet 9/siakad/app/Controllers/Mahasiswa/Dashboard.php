<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $mhs     = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $periode = config('Akademik')->periodeAktif;
        $krs     = $mhs ? (new KrsModel())->daftarKrsMahasiswa((int) $mhs['id'], $periode) : [];
        $rekap   = $mhs ? (new KrsModel())->rekapKhs((int) $mhs['id']) : ['ipk' => 0.0, 'total_sks' => 0];
        $sksAktif = array_sum(array_map(static fn ($r) => (int) $r['sks'], $krs));

        return view('mahasiswa/dashboard', [
            'title'    => 'Ringkasan Studi | SIAKAD Mahasiswa',
            'mhs'      => $mhs,
            'periode'  => $periode,
            'krsAktif' => $krs,
            'sksAktif' => $sksAktif,
            'rekap'    => $rekap,
        ]);
    }
}
