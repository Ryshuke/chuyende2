<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::prefix('portfolio')
    ->name('portfolio.')
    ->group(function () {

        Route::get('/', [PortfolioController::class, 'home'])
            ->name('home');

        Route::get('/projects', [PortfolioController::class, 'projects'])
            ->name('projects');

        Route::get('/contact', [PortfolioController::class, 'contact'])
            ->name('contact');
});
