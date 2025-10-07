<?php

use App\Http\Controllers\Api\MidtransCallbackController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Rute asli kita
Route::post('/midtrans-callback', [MidtransCallbackController::class, 'handle']);

// RUTE UNTUK TES, TAMBAHKAN INI
Route::post('/tes-webhook', function () {
    // Rute ini tidak memanggil controller, hanya langsung memberi jawaban
    Log::info('--- TES WEBHOOK BERHASIL DI PANGGIL ---');
    return response()->json(['pesan' => 'Rute tes berhasil diakses!']);
});
