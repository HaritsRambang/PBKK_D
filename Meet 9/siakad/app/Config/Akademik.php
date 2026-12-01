<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Akademik extends BaseConfig
{
    public int $batasSks = 24;
    public string $periodeAktif = '2026/2027 Gasal';

    public array $skalaNilai = [
        ['min' => 86, 'huruf' => 'A',  'bobot' => 4.0],
        ['min' => 76, 'huruf' => 'AB', 'bobot' => 3.5],
        ['min' => 66, 'huruf' => 'B',  'bobot' => 3.0],
        ['min' => 61, 'huruf' => 'BC', 'bobot' => 2.5],
        ['min' => 56, 'huruf' => 'C',  'bobot' => 2.0],
        ['min' => 41, 'huruf' => 'D',  'bobot' => 1.0],
        ['min' => 0,  'huruf' => 'E',  'bobot' => 0.0],
    ];

    public function konversi(float $angka): array
    {
        foreach ($this->skalaNilai as $row) {
            if ($angka >= $row['min']) {
                return ['huruf' => $row['huruf'], 'bobot' => (float) $row['bobot']];
            }
        }

        return ['huruf' => 'E', 'bobot' => 0.0];
    }
}
