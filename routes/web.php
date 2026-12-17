<?php
use App\Http\Controllers\FinderController;
use Illuminate\Support\Facades\Route;
Route::get('/', [FinderController::class, 'index'])->name('finder');
Route::get('/pelanggan/cari', [FinderController::class, 'search'])->middleware('throttle:90,1')->name('finder.search');
