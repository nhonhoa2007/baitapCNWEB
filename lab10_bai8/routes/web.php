<?php

use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'create']);
Route::get('/admin/create', [PostController::class, 'create']);
Route::post('/admin/create', [PostController::class, 'store']);
