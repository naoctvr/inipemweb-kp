<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Dynamic dashboard redirect based on role
Route::get('/dashboard', function () {
    $user = auth()->user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isDosen()) {
        return redirect()->route('dosen.dashboard');
    } elseif ($user->isMahasiswa()) {
        return redirect()->route('mahasiswa.dashboard');
    }
    abort(403, 'Role not recognized');
})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Admin Routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', \App\Livewire\Admin\AdminDashboard::class)->name('admin.dashboard');
        Route::get('/admin/mahasiswa', \App\Livewire\Admin\MahasiswaManager::class)->name('admin.mahasiswa');
        Route::get('/admin/dosen', \App\Livewire\Admin\DosenManager::class)->name('admin.dosen');
        Route::get('/admin/pengajuan', \App\Livewire\Admin\PengajuanManager::class)->name('admin.pengajuan');
        Route::get('/admin/users', \App\Livewire\Admin\UserManager::class)->name('admin.users');
    });

    // Mahasiswa Routes
    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('/mahasiswa/dashboard', \App\Livewire\Mahasiswa\MahasiswaDashboard::class)->name('mahasiswa.dashboard');
        Route::get('/mahasiswa/pengajuan', \App\Livewire\Mahasiswa\PengajuanForm::class)->name('mahasiswa.pengajuan');
        Route::get('/mahasiswa/dokumen', \App\Livewire\Mahasiswa\DokumenUpload::class)->name('mahasiswa.dokumen');
        Route::get('/mahasiswa/progress', \App\Livewire\Mahasiswa\ProgressTimeline::class)->name('mahasiswa.progress');
    });

    // Dosen Routes
    Route::middleware('role:dosen')->group(function () {
        Route::get('/dosen/dashboard', \App\Livewire\Dosen\DosenDashboard::class)->name('dosen.dashboard');
        Route::get('/dosen/pengajuan', \App\Livewire\Dosen\PengajuanReview::class)->name('dosen.pengajuan');
        Route::get('/dosen/bimbingan', \App\Livewire\Dosen\BimbinganManager::class)->name('dosen.bimbingan');
    });
});

require __DIR__.'/auth.php';
