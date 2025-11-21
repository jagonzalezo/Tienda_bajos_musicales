<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function(){ 
    return view('home'); 
})->name('home');

Route::get('/shop', function(){ 
    return view('shop'); 
})->name('shop');

Route::get('/checkout', function(){ 
    return view('checkout'); 
})->name('checkout');

Route::get('/register', function(){ 
    return view('auth.register'); 
})->name('register');

Route::get('/login', function(){ 
    return view('auth.login'); 
})->name('login');
