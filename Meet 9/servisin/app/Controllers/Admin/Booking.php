<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Booking extends BaseController
{
    public function index()
    {
        $status = trim((string) $this->request->getGet('status'));

        return view('admin/booking_index', [
            'title'    => 'Antrean & Booking Servis | ServisIN Admin',
            'bookings' => (new BookingModel())->withRelasi(null, $status),
            'status'   => $status,
        ]);
    }

    public function detail(int $id)
    {
        $booking = (new BookingModel())->findDetail($id);
        if ($booking === null) {
            throw new PageNotFoundException('Booking tidak ditemukan.');
        }

        return view('admin/booking_detail', [
            'title'   => 'Kelola Booking ' . $booking['kode_booking'] . ' | ServisIN Admin',
            'booking' => $booking,
        ]);
    }

    public function updateStatus(int $id)
    {
        $model   = new BookingModel();
        $booking = $model->find($id);
        if ($booking === null) {
            throw new PageNotFoundException('Booking tidak ditemukan.');
        }

        $rules = [
            'status_servis' => 'required|in_list[menunggu,dikerjakan,selesai,dibatalkan]',
            'status_bayar'  => 'required|in_list[belum_bayar,menunggu_verifikasi,lunas]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $model->update($id, [
            'status_servis'   => (string) $this->request->getPost('status_servis'),
            'status_bayar'    => (string) $this->request->getPost('status_bayar'),
            'nama_mekanik'    => trim((string) $this->request->getPost('nama_mekanik')) ?: null,
            'catatan_mekanik' => trim((string) $this->request->getPost('catatan_mekanik')) ?: null,
        ]);

        return redirect()->to('/admin/booking/' . $id)->with('success', 'Progres servis dan status pembayaran berhasil diperbarui.');
    }
}
