<?php

use Illuminate\Support\Facades\Route;


Route::get('/header', fn() => view('partials.header'));


Route::get('products', function () {
    return view('products');
});

Route::get('contact', function () {
    return view('contact');
});

Route::get('categorieen', function () {
    return view('categorieen');
});

Route::get('referenties', function () {
    return view('referenties');
});

Route::get('home', function () {
    return view('home');
});