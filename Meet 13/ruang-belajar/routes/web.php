<?php

use App\Http\Controllers\BelajarController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'hello')->name('hello');

Route::get('/pesan', function () {
    return 'Selamat belajar Laravel!';
})->name('pesan');

Route::get('/salam', [BelajarController::class, 'salam'])->name('salam');
Route::get('/sapa/{nama}', [BelajarController::class, 'sapa'])->name('sapa');
