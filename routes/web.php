<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BscController;
use App\Http\Controllers\DkvController;
use App\Http\Controllers\TkjController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\PpdbController;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Controllers\LppdbController;
use App\Http\Controllers\HloginController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AlurpenController;
use App\Http\Controllers\HdaftarController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\PpdbFileController;

use App\Http\Controllers\PpdbCheckController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PpdbFinishController;
use App\Http\Controllers\PpdbReviewController;
use App\Http\Controllers\PpdbBiodataController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\KontakBscController;

// ================================
// Semua route pakai SecurityHeaders
// ================================
Route::middleware([SecurityHeaders::class])->group(function () {

    // =====================================
    // HALAMAN UTAMA
    // =====================================
    Route::get('/', [HomeController::class, 'index'])->name('home');

    // =====================================
    // PPDB PUBLIK
    // =====================================
    Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb');

    // =====================================
    // PPDB DASHBOARD (AMAN: GUARD PPDB)
    // =====================================
    Route::middleware(['auth.ppdb'])->group(function () {
            
        Route::get('/ppdb/dashboard', [LppdbController::class, 'index'])
            ->name('ppdb.dashboard');

        // === NEW === BIODATA SUBMIT
        Route::get('/ppdb/dashboard', 
            [PpdbBiodataController::class, 'form'])
            ->name('ppdb.dashboard');

        Route::post('/ppdb/dashboard/submit',
            [PpdbBiodataController::class, 'submit'])
            ->name('ppdb.dashboard.submit');


                // BERkas (UPLOAD)
            Route::get('/ppdb/berkas', [PpdbFileController::class, 'form'])->name('ppdb.berkas');
            Route::post('/ppdb/berkas/submit', [PpdbFileController::class, 'submit'])->name('ppdb.berkas.submit');

            
            Route::get('/ppdb/file/{type}', 
                [\App\Http\Controllers\SecureFileController::class, 'download']
            )->name('ppdb.file.download');

            // CEK ULANG
            Route::get('/ppdb/cek-ulang', [PpdbCheckController::class, 'index'])->name('ppdb.cek-ulang');
            Route::post('/ppdb/cek-ulang/submit', [PpdbCheckController::class, 'submit'])->name('ppdb.cek-ulang.submit');

            // REVIEW / PENINJAUAN (user view)
            Route::get('/ppdb/review', [PpdbReviewController::class, 'index'])->name('ppdb.review');

            // SELESAI
            Route::get('/ppdb/selesai', [PpdbFinishController::class, 'index'])->name('ppdb.selesai');

            Route::get('/ppdb/cetak/bukti', [App\Http\Controllers\PpdbFileController::class, 'cetakBukti'])->name('ppdb.cetak.bukti');

    });


    

    // =====================================
    // Business Center
    // =====================================
    Route::get('/Business_Center', [BscController::class, 'index'])->name('bscenter');
    Route::get('/Business_Center/dkv', [DkvController::class, 'index'])->name('dkv');
    Route::get('/Business_Center/tkj', [TkjController::class, 'index'])->name('tkj');
    Route::get('/Business_Center/kontakbsc', [KontakBscController::class, 'index'])->name('kontakbsc');


    // =====================================
    // BERITA
    // =====================================
    Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
    Route::get('/berita/{slug}', [PostController::class, 'show'])->name('posts.show');

    // =====================================
    // PARTNER
    // =====================================
    Route::get('/partner', [PartnerController::class, 'index'])->name('partners.index');
    Route::get('/partner/{slug}', [PartnerController::class, 'show'])
        ->name('partners.show');

    // =====================================
    // ALUR PENDAFTARAN & KONTAK
    // =====================================
    Route::get('/alur-pendaftaran', [AlurpenController::class, 'index'])->name('alurpen');
    Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

    // =====================================
    // AUTH PPDB (LOGIN / DAFTAR / LOGOUT)
    // =====================================
    // Alias LOGIN → mencegah error Laravel 12
    Route::get('/login', fn() => redirect()->route('hlogin'))->name('login');
    // Halaman login & daftar
    Route::get('/hlogin', [HloginController::class, 'index'])->name('hlogin');
    Route::get('/hdaftar', [HdaftarController::class, 'index'])->name('hdaftar');
    

    // Login
    Route::post('/hlogin', [LoginController::class, 'login'])
        ->middleware(['throttle:10,7'])
        ->name('hlogin.submit');

    // Registrasi
    Route::post('/hdaftar', [RegisterController::class, 'register'])
        ->name('hregister.submit');

    // Logout PPDB
    Route::post('/logout', [LoginController::class, 'logout'])
        ->middleware(['auth.ppdb'])
        ->name('logout');

    // =====================================
    // HALAMAN STATIS
    // =====================================
    Route::get('/{slug}', [PageController::class, 'show'])->name('pages.show');
});
