<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\LoginAdminController;
use App\Http\Controllers\Infoprogramkuliahcontroller;
use App\Models\InfoProgramKuliah;
use App\Http\Controllers\Mediasosialcontroller;
use App\Models\Mediasosial;
use App\Http\Controllers\Informasipribadicontroller;
use App\Models\Informasipribadi;
use App\Http\Controllers\Projectunggulanpribadicontroller;
use App\Models\Projectunggulanpribadi;
use App\Http\Controllers\Pengalamankerjacontroller;
use App\Http\Controllers\Sertifikatpelatihancontroller;
use App\Models\Pengalamankerja;
use App\Models\Sertifikatpelatihan;
use App\Http\Controllers\Akunpribadicontroller;
use App\Http\Controllers\Settingakuncontroller;
use App\Models\Settingakun;

Route::get('/', function () {
    $infoProgramKuliah = InfoProgramKuliah::latest()->first();
    $mediasosial = Mediasosial::latest()->first();
    $informasipribadi = Informasipribadi::latest()->first();
    $projectunggulanpribadi = Projectunggulanpribadi::latest()->get();
    $pengalamanKerja = Pengalamankerja::orderByDesc('mulai_bekerja')->get();
    $sertifikatPelatihan = Sertifikatpelatihan::orderByDesc('tanggal_diselenggarakan')->get();
    $settingakun = Settingakun::latest()->first();

    return view('welcome', compact('infoProgramKuliah', 'mediasosial', 'informasipribadi', 'projectunggulanpribadi', 'pengalamanKerja', 'sertifikatPelatihan', 'settingakun'));
})->name('portofolio');

// Unauthenticated Admin Routes (Guest)
Route::middleware('guest:loginadmin')->group(function () {
    Route::get('sesi/loginadmin', [SessionController::class, 'index'])->name('login.admin');
    Route::post('sesi/loginadmin', [SessionController::class, 'loginadmin']);
});

// Authenticated Admin Routes
Route::middleware('auth:loginadmin')->group(function () {
    Route::post('/logoutadmin', [SessionController::class, 'logoutadmin'])->name('logout.admin');

    Route::get('dashboard/dashboardadmin', function () {
        return view('dashboard.dashboardadmin');
    })->name('dashboard.admin');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahinfoprogramkuliah', [Infoprogramkuliahcontroller::class, 'create'])->name('infoprogramkuliah.create');
    Route::post('/info-program-kuliah/store', [Infoprogramkuliahcontroller::class, 'store'])->name('infoprogramkuliah.store');
    Route::delete('/info-program-kuliah/destroy/{id}', [Infoprogramkuliahcontroller::class, 'destroy'])->name('infoprogramkuliah.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahmediasosial', [Mediasosialcontroller::class, 'create'])->name('mediasosial.create');
    Route::post('/mediasosial/store', [Mediasosialcontroller::class, 'store'])->name('mediasosial.store');
    Route::delete('/mediasosial/destroy/{id}', [Mediasosialcontroller::class, 'destroy'])->name('mediasosial.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahinformasipribadi', [Informasipribadicontroller::class, 'create'])->name('informasipribadi.create');
    Route::post('/informasi-pribadi/store', [Informasipribadicontroller::class, 'store'])->name('informasipribadi.store');
    Route::delete('/informasi-pribadi/destroy/{id}', [Informasipribadicontroller::class, 'destroy'])->name('informasipribadi.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahprojectunggulanpribadi', [Projectunggulanpribadicontroller::class, 'create'])->name('projectunggulanpribadi.create');
    Route::post('/project-unggulan-pribadi/store', [Projectunggulanpribadicontroller::class, 'store'])->name('projectunggulanpribadi.store');
    Route::delete('/project-unggulan-pribadi/destroy/{id}', [Projectunggulanpribadicontroller::class, 'destroy'])->name('projectunggulanpribadi.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahpengalamankerja', [Pengalamankerjacontroller::class, 'create'])->name('pengalamankerja.create');
    Route::post('/pengalaman-kerja/store', [Pengalamankerjacontroller::class, 'store'])->name('pengalamankerja.store');
    Route::delete('/pengalaman-kerja/destroy/{id}', [Pengalamankerjacontroller::class, 'destroy'])->name('pengalamankerja.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/tambahsertifikatpelatihan', [Sertifikatpelatihancontroller::class, 'create'])->name('sertifikatpelatihan.create');
    Route::post('/sertifikat-pelatihan/store', [Sertifikatpelatihancontroller::class, 'store'])->name('sertifikatpelatihan.store');
    Route::delete('/sertifikat-pelatihan/destroy/{id}', [Sertifikatpelatihancontroller::class, 'destroy'])->name('sertifikatpelatihan.destroy');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/akunpribadi', [Akunpribadicontroller::class, 'index'])->name('akunpribadi.index');
    Route::get('/tambahakunpribadi', [Akunpribadicontroller::class, 'create'])->name('akunpribadi.create');
    Route::post('/akun-pribadi/store', [Akunpribadicontroller::class, 'store'])->name('akunpribadi.store');
    Route::get('/akun-pribadi/foto/{filename}', [Akunpribadicontroller::class, 'foto'])->name('akunpribadi.foto');
});

Route::prefix('dashboard/dashboardadmins')->name('admin.')->group(function () {
    Route::get('/setting', [Settingakuncontroller::class, 'index'])->name('setting.index');
    Route::post('/setting/store', [Settingakuncontroller::class, 'store'])->name('setting.store');

    Route::get('/settingakunaktifitas', [Settingakuncontroller::class, 'aktifitasIndex'])->name('settingakunaktifitas.index');
    Route::post('/settingakunaktifitas/store', [Settingakuncontroller::class, 'aktifitasStore'])->name('settingakunaktifitas.store');
});