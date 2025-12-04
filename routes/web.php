<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\SVNR_Controller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/qr-code', function () {
    return view('QR_Code.qr_code');
})->name('qr.show');
