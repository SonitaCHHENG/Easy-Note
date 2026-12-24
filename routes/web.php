<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TaskController;

//home page
Route::get('/', function () {
    return redirect('/tasks');
});

//registeration routes
Route::middleware('guest') -> group(function(){

    Route::get('/register', [RegisterController::class, 'showRegisterForm']);

    Route::post('register', [RegisterController::class, 'register']);

    //Login routes
    Route::get('/login', [LoginController::class, 'showLoginForm'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login']);
});

//logout route
Route::post('/logout', [LoginController::class, 'logout'])
    -> middleware('auth');

//remporary protected route for testing login
Route::get('/tasks', [TaskController::class, 'index'])
    ->middleware('auth');

Route::get('/tasks/create', [TaskController::class, 'create'])
    ->middleware('auth');

Route::post('/tasks', [TaskController::class, 'store'])
    ->middleware('auth');

Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->middleware('auth');

Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->middleware('auth');

Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->middleware('auth');

Route::patch('/tasks/{task}/status', [TaskController::class, 'toggleStatus'])
    ->middleware('auth');