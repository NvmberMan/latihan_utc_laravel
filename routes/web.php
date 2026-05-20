<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

//1. Tampilkan halaman login ketika pertama kali dibuka.
Route::get('/', function () {
    return redirect(route('auth.login'));
});

Route::prefix('auth')->name('auth.')->group(function(){
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('do.login');
});

Route::prefix('events')->name('events.')->group(function (){
    Route::get('/', [EventController::class, 'index'])->name('index');
    Route::get('/create', [EventController::class, 'create'])->name('create');
    Route::post('/insert', [EventController::class, 'insert'])->name('insert');
    Route::get('/edit/{id}', [EventController::class, 'edit'])->name('edit');
    Route::post('/update/{id}', [EventController::class, 'update'])->name('update');
    Route::get('/detail/{id}', [EventController::class, 'detail'])->name('detail');
    Route::post('/delete/{id}', [EventController::class, 'delete'])->name('delete');
});

Route::prefix('transactions')->name('transactions.')->group(function (){
    Route::get('/', [TransactionController::class, 'index'])->name('index');
    Route::get('/create/{id}', [TransactionController::class, 'create'])->name('create');
    Route::post('/insert/{id}', [TransactionController::class, 'insert'])->name('insert');
    Route::delete('/delete/{id}', [TransactionController::class, 'delete'])->name('delete');
});

Route::get('/home', [HomeController::class, 'index'])->name('home');