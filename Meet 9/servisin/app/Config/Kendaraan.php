<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Kendaraan extends BaseConfig
{
    public array $segmen = [
        'lcgc' => [
            'label'      => 'City Car / LCGC (1000-1200cc)',
            'contoh'     => 'Brio, Agya, Ayla, Calya, Ignis',
            'multiplier' => 1.00,
            'catatan'    => 'Kapasitas oli 3-3.5L & komponen standar ringan',
        ],
        'mpv_sedan' => [
            'label'      => 'MPV / Sedan (1300-1500cc)',
            'contoh'     => 'Avanza, Xpander, Veloz, Ertiga, City',
            'multiplier' => 1.15,
            'catatan'    => 'Kapasitas oli 4L & komponen standar menengah',
        ],
        'suv' => [
            'label'      => 'SUV / Crossover (1800-2500cc)',
            'contoh'     => 'Fortuner, Pajero, CR-V, HR-V, Innova',
            'multiplier' => 1.35,
            'catatan'    => 'Kapasitas oli 5-6L & suku cadang heavy-duty',
        ],
        'premium' => [
            'label'      => 'Premium / Turbo / Eropa',
            'contoh'     => 'Civic Turbo, Palisade, BMW, Mercedes, Mazda',
            'multiplier' => 1.60,
            'catatan'    => 'Oli full synthetic spesifikasi khusus & diagnostik lanjutan',
        ],
    ];

    public function hitungHarga(int $hargaDasar, string $kodeSegmen): int
    {
        $mult = $this->segmen[$kodeSegmen]['multiplier'] ?? 1.0;

        return (int) (round(($hargaDasar * $mult) / 5000) * 5000);
    }

    public function labelSegmen(?string $kode): string
    {
        return $this->segmen[$kode ?? '']['label'] ?? 'MPV / Sedan (1300-1500cc)';
    }
}
