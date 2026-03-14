<?php

use App\Http\Controllers\ManyToOneController;
use App\Http\Controllers\OneToManyController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/', fn() => 'Hello There');

Route::get('/onetomany/{oneToMany}', [OneToManyController::class, 'show']);
Route::get('/manytoone/{manyToOne}', [ManyToOneController::class, 'show']);
