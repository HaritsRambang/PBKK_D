<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\LayananModel;

class Pages extends BaseController
{
    public function index()
    {
        $layananModel = new LayananModel();
        $bookingModel = new BookingModel();

        $layananUnggulan = $layananModel->where('is_aktif', 1)->orderBy('id', 'ASC')->findAll(4);
        $totalLayanan    = $layananModel->where('is_aktif', 1)->countAllResults();
        $servisSelesai   = $bookingModel->where('status_servis', 'selesai')->countAllResults();
        $antreanAktif    = $bookingModel->whereIn('status_servis', ['menunggu', 'dikerjakan'])->countAllResults();

        return view('pages/home', [
            'title'           => 'ServisIN | Booking Bengkel & Servis Kendaraan',
            'layananUnggulan' => $layananUnggulan,
            'totalLayanan'    => $totalLayanan,
            'servisSelesai'   => $servisSelesai,
            'antreanAktif'    => $antreanAktif,
        ]);
    }
}
