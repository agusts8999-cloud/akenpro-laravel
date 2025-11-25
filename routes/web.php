<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DownloadController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jasa', [ServiceController::class, 'index'])->name('services');
Route::get('/produk', [ProductController::class, 'index'])->name('products');
Route::get('/tentang-kami', [PageController::class, 'about'])->name('about');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'submit'])->name('contact.submit');
Route::get('/penawaran', [PageController::class, 'penawaran'])->name('penawaran');
Route::get('/support', [DownloadController::class, 'index'])->name('downloads');
Route::get('/downloads/{id}', [DownloadController::class, 'download'])->name('downloads.file');
Route::get('/{slug}', [PageController::class, 'show'])->name('page.show');
