<?php

// Public & Auth
use App\Livewire\Auth\Login;
use App\Livewire\PublicProductList;

// Admin
use App\Livewire\Admin\Produk\Index as Produk;
use App\Livewire\Admin\Produk\Form as FormProduk;
use App\Livewire\Admin\Kategori\Index as Kategori;
use App\Livewire\Admin\Kategori\Form as FormKategori;
use App\Livewire\Admin\Kasir\Index as Kasir;
use App\Livewire\Admin\Kasir\Form as FormKasir;

// Transaksi
use App\Livewire\Transaksi\Transaksi;
use App\Livewire\Transaksi\RiwayatTransaksi;

// Customer
use App\Livewire\Customer\Dashboard as CustomerDashboard;
use App\Livewire\Customer\Order as CustomerOrder;
use App\Livewire\Customer\History as CustomerHistory;
use App\Livewire\Customer\Payment;
use App\Livewire\Customer\Register;

// Kasir (Tambahan dari kode pertama)
use App\Livewire\Kasir\Notifikasi;
use App\Livewire\Kasir\OrderManagement;

use App\Livewire\Kasir\PembayaranCustomer;

// User Profile
use App\Livewire\User\ProfilePhoto;

// Middleware
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\KasirMiddleware;
use App\Http\Middleware\CustomerMiddleware;
use App\Http\Middleware\UserProfileMiddleware;

// Controllers
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\AboutController;

use Illuminate\Support\Facades\Route;


// ===========================
// Public Routes
// ===========================
Route::get('/', PublicProductList::class)->name('home');
Route::get('/produk', PublicProductList::class)->name('public.products');
Route::get('/tentang', [AboutController::class, 'index'])->name('public.about');
Route::get('/login', Login::class)->name('login');


// ===========================
// Admin Routes
// ===========================
Route::middleware([AdminMiddleware::class])
    ->prefix('admin')
    ->group(function () {
        // Produk
        Route::get('produk', Produk::class)->name('produk.index');
        Route::get('produk/form/{produkId?}', FormProduk::class)->name('produk.form');

        // Kategori
        Route::get('kategori', Kategori::class)->name('kategori.index');
        Route::get('kategori/form/{kategoriId?}', FormKategori::class)->name('kategori.form');

        // Kasir
        Route::get('kasir', Kasir::class)->name('kasir.index');
        Route::get('kasir/form/{kasirId?}', FormKasir::class)->name('kasir.form');
    });


// ===========================
// Kasir Routes
// ===========================
Route::middleware([KasirMiddleware::class])
    ->prefix('kasir')
    ->group(function () {

        // Transaksi Kasir
        Route::get('/transaksi', Transaksi::class)->name('transaksi');

        // Notifikasi
        Route::get('/notifikasi', Notifikasi::class)->name('kasir.notifikasi');

        // Manajemen Pesanan
        Route::get('/order-management', OrderManagement::class)->name('kasir.order-management');



        // Pembayaran Customer
        Route::get('/pembayaran', PembayaranCustomer::class)->name('kasir.pembayaran');
    });


// ===========================
// Customer Routes
// ===========================
Route::middleware([CustomerMiddleware::class])
    ->prefix('customer')
    ->group(function () {
        Route::get('dashboard', CustomerDashboard::class)->name('customer.dashboard');
        Route::get('order', CustomerOrder::class)->name('customer.order');
        Route::get('history', CustomerHistory::class)->name('customer.history');
        Route::get('payment/{transactionId}', Payment::class)->name('customer.payment');
    });

// Customer Registration
Route::get('/customer/register', Register::class)->name('customer.register');


// ===========================
// User Route (All Roles)
// ===========================
Route::middleware([UserProfileMiddleware::class])->group(function () {
    Route::get('user/profile', ProfilePhoto::class)->name('user.profile');
});


// ===========================
// Riwayat Transaksi (Auth)
// ===========================
Route::middleware(['auth'])->group(function () {
    Route::get('riwayat-transaksi', RiwayatTransaksi::class)->name('riwayat.transaksi');
});

// ===========================
// Receipt Routes (Auth)
// ===========================
Route::middleware(['auth'])->group(function () {
    Route::get('/receipt/{transactionId}/pdf', [App\Http\Controllers\ReceiptController::class, 'generatePDF'])->name('receipt.pdf');
    Route::get('/receipt/{transactionId}/preview', [App\Http\Controllers\ReceiptController::class, 'preview'])->name('receipt.preview');
});


// ===========================
// Midtrans Callback
// ===========================
Route::post('midtrans/notification', [MidtransController::class, 'notification'])->name('midtrans.notification');
