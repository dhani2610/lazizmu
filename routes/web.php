<?php

use App\Http\Controllers\Dashboard\PenyaluranDanaController;
use App\Http\Controllers\LayananAmbulanceController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Admin\KategoriDonasiAdminController;
use App\Http\Controllers\Admin\DonasiController;
use App\Http\Controllers\Admin\KategoriBeritaAdmin;
use App\Http\Controllers\Admin\BeritaAdminController;
use App\Http\Controllers\Dashboard\LoginController;
use App\Http\Controllers\Admin\DashboardAdminController;
use App\Http\Controllers\Dashboard\LatarBelakangController;
use App\Http\Controllers\Dashboard\VisiMisiController;
use App\Http\Controllers\Dashboard\BeritaViewController;
use App\Http\Controllers\Dashboard\KonsultasiController;
use App\Http\Controllers\Dashboard\DonasiDetailController;
use App\Http\Controllers\Admin\BankController;
use App\Http\Controllers\Admin\DonaturAdminController;
use App\Http\Controllers\Admin\ProfileLembagaAdminController;
use App\Http\Controllers\Admin\TransaksiAdminController;
use App\Http\Controllers\Dashboard\DonateConntroller;
use App\Http\Controllers\Dashboard\InfoTerkiniController;
use App\Http\Controllers\Dashboard\ArtikelViewController;
use App\Http\Controllers\Admin\SosialAkunController;
use App\Http\Controllers\Dashboard\DonasiExplore;
use App\Http\Controllers\Donatur\DashboardDonaturController;
use App\Http\Controllers\Donatur\UserDonaturController;
use App\Http\Controllers\Donatur\HistoryController;
use App\Http\Controllers\Admin\VisiMisiAdminController;
use App\Http\Controllers\Admin\StrukturOrganisasiAdminController;
use App\Http\Controllers\Dashboard\StrukturManajemenController;
use App\Http\Controllers\Admin\LatarBelakangAdminController;
use App\Http\Controllers\Admin\AffiliatorUserController;
use App\Http\Controllers\AmbulanceController;
use App\Http\Controllers\Admin\AmbulanceAdminController;
use App\Http\Controllers\PencairanKomisiController;
use App\Http\Controllers\PenerimaanController;
use App\Http\Controllers\PengeluaranController;
use Livewire\Livewire;

// user
Route::get('/', function () {
    return redirect('/home');
});
Route::resource('home', HomeController::class);
Route::get('kalkulator-zakat', [HomeController::class, 'kalkulatorZakat']);
Route::get('/donasi-value-tab/{kategoriId?}', [HomeController::class, 'donasi']);

Route::get('latar-belakang', [LatarBelakangController::class, 'index']);
Route::get('visi-misi', [VisiMisiController::class, 'index']);
Route::get('content/news', [BeritaViewController::class, 'index']);
Route::get('content/artikel', [ArtikelViewController::class, 'index']);
Route::get('konsultasi', [KonsultasiController::class, 'index']);
// Route::get('layanan-ambulance', [AmbulanceAdminController::class, 'index']);
Route::get('penyaluran-dana', [PenyaluranDanaController::class, 'index']);
Route::get('donasi/{url}', [DonasiDetailController::class, 'index']);
Route::post('donate-proses', [DonateConntroller::class, 'donateProses']);
Route::get('donate/{url}', [DonateConntroller::class, 'donateForm']);
Route::get('donasi-proses/{url}', [DonateConntroller::class, 'donateFormValue'])->name('donate.send');
Route::get('donate-confirmasi/{url}/{transaksiId}', [DonateConntroller::class, 'donateConfirm']);
Route::get('berita-detail/{url}', [InfoTerkiniController::class, 'index']);
Route::get('donasi-explore', [DonasiExplore::class, 'index']);
Route::get('struktur-manajemen', [StrukturManajemenController::class, 'index']);


Route::get('/login', [LoginController::class, 'index'])->name('login');
Route::get('/daftar', [LoginController::class, 'daftar'])->name('daftar');
Route::post('/register', [LoginController::class, 'register'])->name('register');
Route::post('/check-login', [LoginController::class, 'checkLogin'])->name('check');

Route::get('layanan-ambulance', [LayananAmbulanceController::class, 'index'])->name('ambulance.form');
Route::post('layanan-ambulance/store', [LayananAmbulanceController::class, 'store'])->name('ambulance.store');





// admin
Route::middleware('auth')->group(function () {
    Route::prefix('admin')->group(function () {
        Route::get('dashboard', [DashboardAdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
        Route::resource('users', UserAdminController::class);
        Route::resource('affiliator', AffiliatorUserController::class);
        Route::get('kategori-donasi', [KategoriDonasiAdminController::class, 'index']);
        Route::get('donasi', [DonasiController::class, 'index']);
        Route::get('pencairan-komisi', [PencairanKomisiController::class, 'index']);
        Route::get('kategori-berita', [KategoriBeritaAdmin::class, 'index']);
        Route::get('berita', [BeritaAdminController::class, 'index']);
        Route::get('banks', [BankController::class, 'index']);
        Route::get('donatur', [DonaturAdminController::class, 'index']);
        Route::get('transaksi', [TransaksiAdminController::class, 'index']);
        Route::get('sosial-akun', [SosialAkunController::class, 'index']);
        Route::get('visi-misi', [VisiMisiAdminController::class, 'index']);
        Route::get('struktur-organisasi', [StrukturOrganisasiAdminController::class, 'index']);
        Route::get('profil-lembaga', [ProfileLembagaAdminController::class, 'index']);
        Route::get('latar-belakang', [LatarBelakangAdminController::class, 'index']);


        Route::get('pengeluaran', [PengeluaranController::class, 'index'])->name('admin.pengeluaran.index');
        Route::post('pengeluaran/import', [PengeluaranController::class, 'import'])->name('admin.pengeluaran.import');
        Route::delete('pengeluaran/{id}', [PengeluaranController::class, 'destroy'])->name('admin.pengeluaran.destroy');

        Route::get('penerimaan', [PenerimaanController::class, 'index'])->name('admin.penerimaan.index');
        Route::post('penerimaan/import', [PenerimaanController::class, 'import'])->name('admin.penerimaan.import');
        Route::delete('penerimaan/{id}', [PenerimaanController::class, 'destroy'])->name('admin.penerimaan.destroy');


        Route::get('ambulance', [AmbulanceAdminController::class, 'index'])->name('admin.ambulance.index');
        Route::post('ambulance/assign/{id}', [AmbulanceAdminController::class, 'assignDriver'])->name('admin.ambulance.assign');
        Route::post('ambulance/update-status/{id}', [AmbulanceAdminController::class, 'updateStatus'])->name('admin.ambulance.status');
        Route::delete('ambulance/delete/{id}', [AmbulanceAdminController::class, 'destroy'])
    ->name('admin.ambulance.delete');

    });
});

Route::middleware('auth')->group(function () {
    Route::prefix('donatur')->group(function () {
        Route::get('dashboard', [DashboardAdminController::class, 'index'])->name('donatur.dashboard');
        Route::get('user', [UserDonaturController::class, 'index']);
        Route::get('history', [HistoryController::class, 'index']);
    });
});


Livewire::setScriptRoute(function ($handle) {
    return Route::get('/vendor/livewire/livewire.js', $handle);
});
Livewire::setUpdateRoute(function ($handle) {
    return Route::post('/public/livewire/update', $handle);
});

// Livewire::setScriptRoute(function ($handle) {
//     return Route::get('/php8.2/bismillah5/vendor/livewire/livewire.js', $handle);
// });
// Livewire::setUpdateRoute(function ($handle) {
//     return Route::post('php8.2/bismillah5/public/livewire/update', $handle);
// });
