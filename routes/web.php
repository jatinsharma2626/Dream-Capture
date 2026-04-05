<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ServicesController;
use App\Http\Controllers\Web\ProjectsController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use Illuminate\Support\Facades\Route;




Route::get('/',     [HomeController::class,     'index'])->name('new-home');
Route::get('/about',    [AboutController::class,    'index'])->name('new-about');
Route::get('/services', [ServicesController::class, 'index'])->name('new-services');
Route::get('/projects', [ProjectsController::class, 'index'])->name('new-projects');
Route::get('/projects/{slug}', [ProjectsController::class, 'show'])->name('project.show');
Route::get('/blog',     [BlogController::class,     'index'])->name('new-blog');
Route::get('/contact',  [ContactController::class,  'index'])->name('new-contact');
Route::post('/contact', [ContactController::class,  'submit'])->name('contact.submit');


require __DIR__.'/auth.php';
require __DIR__.'/cms.php';
