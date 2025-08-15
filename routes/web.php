<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

Route::get('/shop', function () {
    return view('shop');
});



Route::get('/contact-us', function () {
    return view('contact');
});

Route::get('/product-details', function () {
    return view('product-details');
});

Route::get('/product-details-in', function () {
    return view('product-detail-v2');
});

