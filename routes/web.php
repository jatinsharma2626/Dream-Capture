<?php

use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ServicesController;
use App\Http\Controllers\Web\ProjectsController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use Illuminate\Support\Facades\Route;




Route::get('/',                  [HomeController::class,     'index'])->name('home');
Route::get('/about',             [AboutController::class,    'index'])->name('about');
Route::get('/services',          [ServicesController::class, 'index'])->name('services');
Route::get('/projects',          [ProjectsController::class, 'index'])->name('projects');
Route::get('/projects/{url}',    [ProjectsController::class, 'show'])->name('project.show');
Route::get('/blog',              [BlogController::class,     'index'])->name('blog');
Route::get('/blog/{url}',        [BlogController::class,     'show'])->name('blog.show');
Route::get('/contact',           [ContactController::class,  'index'])->name('contact');
Route::post('/contact',          [ContactController::class,  'submit'])->name('contact.submit');


require __DIR__.'/auth.php';
require __DIR__.'/cms.php';
