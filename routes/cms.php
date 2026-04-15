<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CMS\BlogController;
use App\Http\Controllers\CMS\CustomerController;
use App\Http\Controllers\CMS\PageController;
use App\Http\Controllers\CMS\PageDetailController;
use App\Http\Controllers\CMS\DashboardController;
use App\Http\Controllers\CMS\FaqController;
use App\Http\Controllers\CMS\OurAchievementController;
use App\Http\Controllers\CMS\ProjectController;
use App\Http\Controllers\CMS\SocialController;
use App\Http\Controllers\CMS\ServiceController;
use App\Http\Controllers\CMS\TagController;
use App\Http\Controllers\CMS\TeamController;
use App\Http\Controllers\CMS\TestimonialController;
use App\Http\Controllers\CMS\UserManagement\UserController;


Route::middleware(['auth','verified'])->prefix('cms')->group(function () {

    Route::get('/dashboard',          [DashboardController::class, 'welcome'])->name('dashboard');
    Route::resource('user',            UserController::class);
    Route::resource('blog',            BlogController::class);
    Route::resource('page',            PageController::class);
    Route::resource('page.detail',     PageDetailController::class)->except(['show']);
    Route::resource('project',         ProjectController::class)->except(['show']);
    Route::resource('customer',        CustomerController::class)->except(['show']);
    Route::resource('service',         ServiceController::class)->except(['show']);
    Route::resource('faq',             FaqController::class)->except(['show']);
    Route::resource('social',          SocialController::class)->except(['show']);
    Route::resource('tag',             TagController::class)->except(['show']);
    Route::resource('team',            TeamController::class)->except(['show']);
    Route::resource('testimonial',     TestimonialController::class)->except(['show']);
    Route::resource('our-achievement', OurAchievementController::class)->except(['show']);


});
