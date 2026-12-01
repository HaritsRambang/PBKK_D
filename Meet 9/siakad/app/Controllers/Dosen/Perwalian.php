<?php

namespace App\Controllers\Dosen;

use App\Controllers\BaseController;
use App\Models\DosenModel;
use App\Models\MahasiswaModel;

class Perwalian extends BaseController
{
    public function index()
    {
        $dosen = (new DosenModel())->where('user_id', (int) session()->get('user_id'))->first();
        $list  = $dosen ? (new MahasiswaModel())->withRelasi((int) $dosen['id']) : [];

        return view('dosen/perwalian', [
            'title' => 'Mahasiswa Perwalian | SIAKAD Dosen',
            'list'  => $list,
        ]);
    }
}
