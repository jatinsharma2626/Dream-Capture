<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CMS\BlogController;
use App\Http\Controllers\CMS\PageController;
use App\Http\Controllers\CMS\PageDetailController;
use App\Http\Controllers\CMS\DashboardController;
use App\Http\Controllers\CMS\UserManagement\UserController;


Route::middleware(['auth','verified'])->prefix('cms')->group(function () {

    Route::get('/dashboard',        [DashboardController::class, 'welcome'])->name('dashboard');
    Route::resource('user',         UserController::class);
    Route::resource('blog',         BlogController::class);
    Route::resource('page',         PageController::class);
    Route::resource('page.detail',  PageDetailController::class)->except(['show']);


});
