<?php

use App\Http\Controllers\Api\KendaraanKeluarController;
use App\Http\Controllers\Api\KendaraanMasukController;
use App\Http\Controllers\Api\ReferenceDataController;
use Illuminate\Support\Facades\Route;

Route::middleware('api.key')->group(function () {
    Route::get('/ping', fn () => response()->json(['status' => 'ok']));

    /*
    |--------------------------------------------------------------------------
    | API Flutter — port dari modules/api/*.php (legacy SIM Dishub)
    |--------------------------------------------------------------------------
    | URL memakai kebab-case; query/body params identik dengan file lama.
    | Auth: header X-API-Key atau ?key= (env DISHUB_API_KEY) via api.key.
    */

    // modules/api/get_*.php — detail kendaraan_masuk per nomor_kendaraan
    Route::get('/get-asal-terminal', [KendaraanMasukController::class, 'asalTerminal']);
    Route::get('/get-penumpang-masuk', [KendaraanMasukController::class, 'penumpangMasuk']);
    Route::get('/get-trayek', [KendaraanMasukController::class, 'trayek']);
    Route::get('/get-waktu-kedatangan', [KendaraanMasukController::class, 'waktuKedatangan']);
    Route::get('/get-vehicle-details', [KendaraanMasukController::class, 'vehicleDetails']);

    // modules/api/read_*.php — daftar data referensi
    Route::get('/read-kendaraan', [ReferenceDataController::class, 'kendaraan']);
    Route::get('/read-kendaraan-masuk', [ReferenceDataController::class, 'kendaraanMasuk']);
    Route::get('/read-pegawai', [ReferenceDataController::class, 'pegawai']);
    Route::get('/read-pelayanan', [ReferenceDataController::class, 'pelayanan']);

    // modules/api/tambah_*.php — input kendaraan dari aplikasi Flutter
    Route::post('/tambah-kendaraan-masuk', [KendaraanMasukController::class, 'storeMasuk']);
    Route::post('/tambah-kendaraan-keluar', [KendaraanKeluarController::class, 'store']);
});
