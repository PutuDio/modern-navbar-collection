<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\NavbarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'index'])->name('catalog');
Route::get('/navbar/{navbar:slug}', [NavbarController::class, 'show'])->name('navbar.show');