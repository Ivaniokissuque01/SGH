<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\RoomTypeController;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
