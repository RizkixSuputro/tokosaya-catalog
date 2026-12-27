<?php

use App\Http\Controllers\BackOffice\AuthController;
use App\Http\Controllers\BackOffice\DashboardController;
use App\Http\Controllers\BackOffice\KategoriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\BackOffice\ProdukController as ProdukBackOffice;
use App\Http\Controllers\BahasaController;
use App\Http\Controllers\KeranjangController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\MidtransNotifikasiController;
use App\Http\Controllers\BackOffice\PesananController;
use App\Http\Controllers\OngkirController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BackOffice\PesanWhatsappController;
use App\Mail\PembayaranLunas;
use App\Mail\PesananDiterima;
use App\Models\Pesanan;
use App\Http\Controllers\BackOffice\PesanEmailController;
use App\Http\Controllers\BackOffice\AgendaController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\BackOffice\PengaturanTokoController;




Route::get('/', [HomeController::class, 'home'])->name('home');

Route::get('/produk', [ProdukController::class, 'index'])->name('daftar-produk');
// Cari produk berdasarkan slug
Route::get('/produk/{produk:slug}', [ProdukController::class, 'show'])->name('produk.show');

Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

Route::get('/bahasa/{kode}', [BahasaController::class, 'ganti'])->name('bahasa.ganti');

// keranjang controller
Route::controller(KeranjangController::class)->prefix('keranjang')->name('keranjang.')->group(function () {

    Route::get('/',                    'index')->name('index');
    Route::post('/tambah/{produk}',    'tambah')->name('tambah');
    Route::patch('/{produk}',          'ubah')->name('ubah');
    Route::delete('/{produk}',         'hapus')->name('hapus');
    Route::delete('/',                 'kosongkan')->name('kosongkan');
});


// checkout controller
Route::controller(CheckoutController::class)->prefix('checkout')->name('checkout.')->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'proses')->name('proses');
    Route::get('/selesai/{pesanan:kode_pesanan}', 'selesai')->name('selesai');

    // ---- baru di Pertemuan 9 ----
    Route::get('/belum-bayar/{pesanan:kode_pesanan}', 'belumBayar')->name('belum_bayar');
    Route::post('/bayar/{pesanan:kode_pesanan}', 'bayar')
        ->middleware('throttle:5,1')
        ->name('bayar');

    Route::post('/periksa-bayar/{pesanan:kode_pesanan}', 'periksaBayar')
        ->middleware('throttle:5,1')
        ->name('periksa');
});

Route::post('/midtrans/notifikasi', MidtransNotifikasiController::class)
    ->name('midtrans.notifikasi');

Route::controller(OngkirController::class)
    ->prefix('ongkir')
    ->name('ongkir.')
    ->middleware('throttle:30,1')
    ->group(function () {
        Route::get('/kota/{provinsi}', 'kota')->whereNumber('provinsi')->name('kota');
        Route::get('/kecamatan/{kota}', 'kecamatan')->whereNumber('kota')->name('kecamatan');
        Route::post('/hitung', 'hitung')->name('hitung');
    });

// back office
Route::prefix('back-office')->name('back_office.')->group(function () {

    // bisa diakases orang luar
    Route::get('/login', [AuthController::class, 'tampilkanForm'])->name('login');
    Route::post('/login', [AuthController::class, 'proses'])->name('proses_login');

    // hanya akses admin
    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

        // semua function yang ada di KategoriController akan muncul di dalam kode routes
        Route::resource('kategori', KategoriController::class)->except(['show']);

        Route::get('/whatsapp', [PesanWhatsappController::class, 'index'])->name('whatsapp.index');
        Route::post('/whatsapp/{pesan}/kirim-ulang', [PesanWhatsappController::class, 'kirimUlang'])
            ->middleware('throttle:10,1')
            ->name('whatsapp.kirim_ulang');

        Route::post('/whatsapp/uji', [PesanWhatsappController::class, 'kirimUji'])
            ->middleware('throttle:5,1')
            ->name('whatsapp.uji');

        Route::get('/email/pratinjau/{jenis}/{pesanan}', function (string $jenis, Pesanan $pesanan) {
            return match ($jenis) {
                'diterima' => new PesananDiterima($pesanan),
                'lunas'    => new PembayaranLunas($pesanan),
                default    => abort(404),
            };
        })->name('email.pratinjau');

        Route::get('/email', [PesanEmailController::class, 'index'])->name('email.index');
        Route::post('/email/{email}/kirim-ulang', [PesanEmailController::class, 'kirimUlang'])
            ->middleware('throttle:10,1')
            ->name('email.kirim_ulang');

        Route::controller(AgendaController::class)->prefix('agenda')->name('agenda.')->group(function () {
            Route::get('/data', 'data')->name('data');
            Route::post('/', 'store')->name('store');
            Route::put('/{agenda}', 'update')->name('update');
            Route::patch('/{agenda}/geser', 'geser')->name('geser');
            Route::delete('/{agenda}', 'destroy')->name('destroy');
        });


        Route::get('/pengaturan-toko', [PengaturanTokoController::class, 'edit'])->name('pengaturan_toko.edit');
        Route::put('/pengaturan-toko', [PengaturanTokoController::class, 'update'])->name('pengaturan_toko.update');
    });

    // semua function yang ada di ProdukController akan muncul didalam kode route
    Route::resource('produk', ProdukBackOffice::class)->except(['show']);

    // pesanan
    Route::get('/pesanan',                  [PesananController::class, 'index'])->name('pesanan.index');
    Route::get('/pesanan/{pesanan}',        [PesananController::class, 'show'])->name('pesanan.show');
    Route::patch('/pesanan/{pesanan}/status', [PesananController::class, 'ubahStatus'])->name('pesanan.status');
});
