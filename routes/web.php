<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthControllers;

Route::get('/', function () {
    if(session()->get('user'))
    {
        return redirect('/dashboard');
    }
    return view('login');
});

Route ::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route ::get('/login', [AuthController::class, 'login'])->name('login.submit');
Route ::get('/dashboard', [AuthController::class, 'showdashboard'])->name('dashboard');
Route ::get('/logout', [AuthController::class, 'logout'])->name('logout');