<?php

use App\Http\Controllers\MainController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MainController::class, 'showIndex'])-> name('home');
Route::get('/array', [MainController::class, 'showArray'])-> name('array');
Route::get('/shuffle', [MainController::class, 'shuffleArray'])-> name('shuffle');
Route::get('/cheap-first', [MainController::class, 'sortByPrice'])-> name('cheap-first');
Route::get('/over-1000', [MainController::class, 'filterByPrice'])-> name('over-1000');
