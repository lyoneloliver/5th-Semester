<?php

use App\Http\Controllers\HelloController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/hello');
Route::get('/hello', [HelloController::class, 'index'])->name('hello');
