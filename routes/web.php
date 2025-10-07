<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\TransparencyController;
use App\Http\Controllers\HomeController; // <-- TAMBAHKAN INI

// GANTI ROUTE INI
Route::get('/', [HomeController::class, 'index'])->name('home');

// DUA ROUTE BARU UNTUK PROGRAM
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');

// DUA ROUTE BARU UNTUK DONASI
Route::get('/programs/{program:slug}/donate', [DonationController::class, 'create'])->name('donations.create');
Route::post('/programs/{program:slug}/donate', [DonationController::class, 'store'])->name('donations.store');

// ROUTE LAINNYA BIARKAN SAJA
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::get('/dashboard/donations/{donation}/certificate', [DashboardController::class, 'downloadCertificate'])
        ->name('donations.certificate');
});
require __DIR__ . '/auth.php';

Route::get('/berita', [PostController::class, 'index'])->name('posts.index');
Route::get('/berita/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('galleries.index');
Route::get('/galeri/{album:slug}', [GalleryController::class, 'show'])->name('galleries.show');
Route::get('/donatur', [TransparencyController::class, 'index'])->name('donors.index');
Route::get('/laporan-tahunan', [TransparencyController::class, 'showAnnualReportPage'])->name('report.annual.page');
Route::get('/laporan-tahunan/download', [TransparencyController::class, 'downloadAnnualReport'])->name('report.annual.download');
Route::get('/relawan', [VolunteerController::class, 'create'])->name('volunteer.create');
Route::post('/relawan', [VolunteerController::class, 'store'])->name('volunteer.store');
Route::get('/donasi/{donation}/instruksi', [DonationController::class, 'instruction'])->name('donations.instruction');



Route::get('/{page:slug}', [PageController::class, 'show'])->name('page.show');
