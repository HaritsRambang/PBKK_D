<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class Dashboard extends BaseController
{
    public function index()
    {
        $userId   = (int) session()->get('user_id');
        $bookings = (new BookingModel())->withRelasi($userId);

        $aktif   = count(array_filter($bookings, static fn ($b) => in_array($b['status_servis'], ['menunggu', 'dikerjakan'], true)));
        $selesai = count(array_filter($bookings, static fn ($b) => $b['status_servis'] === 'selesai'));

        return view('pelanggan/dashboard', [
            'title'    => 'Dashboard Pelanggan | ServisIN',
            'bookings' => $bookings,
            'aktif'    => $aktif,
            'selesai'  => $selesai,
        ]);
    }
}
