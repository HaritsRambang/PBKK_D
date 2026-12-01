<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;
use App\Models\ProdiModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $periode  = config('Akademik')->periodeAktif;
        $krsModel = new KrsModel();
        $mhsModel = new MahasiswaModel();

        // Distribusi nilai real dari tabel krs
        $allKrs = $krsModel->select('krs.*, matakuliah.kode, matakuliah.nama AS nama_mk')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->findAll();

        $distribusi = ['A' => 0, 'AB' => 0, 'B' => 0, 'BC' => 0, 'C' => 0, 'D/E' => 0];
        $perMk      = [];
        $sumAngka   = 0.0;
        $cntDinilai = 0;

        foreach ($allKrs as $r) {
            if ($r['nilai_angka'] !== null) {
                $cntDinilai++;
                $sumAngka += (float) $r['nilai_angka'];
                $h = (string) $r['nilai_huruf'];
                if (isset($distribusi[$h])) {
                    $distribusi[$h]++;
                } else {
                    $distribusi['D/E']++;
                }

                $kode = $r['kode'];
                if (! isset($perMk[$kode])) {
                    $perMk[$kode] = ['sum' => 0.0, 'cnt' => 0];
                }
                $perMk[$kode]['sum'] += (float) $r['nilai_angka'];
                $perMk[$kode]['cnt']++;
            }
        }

        $avgPerMk = [];
        foreach ($perMk as $kode => $v) {
            $avgPerMk[$kode] = round($v['sum'] / $v['cnt'], 1);
        }

        // Top mahasiswa berdasarkan IPK real
        $mhsList = $mhsModel->withRelasi();
        $topMhs  = [];
        foreach ($mhsList as $m) {
            $rekap    = $krsModel->rekapKhs((int) $m['id']);
            $topMhs[] = [
                'nama' => $m['nama'],
                'nim'  => $m['nim'],
                'ipk'  => $rekap['ipk'],
                'sks'  => $rekap['total_sks'],
            ];
        }
        usort($topMhs, static fn ($a, $b) => $b['ipk'] <=> $a['ipk']);

        return view('admin/dashboard', [
            'title'       => 'Ringkasan Akademik | SIAKAD Admin',
            'periode'     => $periode,
            'jmlMhs'      => count($mhsList),
            'jmlDosen'    => (new DosenModel())->countAllResults(),
            'jmlMatkul'   => (new MatakuliahModel())->countAllResults(),
            'jmlProdi'    => (new ProdiModel())->countAllResults(),
            'rataNilai'   => $cntDinilai > 0 ? round($sumAngka / $cntDinilai, 1) : 0.0,
            'distribusi'  => $distribusi,
            'avgPerMk'    => $avgPerMk,
            'topMhs'      => array_slice($topMhs, 0, 5),
            'krsTerbaru'  => $krsModel
                ->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mhs, matakuliah.kode, matakuliah.nama AS nama_mk, matakuliah.sks')
                ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
                ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
                ->orderBy('krs.id', 'DESC')
                ->findAll(8),
        ]);
    }
}
