<?php

use App\Http\Controllers\CategorieController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/index', [CategorieController::class, 'index'])->name('index');
Route::post('/store',[CategorieController::class,'store'])->name('store');
Route::get('/liste', [CategorieController::class, 'liste']);

