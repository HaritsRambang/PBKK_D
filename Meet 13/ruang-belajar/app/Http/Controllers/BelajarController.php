<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class BelajarController extends Controller
{
    public function salam(): View
    {
        return view('belajar.salam');
    }

    public function sapa(string $nama): View
    {
        return view('belajar.sapa', ['nama' => $nama]);
    }
}
