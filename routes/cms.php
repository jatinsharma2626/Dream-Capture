<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CMS\BlogController;
use App\Http\Controllers\CMS\DashboardController;
use App\Http\Controllers\CMS\UserManagement\UserController;


Route::middleware(['auth','verified'])->prefix('cms')->group(function () {

    Route::get('/',             [DashboardController::class, 'welcome']);
    Route::resource('user',     UserController::class);
    Route::resource('blog',     BlogController::class);


});
