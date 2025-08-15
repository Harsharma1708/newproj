<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ErrorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PartnerController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Home page route (GET) - default landing page
Route::get('/', [HomeController::class, 'index'])->name('home.index');

// Home page form submit route (POST) - same URL as GET for simplicity
Route::post('/', [HomeController::class, 'store'])->name('home.store');

// Optional: Home page GET with /home URL
Route::get('/home', [HomeController::class, 'index'])->name('home.get');

// About page routes: GET for showing page, POST for form submit
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::post('/about', [AboutController::class, 'submitForm'])->name('about.submit');

// Contact page routes (GET + POST)
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

// Team pages routes
Route::get('/team', [TeamController::class, 'index'])->name('team');
Route::get('/teammember', [TeamController::class, 'teamMember'])->name('teammember');
Route::get('/teammemberone', [TeamController::class, 'teamMemberOne'])->name('teammemberone');

// Service page route (GET)
Route::get('/service', [ServiceController::class, 'index'])->name('service');

// Partner page route (GET)
Route::get('/partner', [PartnerController::class, 'index'])->name('partner');

// Error page route (GET)
Route::get('/error', [ErrorController::class, 'index'])->name('error');
