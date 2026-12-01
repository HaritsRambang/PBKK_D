<?php

namespace App\Controllers;

use App\Models\BookingModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Berkas extends BaseController
{
    public function bukti(string $namaFile)
    {
        $namaBersih = basename($namaFile);
        $booking    = (new BookingModel())->where('bukti_bayar', $namaBersih)->first();

        if ($booking === null) {
            throw new PageNotFoundException('Berkas tidak ditemukan.');
        }

        $role   = session()->get('role');
        $userId = (int) session()->get('user_id');

        if ($role !== 'admin' && (int) $booking['user_id'] !== $userId) {
            return service('response')->setStatusCode(403)->setBody(view('errors/custom_403', ['role' => $role]));
        }

        $path = WRITEPATH . 'uploads/bukti/' . $namaBersih;
        if (! is_file($path)) {
            throw new PageNotFoundException('Berkas bukti pembayaran tidak tersedia di penyimpanan.');
        }

        $mime = mime_content_type($path) ?: 'application/octet-stream';

        return $this->response->setHeader('Content-Type', $mime)->setBody(file_get_contents($path));
    }
}
