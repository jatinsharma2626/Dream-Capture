<?php


use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('web.index');
});

Route::redirect('/index.html', '/');

Route::get('/about', function () {
    return view('web.about');
});

Route::get('/about-us', function () {
    return view('web.about');
});

Route::get('/about-us.html', function () {
    return view('web.about');
});

Route::get('/blog', function () {
    return view('web.blog');
});

Route::get('/blog.html', function () {
    return view('web.blog');
});

Route::get('/blogs', function () {
    return view('web.blog');
});

Route::get('/blogs.html', function () {
    return view('web.blog');
});

Route::get('/projects', function () {
    return view('web.projects');
});

Route::get('/projects.html', function () {
    return view('web.projects');
});

Route::get('/services', function () {
    return view('web.services');
});

Route::get('/services.html', function () {
    return view('web.services');
});

Route::get('/contact', function () {
    return view('web.contact');
});

Route::get('/contact-us', function () {
    return view('web.contact');
});

Route::get('/contact-us.html', function () {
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
