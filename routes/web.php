<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\AboutController;
use App\Http\Controllers\Web\ServicesController;
use App\Http\Controllers\Web\ProjectsController;
use App\Http\Controllers\Web\BlogController;
use App\Http\Controllers\Web\ContactController;
use Illuminate\Support\Facades\Route;

/* ---------------------------------------------------------------
   Old index (kept for backward compatibility)
--------------------------------------------------------------- */
Route::get('/old-home', function () {
    return view('web.index');
});

/* ---------------------------------------------------------------
   New pages — controller-based
--------------------------------------------------------------- */
Route::get('/',     [HomeController::class,     'index'])->name('new-home');
Route::get('/about',    [AboutController::class,    'index'])->name('new-about');
Route::get('/services', [ServicesController::class, 'index'])->name('new-services');
Route::get('/projects', [ProjectsController::class, 'index'])->name('new-projects');
Route::get('/projects/{slug}', [ProjectsController::class, 'show'])->name('project.show');
Route::get('/blog',     [BlogController::class,     'index'])->name('new-blog');
Route::get('/contact',  [ContactController::class,  'index'])->name('new-contact');
Route::post('/contact', [ContactController::class,  'submit'])->name('contact.submit');

Route::redirect('/index.html', '/');

Route::get('/old-about', function () {
    return view('web.about');
});

Route::get('/old-about-us', function () {
    return view('web.about');
});



Route::get('/old-blog', function () {
    return view('web.blog');
});



Route::get('/old-blogs', function () {
    return view('web.blog');
});


Route::get('/old-projects', [ProjectsController::class, 'index']);


Route::get('/old-services', function () {
    return view('web.services');
});


Route::get('/old-contact', function () {
    return view('web.contact');
});

Route::get('/old-contact-us', function () {
    return view('web.contact');
});


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

// Route::middleware('auth')->group(function () {
//     Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//     Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//     Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
// });

require __DIR__.'/auth.php';
require __DIR__.'/cms.php';
