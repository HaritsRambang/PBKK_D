<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\KrsModel;
use App\Models\MatakuliahModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Nilai extends BaseController
{
    public function form(int $matakuliahId)
    {
        $dosen   = (new DosenModel())->where('user_id', (int) session()->get('user_id'))->first();
        $matkul  = (new MatakuliahModel())->find($matakuliahId);
        $periode = config('Akademik')->periodeAktif;

        if (! $matkul) {
            throw new PageNotFoundException('Mata kuliah tidak ditemukan.');
        }
        if (! $dosen || (int) $matkul['dosen_id'] !== (int) $dosen['id']) {
            return service('response')->setStatusCode(403)->setBody(view('errors/custom_403', ['role' => 'dosen']));
        }

        return view('dosen/nilai_form', [
            'title'   => 'Input Nilai ' . $matkul['kode'] . ' | SIAKAD Dosen',
            'matkul'  => $matkul,
            'periode' => $periode,
            'peserta' => (new KrsModel())->pesertaKelas($matakuliahId, $periode),
        ]);
    }

    public function simpan(int $matakuliahId)
    {
        $dosen  = (new DosenModel())->where('user_id', (int) session()->get('user_id'))->first();
        $matkul = (new MatakuliahModel())->find($matakuliahId);

        if (! $matkul || ! $dosen || (int) $matkul['dosen_id'] !== (int) $dosen['id']) {
            return service('response')->setStatusCode(403)->setBody(view('errors/custom_403', ['role' => 'dosen']));
        }

        $nilaiInput = (array) $this->request->getPost('nilai');
        $akademik   = config('Akademik');
        $krsModel   = new KrsModel();
        $tersimpan  = 0;

        foreach ($nilaiInput as $krsId => $angkaRaw) {
            if ($angkaRaw === '' || $angkaRaw === null) {
                continue;
            }
            $angka = (float) $angkaRaw;
            if ($angka < 0 || $angka > 100) {
                continue;
            }
            $krs = $krsModel->find((int) $krsId);
            if (! $krs || (int) $krs['matakuliah_id'] !== $matakuliahId) {
                continue;
            }
            $hasil = $akademik->konversi($angka);
            $krsModel->update((int) $krsId, [
                'nilai_angka' => $angka,
                'nilai_huruf' => $hasil['huruf'],
                'bobot'       => $hasil['bobot'],
            ]);
            $tersimpan++;
        }

        return redirect()->to('/dosen/kelas/' . $matakuliahId . '/nilai')->with('success', $tersimpan . ' nilai mahasiswa berhasil diperbarui dan dikonversi otomatis.');
    }
}
