<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

//home page
Route::get('/', function () {
    return redirect('/tasks');
});

//registeration routes
Route::middleware('guest') -> group(function(){

    Route::get('/register', [RegisterController::class, 'showRegisterForm']);

    Route::post('register', [RegisterController::class, 'register']);

    //Login routes
    Route::get('/login', [LoginController::class, 'showLoginForm']);

    Route::post('/login', [LoginController::class, 'login']);
});

//logout route
Route::post('/logout', [LoginController::class, 'logout'])
    -> middleware('auth');

//remporary protected route for testing login
Route::get('/tasks', function(){
    return view('tasks.index');
}) -> middleware('auth');