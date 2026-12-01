<?php

namespace App\Controllers\Pelanggan;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\LayananModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Booking extends BaseController
{
    public function create()
    {
        $layananList = (new LayananModel())->where('is_aktif', 1)->orderBy('nama_layanan', 'ASC')->findAll();
        $selectedId  = (int) $this->request->getGet('layanan');
        $selectedSeg = (string) ($this->request->getGet('tipe') ?: 'mpv_sedan');

        return view('pelanggan/booking_form', [
            'title'       => 'Buat Booking Servis | ServisIN',
            'layananList' => $layananList,
            'selectedId'  => $selectedId,
            'selectedSeg' => $selectedSeg,
            'segmenList'  => config('Kendaraan')->segmen,
        ]);
    }

    public function store()
    {
        $segmenKeys = implode(',', array_keys(config('Kendaraan')->segmen));
        $rules      = [
            'layanan_id'     => 'required|is_natural_no_zero',
            'tipe_kendaraan' => 'required|in_list[' . $segmenKeys . ']',
            'plat_nomor'     => 'required|min_length[4]|max_length[20]',
            'merk_kendaraan' => 'required|min_length[3]|max_length[80]',
            'tanggal_servis' => 'required|valid_date',
            'jam_servis'     => 'required|in_list[08:30,10:00,11:30,13:30,15:00]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $layanan = (new LayananModel())->find((int) $this->request->getPost('layanan_id'));
        if ($layanan === null) {
            return redirect()->back()->withInput()->with('error', 'Layanan yang dipilih tidak ditemukan.');
        }

        $tipe       = (string) $this->request->getPost('tipe_kendaraan');
        $totalBiaya = config('Kendaraan')->hitungHarga((int) $layanan['harga'], $tipe);

        $bookingModel = new BookingModel();
        $kode         = $bookingModel->generateKode();

        $id = $bookingModel->insert([
            'kode_booking'   => $kode,
            'user_id'        => (int) session()->get('user_id'),
            'layanan_id'     => (int) $layanan['id'],
            'plat_nomor'     => strtoupper(trim((string) $this->request->getPost('plat_nomor'))),
            'tipe_kendaraan' => $tipe,
            'merk_kendaraan' => trim((string) $this->request->getPost('merk_kendaraan')),
            'tanggal_servis' => (string) $this->request->getPost('tanggal_servis'),
            'jam_servis'     => (string) $this->request->getPost('jam_servis'),
            'keluhan'        => trim((string) $this->request->getPost('keluhan')),
            'total_biaya'    => $totalBiaya,
            'status_servis'  => 'menunggu',
            'status_bayar'   => 'belum_bayar',
        ]);

        return redirect()->to('/pelanggan/booking/' . $id)->with('success', 'Booking ' . $kode . ' berhasil dibuat (total disesuaikan spesifikasi kendaraan: Rp ' . number_format($totalBiaya, 0, ',', '.') . ').');
    }

    public function detail(int $id)
    {
        $booking = (new BookingModel())->findDetail($id);
        if ($booking === null || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Booking tidak ditemukan.');
        }

        return view('pelanggan/booking_detail', [
            'title'   => 'Detail Booking ' . $booking['kode_booking'] . ' | ServisIN',
            'booking' => $booking,
        ]);
    }

    public function uploadBukti(int $id)
    {
        $model   = new BookingModel();
        $booking = $model->find($id);
        if ($booking === null || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Booking tidak ditemukan.');
        }

        if ($booking['status_servis'] === 'dibatalkan') {
            return redirect()->back()->with('error', 'Booking yang sudah dibatalkan tidak dapat menerima bukti pembayaran.');
        }

        $rules = [
            'bukti_bayar' => 'uploaded[bukti_bayar]|is_image[bukti_bayar]|mime_in[bukti_bayar,image/jpg,image/jpeg,image/png,image/webp]|max_size[bukti_bayar,2048]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file   = $this->request->getFile('bukti_bayar');
        $folder = WRITEPATH . 'uploads/bukti';
        if (! is_dir($folder)) {
            mkdir($folder, 0775, true);
        }

        $namaBaru = 'bukti_' . $file->getRandomName();
        $file->move($folder, $namaBaru);

        if (! empty($booking['bukti_bayar']) && is_file($folder . '/' . $booking['bukti_bayar'])) {
            @unlink($folder . '/' . $booking['bukti_bayar']);
        }

        $model->update($id, [
            'bukti_bayar'  => $namaBaru,
            'status_bayar' => 'menunggu_verifikasi',
        ]);

        return redirect()->to('/pelanggan/booking/' . $id)->with('success', 'Bukti pembayaran berhasil diunggah dan menunggu verifikasi admin.');
    }

    public function cancel(int $id)
    {
        $model   = new BookingModel();
        $booking = $model->find($id);
        if ($booking === null || (int) $booking['user_id'] !== (int) session()->get('user_id')) {
            throw new PageNotFoundException('Booking tidak ditemukan.');
        }

        if ($booking['status_servis'] !== 'menunggu') {
            return redirect()->back()->with('error', 'Hanya booking berstatus menunggu yang dapat dibatalkan.');
        }

        $model->update($id, ['status_servis' => 'dibatalkan']);

        return redirect()->to('/pelanggan/dashboard')->with('success', 'Booking ' . $booking['kode_booking'] . ' berhasil dibatalkan.');
    }
}
