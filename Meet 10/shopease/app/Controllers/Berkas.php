<?php

namespace App\Controllers;

use App\Models\OrderModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Berkas extends BaseController
{
    public function bukti(string $namaFile)
    {
        $clean = basename($namaFile);
        $order = (new OrderModel())->where('bukti_bayar', $clean)->first();
        if (! $order) {
            throw new PageNotFoundException('Berkas tidak ditemukan.');
        }

        $role   = session()->get('role');
        $userId = (int) session()->get('user_id');
        if ($role !== 'admin' && (int) $order['user_id'] !== $userId) {
            return service('response')->setStatusCode(403)->setBody(view('errors/custom_403', ['role' => $role]));
        }

        $path = WRITEPATH . 'uploads/bukti/' . $clean;
        if (! is_file($path)) {
            throw new PageNotFoundException('File bukti tidak ditemukan.');
        }

        return $this->response->setHeader('Content-Type', mime_content_type($path) ?: 'application/octet-stream')
            ->setBody(file_get_contents($path));
    }
}
