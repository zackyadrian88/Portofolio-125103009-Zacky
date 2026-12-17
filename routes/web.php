<?php

use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('home');
Route::get('/index.php', [PortfolioController::class, 'index']);

Route::get('/portfolio', [PortfolioController::class, 'portfolio'])->name('portfolio');
Route::get('/portfolio.php', [PortfolioController::class, 'portfolio']);

Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/contact.php', [PortfolioController::class, 'contact']);
Route::get('/contact/kota/{id}', [PortfolioController::class, 'kota'])->name('contact.kota');
Route::post('/contact', [PortfolioController::class, 'storeContact'])->name('contact.store');

Route::get('/api-explorer', [PortfolioController::class, 'apiExplorer'])->name('api.explorer');
