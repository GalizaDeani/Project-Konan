<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\KelolaPenggunaController;
use App\Http\Controllers\Admin\TemplateController;
use App\Http\Controllers\Admin\PenandatanganController;
use App\Http\Controllers\Admin\DipaController;
use App\Http\Controllers\Admin\ProgramController;
use App\Http\Controllers\Admin\KegiatanController;
use App\Http\Controllers\Admin\OutputController;
use App\Http\Controllers\Admin\SubOutputController;
use App\Http\Controllers\Admin\KomponenController;
use App\Http\Controllers\Admin\SubKomponenController;
use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\DetilController;
use App\Http\Controllers\Admin\SatuanController;
use App\Http\Controllers\Admin\RekananController;
use App\Http\Controllers\TestingCetakController;
use App\Http\Controllers\SuratPesananController;
use App\Http\Controllers\CetakController;

// 1. HALAMAN DEPAN
Route::get('/', function () {
    return view('welcome');
});

// 2. AUTHENTICATION
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login');
    Route::post('/login', 'login');
    Route::post('/logout', 'logout')->name('logout');
});

// 3. AREA MEMBER (TERMASUK ADMIN) - SEMUA HARUS LOGIN
Route::middleware(['auth'])->group(function () {
    
    // --- DASHBOARD ---
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // --- ROUTE SURAT PESANAN (Bisa diakses Staf & Admin) ---
    Route::get('/surat-pesanan', [SuratPesananController::class, 'index'])->name('surat-pesanan.index');
    Route::get('/surat-pesanan/buat', [SuratPesananController::class, 'create'])->name('surat-pesanan.create');
    Route::post('/surat-pesanan/simpan', [SuratPesananController::class, 'store'])->name('surat-pesanan.store');
    Route::delete('/surat-pesanan/{id}', [SuratPesananController::class, 'destroy'])->name('surat-pesanan.destroy');
    Route::get('/surat-pesanan/barang/{id}/edit', [SuratPesananController::class, 'editBarang'])->name('surat-pesanan.edit-barang');
    Route::put('/surat-pesanan/barang/{id}/update', [SuratPesananController::class, 'updateBarang'])->name('surat-pesanan.update-barang');

    // Edit Anggaran Awal, Judul & Template (Tombol 1)
    Route::get('/surat-pesanan/{id}/edit-awal', [SuratPesananController::class, 'editAwal'])->name('surat-pesanan.edit-awal');
    Route::put('/surat-pesanan/{id}/update-awal', [SuratPesananController::class, 'updateAwal'])->name('surat-pesanan.update-awal');

    // 1. Halaman Form Kelengkapan (Halaman 1)
    Route::get('/surat-pesanan/{id}/kelengkapan', [SuratPesananController::class, 'editKelengkapan'])->name('surat-pesanan.edit-kelengkapan');
    Route::put('/surat-pesanan/{id}/update-kelengkapan', [SuratPesananController::class, 'updateKelengkapan'])->name('surat-pesanan.update-kelengkapan');

    // 2. Halaman Form Tambah Barang (Halaman 2)
    Route::get('/surat-pesanan/{id}/form-barang', [SuratPesananController::class, 'formBarang'])->name('surat-pesanan.form-barang');
    Route::post('/surat-pesanan/{id}/simpan-barang', [SuratPesananController::class, 'storeBarang'])->name('surat-pesanan.store-barang');

    // 3. Halaman Tabel Keranjang Barang (Halaman 3)
    Route::get('/surat-pesanan/{id}/tabel-barang', [SuratPesananController::class, 'tabelBarang'])->name('surat-pesanan.tabel-barang');
    Route::delete('/surat-pesanan/barang/{id}', [SuratPesananController::class, 'destroyBarang'])->name('surat-pesanan.destroy-barang');

    Route::get('/cetak-dokumen', [CetakController::class, 'index'])->name('cetak.index');
    Route::get('/cetak-dokumen/surat-pesanan/{id}', [CetakController::class, 'cetakWordSuratPesanan'])->name('surat-pesanan.cetak-word');
    // 4. KHUSUS ADMIN
    Route::middleware(['is_admin'])->group(function () {
        
        // --- ROUTE KELOLA PENGGUNA ---
        Route::resource('kelola-pengguna', KelolaPenggunaController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // --- ROUTE PENANDATANGAN ---
        Route::resource('penandatangan', PenandatanganController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // --- ROUTE TEMPLATE ---
        Route::get('/templates-{jenis}', [TemplateController::class, 'index'])->name('templates.jenis');
        Route::get('/templates/{id}/download', [TemplateController::class, 'download'])->name('templates.download');
        Route::resource('templates', TemplateController::class);

        // --- ROUTE DIPA ---
        Route::resource('dipa', DipaController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // --- ROUTE PROGRAM ---
        Route::resource('program', ProgramController::class)
            ->only(['index','store','update','destroy']);

         // --- ROUTE KEGIATAN ---
        Route::resource('kegiatan', KegiatanController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE OUTPUT ---
        Route::resource('output', OutputController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE SUB OUTPUT ---
        Route::resource('sub_output', SubOutputController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE KOMPONEN ---
        Route::resource('komponen', KomponenController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE SUB KOMPONEN ---
        Route::resource('sub_komponen', SubKomponenController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE AKUN ---
        Route::resource('akun', AkunController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE DETIL ---
        Route::resource('detil', DetilController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE SATUAN ---
        Route::resource('satuan', SatuanController::class)
            ->only(['index','store','update','destroy']);

        // --- ROUTE REKANAN ---
        Route::resource('rekanan', RekananController::class)
            ->only(['index','store','update','destroy']);


    });

});