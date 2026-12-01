<?php

namespace App\Models;

use CodeIgniter\Model;

class KrsModel extends Model
{
    protected $table         = 'krs';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['mahasiswa_id', 'matakuliah_id', 'periode', 'nilai_angka', 'nilai_huruf', 'bobot'];

    public function pesertaKelas(int $matakuliahId, string $periode): array
    {
        return $this->select('krs.*, mahasiswa.nim, mahasiswa.nama AS nama_mahasiswa, prodi.nama AS nama_prodi')
            ->join('mahasiswa', 'mahasiswa.id = krs.mahasiswa_id')
            ->join('prodi', 'prodi.id = mahasiswa.prodi_id')
            ->where('krs.matakuliah_id', $matakuliahId)
            ->where('krs.periode', $periode)
            ->orderBy('mahasiswa.nim', 'ASC')
            ->findAll();
    }

    public function hitungPeserta(int $matakuliahId, string $periode): int
    {
        return $this->where('matakuliah_id', $matakuliahId)
            ->where('periode', $periode)
            ->countAllResults();
    }

    public function sudahAmbil(int $mahasiswaId, int $matakuliahId, string $periode): bool
    {
        return $this->where([
            'mahasiswa_id'  => $mahasiswaId,
            'matakuliah_id' => $matakuliahId,
            'periode'       => $periode,
        ])->countAllResults() > 0;
    }

    public function daftarKrsMahasiswa(int $mahasiswaId, ?string $periode = null): array
    {
        $builder = $this->select('krs.*, matakuliah.kode, matakuliah.nama AS nama_matkul, matakuliah.sks, matakuliah.jadwal, dosen.nama AS nama_dosen')
            ->join('matakuliah', 'matakuliah.id = krs.matakuliah_id')
            ->join('dosen', 'dosen.id = matakuliah.dosen_id')
            ->where('krs.mahasiswa_id', $mahasiswaId)
            ->orderBy('krs.periode', 'DESC')
            ->orderBy('matakuliah.kode', 'ASC');

        if ($periode !== null) {
            $builder->where('krs.periode', $periode);
        }

        return $builder->findAll();
    }

    public function rekapKhs(int $mahasiswaId): array
    {
        $rows = $this->daftarKrsMahasiswa($mahasiswaId);
        $perPeriode = [];

        foreach ($rows as $r) {
            $p = $r['periode'];
            if (! isset($perPeriode[$p])) {
                $perPeriode[$p] = ['periode' => $p, 'items' => [], 'sks_dinilai' => 0, 'mutu' => 0.0, 'ip' => 0.0];
            }
            $perPeriode[$p]['items'][] = $r;
            if ($r['bobot'] !== null) {
                $sks = (int) $r['sks'];
                $perPeriode[$p]['sks_dinilai'] += $sks;
                $perPeriode[$p]['mutu']        += $sks * (float) $r['bobot'];
            }
        }

        $totalSks  = 0;
        $totalMutu = 0.0;
        foreach ($perPeriode as &$grp) {
            $grp['ip'] = $grp['sks_dinilai'] > 0 ? round($grp['mutu'] / $grp['sks_dinilai'], 2) : 0.0;
            $totalSks  += $grp['sks_dinilai'];
            $totalMutu += $grp['mutu'];
        }
        unset($grp);

        return [
            'semester'   => array_values($perPeriode),
            'total_sks'  => $totalSks,
            'total_mutu' => $totalMutu,
            'ipk'        => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 0.0,
        ];
    }
}
