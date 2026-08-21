<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', ['title' => 'home']);
});

Route::get('/shopping', function () {
    return view('shopping', ['title' => 'shopping']);
});

Route::get('/contact', function () {
    return view('contact', ['title'=> 'contact']);
});
