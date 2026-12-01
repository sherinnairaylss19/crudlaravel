<?php

use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;
Route::get('/', function () {
    $title = 'Login Page';
    $slug = 'dashboard';
    return view('/dashboard',compact('title','slug'));
});
Route::get('/dashboard', function () {
    $title = 'Dashboard';
    $slug = 'dashboard';
    return view('/dashboard',compact('title','slug'));
});
