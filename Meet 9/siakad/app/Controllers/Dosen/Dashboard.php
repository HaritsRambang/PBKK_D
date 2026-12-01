<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $dosen   = (new DosenModel())->where('user_id', (int) session()->get('user_id'))->first();
        $periode = config('Akademik')->periodeAktif;
        $kelas   = $dosen ? (new MatakuliahModel())->withRelasi((int) $dosen['id']) : [];
        $krsModel = new KrsModel();

        foreach ($kelas as &$mk) {
            $mk['jumlah_peserta'] = $krsModel->hitungPeserta((int) $mk['id'], $periode);
        }
        unset($mk);

        $jmlWali = $dosen ? count((new MahasiswaModel())->withRelasi((int) $dosen['id'])) : 0;

        return view('dosen/dashboard', [
            'title'   => 'Kelas Diampu | SIAKAD Dosen',
            'dosen'   => $dosen,
            'periode' => $periode,
            'kelas'   => $kelas,
            'jmlWali' => $jmlWali,
        ]);
    }
}
