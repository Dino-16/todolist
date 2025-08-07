<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\TasksController;
use App\Http\Controllers\User\CategoryController;
use App\Http\Controllers\User\ProfileImageController;



Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');


Route::get('/login', [LoginController::class, 'index'])->middleware('guest')->name('login-form');
Route::post('/login', [LoginController::class, 'store'])->name('login');

Route::get('/logout', [LogoutController::class, 'store'])->middleware('auth')->name('logout');

Route::get('/register', [RegisterController::class, 'index'])->middleware('guest')->name('register-form');
Route::post('/register', [RegisterController::class, 'store'])->name('register');

//for users
Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('auth')->name('dashboard');
Route::get('/profile', [ProfileController::class, 'index'])->middleware('auth')->name('profile');
Route::get('/tasks', [TasksController::class, 'index'])->middleware('auth')->name('tasks');
Route::get('/category', [CategoryController::class, 'index'])->middleware('auth')->name('category');

//tasks crud
Route::post('/tasks/create', [TasksController::class, 'store'])->middleware('auth')->name('tasks.store');
Route::put('/tasks/{task}', [TasksController::class, 'update'])->middleware('auth')->name('tasks.update');
Route::delete('/tasks/{task}', [TasksController::class, 'destroy'])->middleware('auth')->name('tasks.delete');

Route::post('/profile-image', [ProfileImageController::class, 'store'])->name('profile-images.store');
Route::delete('/profile-image', [ProfileImageController::class, 'destroy'])->name('profile-images.destroy');