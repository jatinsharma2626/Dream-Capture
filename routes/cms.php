<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CMS\UserManagement\UserController;


Route::middleware('auth')->prefix('cms')->group(function () {


    Route::get('/', function () {
        return view('cms.dashboard');
    });

    Route::resource('user', UserController::class);



});
