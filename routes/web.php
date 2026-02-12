<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\MatakuliahController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::get('/mahasiswa', function () {
    return 'Halaman kelola mahasiswa';
})->middleware('auth','permission:kelola mahasiswa');

Route::get('/absensi-input', function () {
    return 'Halaman input absensi';
})->middleware('auth','permission:input absensi');



Route::get('/absensi', [AbsensiController::class, 'index'])
    ->middleware('auth','can:lihat absensi')->name('absensi');

Route::get('/absensi/create', [AbsensiController::class, 'create'])
    ->middleware('auth','permission:input absensi')->name('input.absensi');

Route::post('/absensi', [AbsensiController::class, 'store'])
    ->middleware('auth','permission:input absensi')->name('absensi.index');

Route::delete('/absensi/{id}', [AbsensiController::class, 'destroy'])
    ->middleware('auth','permission:hapus absensi')->name('absensi.hapus');

Route::get('/absensi/{id}/edit', [AbsensiController::class, 'edit'])
    ->middleware('auth','permission:edit absensi')->name('absensi.edit');

Route::put('/absensi/{id}', [AbsensiController::class, 'update'])
    ->middleware('auth','permission:edit absensi')
    ->name('absensi.update');


// Route Baruuuuuuu
Route::middleware(['auth'])->group(function () {

    Route::get('/matakuliah', [MatakuliahController::class, 'index'])
        ->middleware('permission:view-matakuliah')
        ->name('matakuliah.index');

    Route::get('/mahasiswa/kelas/{id}/pertemuan', [MatakuliahController::class, 'show'])
        ->middleware('permission:view-pertemuan')
        ->name('absensi.show');

    Route::get('/absensi/scan/{qr_token}', [AbsensiController::class, 'scan'])
        ->middleware('permission:scan-qr-code')
        ->name('absensi.scan');

    Route::post('/absensi/scan/{qr_token}', [AbsensiController::class, 'storeScan'])
        ->middleware('permission:scan-qr-code')
        ->name('absensi.store-scan');
});


Route::middleware(['auth'])->group(function () {

    Route::get('/dosen', [DosenController::class, 'dashboard'])
        ->middleware('permission:view-dosen-dashboard')
        ->name('dosen.dashboard');

    Route::get('/dosen/kelas/{id}', [DosenController::class, 'kelasDetail'])
        ->middleware('permission:view-class-details')
        ->name('dosen.kelas-detail');

    Route::patch('/dosen/qr/{id}/toggle', [DosenController::class, 'toggleQRCode'])
        ->middleware('permission:toggle-qr-activation')
        ->name('dosen.toggle-qr');

    Route::get('/dosen/qr/{id}/display', [DosenController::class, 'displayQR'])
        ->middleware('permission:display-qr-code')
        ->name('dosen.display-qr');

    Route::get('/dosen/attendance/{id}', [DosenController::class, 'attendanceList'])
        ->middleware('permission:view-attendance-list')
        ->name('dosen.attendance-list');
});

// Admin Routes
Route::middleware(['auth', 'permission:manage-system'])->prefix('admin')->name('admin.')->group(function () {
    
    Route::get('/', [AdminController::class, 'dashboard'])
        ->name('dashboard');

    // Permission Routes
    Route::get('/permissions', [AdminController::class, 'permissionIndex'])
        ->name('permissions.index');
    Route::get('/permissions/create', [AdminController::class, 'createPermission'])
        ->name('permissions.create');
    Route::post('/permissions', [AdminController::class, 'storePermission'])
        ->name('permissions.store');
    Route::get('/permissions/{id}/edit', [AdminController::class, 'editPermission'])
        ->name('permissions.edit');
    Route::patch('/permissions/{id}', [AdminController::class, 'updatePermission'])
        ->name('permissions.update');
    Route::delete('/permissions/{id}', [AdminController::class, 'deletePermission'])
        ->name('permissions.delete');

    // Class Routes
    Route::get('/kelas', [AdminController::class, 'kelasIndex'])
        ->name('kelas.index');
    Route::get('/kelas/create', [AdminController::class, 'createKelas'])
        ->name('kelas.create');
    Route::post('/kelas', [AdminController::class, 'storeKelas'])
        ->name('kelas.store');
    Route::get('/kelas/{id}/edit', [AdminController::class, 'editKelas'])
        ->name('kelas.edit');
    Route::patch('/kelas/{id}', [AdminController::class, 'updateKelas'])
        ->name('kelas.update');
    Route::delete('/kelas/{id}', [AdminController::class, 'deleteKelas'])
        ->name('kelas.delete');

    // Role Routes
    Route::get('/roles', [AdminController::class, 'roleIndex'])
        ->name('roles.index');
    Route::get('/roles/create', [AdminController::class, 'createRole'])
        ->name('roles.create');
    Route::post('/roles', [AdminController::class, 'storeRole'])
        ->name('roles.store');
    Route::get('/roles/{id}/edit-name', [AdminController::class, 'editRoleName'])
        ->name('roles.editName');
    Route::patch('/roles/{id}/name', [AdminController::class, 'updateRoleName'])
        ->name('roles.updateName');
    Route::get('/roles/{id}/edit', [AdminController::class, 'editRolePermissions'])
        ->name('roles.edit');
    Route::patch('/roles/{id}', [AdminController::class, 'updateRolePermissions'])
        ->name('roles.update');
    Route::delete('/roles/{id}', [AdminController::class, 'deleteRole'])
        ->name('roles.delete');
});


require __DIR__.'/auth.php';
