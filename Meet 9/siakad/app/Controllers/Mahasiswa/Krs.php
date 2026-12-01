<?php

namespace App\Controllers\Mahasiswa;

use App\Controllers\BaseController;
use App\Models\KrsModel;
use App\Models\MahasiswaModel;
use App\Models\MatakuliahModel;

class Krs extends BaseController
{
    public function index()
    {
        $mhs      = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $akademik = config('Akademik');
        $periode  = $akademik->periodeAktif;
        $krsModel = new KrsModel();

        $diambil   = $mhs ? $krsModel->daftarKrsMahasiswa((int) $mhs['id'], $periode) : [];
        $diambilId = array_map(static fn ($r) => (int) $r['matakuliah_id'], $diambil);
        $sksAktif  = array_sum(array_map(static fn ($r) => (int) $r['sks'], $diambil));

        $katalog = (new MatakuliahModel())->withRelasi();
        foreach ($katalog as &$mk) {
            $mk['terisi']        = $krsModel->hitungPeserta((int) $mk['id'], $periode);
            $mk['sudah_diambil'] = in_array((int) $mk['id'], $diambilId, true);
        }
        unset($mk);

        return view('mahasiswa/krs', [
            'title'    => 'Pengisian KRS | SIAKAD Mahasiswa',
            'periode'  => $periode,
            'batasSks' => $akademik->batasSks,
            'sksAktif' => $sksAktif,
            'diambil'  => $diambil,
            'katalog'  => $katalog,
        ]);
    }

    public function simpan()
    {
        $mhs      = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $akademik = config('Akademik');
        $periode  = $akademik->periodeAktif;
        $pilihan  = (array) $this->request->getPost('matakuliah_ids');

        if (! $mhs || $pilihan === []) {
            return redirect()->back()->with('error', 'Pilih minimal satu mata kuliah untuk diajukan ke KRS.');
        }

        $krsModel    = new KrsModel();
        $matkulModel = new MatakuliahModel();
        $diambil     = $krsModel->daftarKrsMahasiswa((int) $mhs['id'], $periode);
        $sksSaatIni  = array_sum(array_map(static fn ($r) => (int) $r['sks'], $diambil));

        $sksBaru     = 0;
        $akanSimpan  = [];
        $galat       = [];

        foreach ($pilihan as $mkIdRaw) {
            $mkId   = (int) $mkIdRaw;
            $matkul = $matkulModel->find($mkId);
            if (! $matkul) {
                continue;
            }
            if ($krsModel->sudahAmbil((int) $mhs['id'], $mkId, $periode)) {
                $galat[] = $matkul['nama'] . ' sudah tercatat di KRS periode ini.';
                continue;
            }
            $terisi = $krsModel->hitungPeserta($mkId, $periode);
            if ($terisi >= (int) $matkul['kuota']) {
                $galat[] = 'Kuota kelas ' . $matkul['nama'] . ' penuh (' . $terisi . '/' . $matkul['kuota'] . ').';
                continue;
            }
            $sksBaru      += (int) $matkul['sks'];
            $akanSimpan[] = $mkId;
        }

        if ($sksSaatIni + $sksBaru > $akademik->batasSks) {
            $galat[] = 'Total SKS (' . ($sksSaatIni + $sksBaru) . ' SKS) melebihi batas maksimal ' . $akademik->batasSks . ' SKS.';
        }

        if ($galat !== []) {
            return redirect()->back()->with('error', implode(' ', $galat));
        }

        foreach ($akanSimpan as $mkId) {
            $krsModel->insert([
                'mahasiswa_id'  => (int) $mhs['id'],
                'matakuliah_id' => $mkId,
                'periode'       => $periode,
            ]);
        }

        return redirect()->to('/mahasiswa/krs')->with('success', count($akanSimpan) . ' mata kuliah berhasil ditambahkan ke KRS.');
    }

    public function hapus(int $krsId)
    {
        $mhs      = (new MahasiswaModel())->findByUserId((int) session()->get('user_id'));
        $krsModel = new KrsModel();
        $row      = $krsModel->find($krsId);

        if (! $mhs || ! $row || (int) $row['mahasiswa_id'] !== (int) $mhs['id']) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Item KRS tidak ditemukan.');
        }
        if ($row['nilai_angka'] !== null) {
            return redirect()->to('/mahasiswa/krs')->with('error', 'Mata kuliah yang sudah dinilai tidak dapat dibatalkan.');
        }

        $krsModel->delete($krsId);

        return redirect()->to('/mahasiswa/krs')->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }
}
