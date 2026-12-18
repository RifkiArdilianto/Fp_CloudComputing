<?php

use App\Http\Controllers\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OrderPackageController as AdminOrderPackageController;
use App\Http\Controllers\Admin\ServerController as AdminServerController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\Client\AccountController as ClientAccountController;
use App\Http\Controllers\Client\DashboardController as ClientDashboardController;
use App\Http\Controllers\Client\DatabaseController as ClientDatabaseController;
use App\Http\Controllers\Client\FileFtpController as ClientFileFtpController;
use App\Http\Controllers\Client\InvoiceController as ClientInvoiceController;
use App\Http\Controllers\Client\TicketController as ClientTicketController;
use App\Http\Controllers\Client\VpsController as ClientVpsController;
use App\Http\Controllers\Client\WebsiteController as ClientWebsiteController;
use App\Http\Controllers\PublicWebsiteController;
use Illuminate\Support\Facades\Route;

// Public Website Jualan
Route::get('/', [PublicWebsiteController::class, 'landing'])->name('home');
Route::get('/paket/hosting', [PublicWebsiteController::class, 'hostingPackages'])->name('packages.hosting');
Route::get('/paket/vps', [PublicWebsiteController::class, 'vpsPackages'])->name('packages.vps');
Route::get('/bantuan', [PublicWebsiteController::class, 'help'])->name('help.index');
Route::post('/bantuan', [PublicWebsiteController::class, 'submitQuestion'])
    ->middleware('throttle:help')
    ->name('help.submit');

// Checkout & Pembayaran
Route::get('/pesan/{package:slug?}', [CheckoutController::class, 'create'])->name('checkout.create');
Route::post('/pesan', [CheckoutController::class, 'store'])
    ->middleware('throttle:checkout')
    ->name('checkout.store');
Route::get('/bayar/{invoice:invoice_number}', [CheckoutController::class, 'pay'])->name('checkout.pay');
Route::post('/bayar/{invoice:invoice_number}', [CheckoutController::class, 'uploadProof'])
    ->middleware('throttle:checkout')
    ->name('checkout.upload-proof');
Route::get('/pesanan/{invoice:invoice_number}/status', [CheckoutController::class, 'status'])->name('checkout.status');

// Autentikasi
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');

Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:login')
        ->name('login.post');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:register')
        ->name('register.post');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->middleware('throttle:forgot-password')
        ->name('password.email');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel Admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/pelanggan', [AdminClientController::class, 'index'])->name('clients.index');
    Route::post('/pelanggan', [AdminClientController::class, 'store'])->name('clients.store');
    Route::get('/pelanggan/{client}', [AdminClientController::class, 'show'])->name('clients.show');
    Route::patch('/pelanggan/{client}/paket', [AdminClientController::class, 'updatePackage'])->name('clients.update-package');
    Route::post('/pelanggan/{client}/suspend', [AdminClientController::class, 'toggleSuspend'])->name('clients.toggle-suspend');
    Route::post('/pelanggan/{client}/reset-password', [AdminClientController::class, 'resetPassword'])->name('clients.reset-password');
    Route::delete('/pelanggan/{client}', [AdminClientController::class, 'destroy'])->name('clients.destroy');

    Route::get('/pesanan-paket', [AdminOrderPackageController::class, 'index'])->name('orders-packages.index');
    Route::post('/pesanan/{invoice}/approve', [AdminOrderPackageController::class, 'approveInvoice'])->name('orders-packages.approve');
    Route::post('/pesanan/{invoice}/reject', [AdminOrderPackageController::class, 'rejectInvoice'])->name('orders-packages.reject');
    Route::post('/paket', [AdminOrderPackageController::class, 'storePackage'])->name('packages.store');
    Route::put('/paket/{package}', [AdminOrderPackageController::class, 'updatePackage'])->name('packages.update');

    Route::get('/server', [AdminServerController::class, 'index'])->name('server.index');
    Route::post('/server/service/{service}', [AdminServerController::class, 'manageService'])->name('server.service');
    Route::post('/server/containers', [AdminServerController::class, 'storeContainer'])->name('server.containers.store');
    Route::post('/server/containers/{container}', [AdminServerController::class, 'manageContainer'])->name('server.containers.manage');
    Route::get('/server/logs', [AdminServerController::class, 'logs'])->name('server.logs');

    Route::get('/tiket', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::post('/tiket/{ticket}/reply', [AdminTicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/tiket/{ticket}/close', [AdminTicketController::class, 'close'])->name('tickets.close');

    Route::get('/pengaturan', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/pengaturan/test-connection', [AdminSettingController::class, 'testConnection'])->name('settings.test-connection');
});

// Panel User / Client
Route::prefix('client')->name('client.')->middleware(['auth', 'role:client'])->group(function () {
    Route::get('/dashboard', [ClientDashboardController::class, 'index'])->name('dashboard');

    Route::get('/website', [ClientWebsiteController::class, 'index'])->name('websites.index');
    Route::get('/website/tambah', [ClientWebsiteController::class, 'create'])->name('websites.create');
    Route::post('/website', [ClientWebsiteController::class, 'store'])->name('websites.store');
    Route::get('/website/{domain}', [ClientWebsiteController::class, 'show'])->name('websites.show');
    Route::put('/website/{domain}', [ClientWebsiteController::class, 'update'])->name('websites.update');
    Route::post('/website/{domain}/ssl', [ClientWebsiteController::class, 'issueSsl'])->name('websites.ssl');
    Route::delete('/website/{domain}', [ClientWebsiteController::class, 'destroy'])->name('websites.destroy');

    Route::get('/file-ftp', [ClientFileFtpController::class, 'index'])->name('files.index');
    Route::post('/file-ftp/mkdir', [ClientFileFtpController::class, 'createDirectory'])->name('files.mkdir');
    Route::post('/file-ftp/upload', [ClientFileFtpController::class, 'upload'])->name('files.upload');
    Route::post('/file-ftp/save', [ClientFileFtpController::class, 'saveFile'])->name('files.save');
    Route::patch('/file-ftp/rename', [ClientFileFtpController::class, 'rename'])->name('files.rename');
    Route::delete('/file-ftp/delete', [ClientFileFtpController::class, 'deletePath'])->name('files.delete');
    Route::post('/file-ftp/ftp', [ClientFileFtpController::class, 'storeFtp'])->name('files.ftp.store');
    Route::patch('/file-ftp/ftp/{ftpAccount}/password', [ClientFileFtpController::class, 'changeFtpPassword'])->name('files.ftp.password');

    Route::get('/database', [ClientDatabaseController::class, 'index'])->name('databases.index');
    Route::post('/database', [ClientDatabaseController::class, 'store'])->name('databases.store');
    Route::delete('/database/{database}', [ClientDatabaseController::class, 'destroy'])->name('databases.destroy');

    Route::get('/vps', [ClientVpsController::class, 'index'])->name('vps.index');
    Route::post('/vps/{container}/action', [ClientVpsController::class, 'action'])->name('vps.action');

    Route::get('/tagihan', [ClientInvoiceController::class, 'index'])->name('invoices.index');
    Route::get('/tagihan/{invoice}', [ClientInvoiceController::class, 'show'])->name('invoices.show');

    Route::get('/bantuan', [ClientTicketController::class, 'index'])->name('tickets.index');
    Route::post('/bantuan', [ClientTicketController::class, 'store'])->name('tickets.store');
    Route::post('/bantuan/{ticket}/reply', [ClientTicketController::class, 'reply'])->name('tickets.reply');
    Route::post('/bantuan/{ticket}/close', [ClientTicketController::class, 'close'])->name('tickets.close');

    Route::get('/akun', [ClientAccountController::class, 'index'])->name('account.index');
    Route::put('/akun/profile', [ClientAccountController::class, 'updateProfile'])->name('account.profile');
    Route::put('/akun/password', [ClientAccountController::class, 'updatePassword'])->name('account.password');
    Route::delete('/akun', [ClientAccountController::class, 'destroy'])->name('account.destroy');
});
