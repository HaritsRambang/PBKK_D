<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LayananModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $layananModel = new LayananModel();

        $antrean      = $bookingModel->withRelasi();
        $menunggu     = count(array_filter($antrean, static fn ($b) => $b['status_servis'] === 'menunggu'));
        $dikerjakan   = count(array_filter($antrean, static fn ($b) => $b['status_servis'] === 'dikerjakan'));
        $selesai      = count(array_filter($antrean, static fn ($b) => $b['status_servis'] === 'selesai'));
        $pemasukan    = array_sum(array_map(static fn ($b) => $b['status_bayar'] === 'lunas' ? (int) $b['total_biaya'] : 0, $antrean));
        $totalLayanan = $layananModel->countAllResults();

        return view('admin/dashboard', [
            'title'        => 'Dashboard Bengkel | ServisIN Admin',
            'antrean'      => array_slice($antrean, 0, 8),
            'menunggu'     => $menunggu,
            'dikerjakan'   => $dikerjakan,
            'selesai'      => $selesai,
            'pemasukan'    => $pemasukan,
            'totalLayanan' => $totalLayanan,
        ]);
    }
}
