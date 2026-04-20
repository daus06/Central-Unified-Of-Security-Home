<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

use App\Http\Controllers\AdminController;
use App\Http\Controllers\SecurityController;
use App\Http\Controllers\ResidentController;

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/visitors', [AdminController::class, 'visitors'])->name('admin.visitors.index');
    Route::post('/admin/visitors/{visitor}/approve', [AdminController::class, 'approve'])->name('admin.visitors.approve');
    Route::post('/admin/visitors/{visitor}/deny', [AdminController::class, 'deny'])->name('admin.visitors.deny');
    Route::get('/admin/logs/export', [AdminController::class, 'exportLogs'])->name('admin.logs.export');
    Route::get('/admin/dashboard/refresh', [\App\Http\Controllers\AdminStatsController::class, 'refresh'])->name('admin.dashboard.refresh');
});

Route::middleware(['auth', 'verified', 'role:security'])->group(function () {
    Route::get('/security/dashboard', [SecurityController::class, 'index'])->name('security.dashboard');
    Route::post('/security/verify', [SecurityController::class, 'verify'])->name('security.verify');
});

use App\Http\Controllers\QrCodeController;
use App\Http\Controllers\VisitorController;

Route::middleware(['auth', 'verified', 'role:resident'])->group(function () {
    Route::get('/resident/dashboard', [ResidentController::class, 'index'])->name('resident.dashboard');
    
    // Visitor handling
    Route::get('/resident/visitors/create', [VisitorController::class, 'create'])->name('resident.visitors.create');
    Route::post('/resident/visitors', [VisitorController::class, 'store'])->name('resident.visitors.store');
    
    // QR Code handling
    Route::get('/resident/qr-code', [QrCodeController::class, 'show'])->name('resident.qrcode.show');
    Route::post('/resident/qr-code/generate', [QrCodeController::class, 'generate'])->name('resident.qrcode.generate');
});

Route::get('/dashboard', function () {
    $role = auth()->user()->role;
    if ($role === 'admin') return redirect()->route('admin.dashboard');
    if ($role === 'security') return redirect()->route('security.dashboard');
    return redirect()->route('resident.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/visitor/pass/{token}', [QrCodeController::class, 'publicView'])->name('visitor.pass');
