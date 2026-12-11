<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
Route::resource('clients', ClientController::class)->except(['show']);
