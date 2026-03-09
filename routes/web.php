<?php

use App\Http\Controllers\MyFirstWebsiteController;
use Illuminate\Support\Facades\Route;

Route::get('/myfirstwebsite', [MyFirstWebsiteController::class, 'home'])->name('home');
Route::get('/myfirstwebsite/services', [MyFirstWebsiteController::class, 'services'])->name('services');
Route::get('/myfirstwebsite/contact', [MyFirstWebsiteController::class, 'contact'])->name('contact');
