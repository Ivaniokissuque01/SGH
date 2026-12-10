<?php

use Illuminate\Support\Facades\Route;

Route::view('/dashboard', 'admin.dashboard.index')->name('dashboard');
