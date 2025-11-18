<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return view('welcome');
});

use App\Http\Controllers\DrinksController;

Route::get('/', [DrinksController::class, 'index']);
