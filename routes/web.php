<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SensorController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/about', function () {
    return view ('about');
});

Route::get('/home', function () {
    return view ('home');
})->name('home.page') ;

Route::get('/sensor', [SensorController::class, 'index'])->name('sensor.index');
Route::post('/sensor', [SensorController::class, 'store'])->name('sensor.store');