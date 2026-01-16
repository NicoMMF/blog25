<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::view('/', 'welcome')->name('home');

Route::view('/contact', 'contact')->name('contact');

Route::get('/blog',[PostController::class, 'index'])->name('blog');

Route::view('/nosotros', 'about')->name('about');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

require __DIR__.'/settings.php';
