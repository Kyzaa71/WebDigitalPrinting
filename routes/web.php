<?php

use Illuminate\Support\Facades\Route;

// Controllers Customer
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\PaymentController;

// Controllers Admin
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminProductController;
use App\Http\Controllers\Admin\AdminPaymentController;
use App\Http\Controllers\Admin\DesignFileController;
use App\Http\Controllers\Admin\WhatsappController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\KaryawanController;

// =============================================================
// CUSTOMER ROUTES (Publik - tidak perlu login)
// =============================================================

Route::get('/', [HomeController::class, 'index'])->name('home');

// Produk
Route::get('/produk',           [ProductController::class, 'index'])->name('products.index');
Route::get('/produk/{product}', [ProductController::class, 'show']) ->name('products.show');

// Pemesanan
Route::get( '/pesan', [OrderController::class, 'create'])->name('orders.create');
Route::post('/pesan', [OrderController::class, 'store']) ->name('orders.store');
Route::get( '/pesan/sukses/{orderNumber}', [OrderController::class, 'success'])->name('orders.success');

// Pembayaran Midtrans
Route::prefix('pesan/{orderNumber}/bayar')->name('orders.payment.')->group(function () {
    Route::get('/',        [PaymentController::class, 'show'])    ->name('show');
    Route::get('/token',   [PaymentController::class, 'getToken'])->name('token');
    Route::get('/selesai', [PaymentController::class, 'finish'])  ->name('finish');
    Route::get('/gagal',   [PaymentController::class, 'error'])   ->name('error');
    Route::get('/pending', [PaymentController::class, 'pending']) ->name('pending');
});

// Webhook Midtrans (dikecualikan dari CSRF di bootstrap/app.php)
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification');

// Tracking Pesanan
Route::get('/lacak',      [TrackingController::class, 'index']) ->name('tracking.index');
Route::get('/lacak/cari', [TrackingController::class, 'search'])->name('tracking.search');

// Shortcut: /lacak/DP-2025-0001 langsung tampilkan hasil
Route::get('/lacak/{orderNumber}', function (string $orderNumber) {
    return redirect()->route('tracking.search', ['order_number' => $orderNumber]);
})->name('tracking.direct');

// =============================================================
// ADMIN AUTH (Tidak perlu login)
// =============================================================

Route::prefix('admin')->name('admin.')->group(function () {

    Route::get( '/login',  [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',  [AuthController::class, 'login'])    ->name('login.post');
    Route::post('/logout', [AuthController::class, 'logout'])   ->name('logout');

    Route::get('/', function () {
        return auth()->check()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.login');
    });

    // =========================================================
    // ADMIN PANEL (Butuh login: admin & operator)
    // =========================================================
    Route::middleware('is.operator')->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Pesanan
        Route::prefix('pesanan')->name('orders.')->group(function () {
            Route::get('/',                   [AdminOrderController::class, 'index'])         ->name('index');
            Route::get('/{order}',             [AdminOrderController::class, 'show'])          ->name('show');
            Route::patch('/{order}/status',   [AdminOrderController::class, 'updateStatus'])  ->name('updateStatus');
            Route::patch('/{order}/operator', [AdminOrderController::class, 'assignOperator'])->name('assignOperator');
        });

        // File Desain Review
        Route::patch('/files/{file}/review', [DesignFileController::class, 'review'])->name('files.review');

        // Pembayaran
        Route::prefix('pembayaran')->name('payments.')->group(function () {
            Route::get('/',                       [AdminPaymentController::class, 'index']) ->name('index');
            Route::get('/{payment}',               [AdminPaymentController::class, 'show'])  ->name('show');
            Route::patch('/{payment}/verify',      [AdminPaymentController::class, 'verify'])->name('verify');
        });

        // WhatsApp Log (AJAX)
        Route::post('/whatsapp/{order}/log', [WhatsappController::class, 'log'])->name('whatsapp.log');

        // =========================================================
        // HANYA ADMIN
        // =========================================================
        Route::middleware('is.admin')->group(function () {

            // Produk
            Route::prefix('produk')->name('products.')->group(function () {
                Route::get('/',               [AdminProductController::class, 'index'])  ->name('index');
                Route::get('/buat',           [AdminProductController::class, 'create']) ->name('create');
                Route::post('/',              [AdminProductController::class, 'store'])  ->name('store');
                Route::get('/{product}/edit', [AdminProductController::class, 'edit'])   ->name('edit');
                Route::put('/{product}',      [AdminProductController::class, 'update']) ->name('update');
                Route::delete('/{product}',   [AdminProductController::class, 'destroy'])->name('destroy');
                Route::patch('/{id}/restore', [AdminProductController::class, 'restore'])->name('restore');
            });

            // Laporan
            Route::prefix('laporan')->name('reports.')->group(function () {
                Route::get('/',       [ReportController::class, 'index'])  ->name('index');
                Route::get('/export', [ReportController::class, 'export']) ->name('export');
            });
            //Karyawan 
            Route::prefix('karyawan')->name('karyawan.')->group(function () {
                Route::get('/',              [KaryawanController::class, 'index'])       ->name('index');
                Route::get('/tambah',        [KaryawanController::class, 'create'])      ->name('create');
                Route::post('/',             [KaryawanController::class, 'store'])       ->name('store');
                Route::get('/{karyawan}',    [KaryawanController::class, 'show'])        ->name('show');
                Route::get('/{karyawan}/edit',[KaryawanController::class, 'edit'])       ->name('edit');
                Route::put('/{karyawan}',    [KaryawanController::class, 'update'])      ->name('update');
                Route::patch('/{karyawan}/toggle', [KaryawanController::class, 'toggleActive'])->name('toggleActive');
            });

        }); // end is.admin

    }); // end is.operator

}); // end admin prefix