<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;

Route::resource('guru', GuruController::class);