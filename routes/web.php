<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BikeroutesController;

Route::get('/', function () {
    return view('home');
});

Route::get('/bikeroutes', [BikeroutesController::class  ,'index']);