<?php

use Illuminate\Support\Facades\Route;

// End User
Route::get('/', fn() => view('enduser.home'))->name('home');
Route::get('/services', fn() => view('enduser.service'))->name('services');
Route::get('/blog', fn() => view('enduser.blogs'))->name('blog.index');
Route::get('/trekking', fn() => view('trekking.index'))->name('trekking.index');
Route::get('/about', fn() => view('home.about'))->name('about');
