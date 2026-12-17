<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\IncidentReportController;
use App\Http\Controllers\Admin\ForumThreadController;
use App\Http\Controllers\Admin\CyberAlertController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\SopDocumentController;
use App\Http\Controllers\Admin\TeamMemberController;
use Illuminate\Support\Facades\Route;

// --- HALAMAN PUBLIK & USER (VIEW + LAPOR) ---
Route::get('/', [PublicController::class, 'beranda'])->name('beranda');
Route::get('/profile', [PublicController::class, 'profile'])->name('profile');
Route::get('/peringatan-siber', [PublicController::class, 'peringatan'])->name('peringatan');
Route::get('/edukasi', [PublicController::class, 'edukasi'])->name('edukasi');
Route::get('/hubungi-kami', [PublicController::class, 'hubungikami'])->name('hubungikami');

Route::post('/lapor-insiden', [PublicController::class, 'storeIncident'])->name('incidents.store');
Route::post('/forum-laporan', [PublicController::class, 'storeForum'])->name('forum.store');

// --- AUTENTIKASI ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// --- PANEL ADMIN KHUSUS ROLE ADMIN ---
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('incidents', IncidentReportController::class)->only(['index', 'show', 'update', 'destroy']);
    Route::get('forum', [ForumThreadController::class, 'index'])->name('forum.index');
    Route::patch('forum/{forum}/toggle', [ForumThreadController::class, 'toggle'])->name('forum.toggle');
    Route::delete('forum/{forum}', [ForumThreadController::class, 'destroy'])->name('forum.destroy');

    Route::resource('alerts', CyberAlertController::class)->except(['show']);
    Route::resource('education', EducationController::class)->except(['show']);
    Route::resource('sop', SopDocumentController::class)->except(['show']);
    Route::resource('team', TeamMemberController::class)->except(['show']);
});
