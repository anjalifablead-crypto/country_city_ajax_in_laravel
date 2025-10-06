<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/



Route::get('/', [UserController::class, 'index'])->name('users.index');
Route::get('/users/fetch', [UserController::class, 'fetch']);

Route::post('/users/store', [UserController::class, 'store'])->name('users.store');
Route::get('/users/edit/{id}', [UserController::class, 'edit']);
Route::delete('/users/delete/{id}', [UserController::class, 'destroy']);

Route::get('/countries', [UserController::class, 'getCountries']);
Route::get('/cities/{country_id}', [UserController::class, 'getCities']);
