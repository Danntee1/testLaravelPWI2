<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.beranda');
});

Route::get('/hello', function (){
    return view ('pages.hello');
});

Route::get('/profile', function () {
    return view ('pages.profile');
});

Route::get('/profile2', function (){
    return view ('pages.profile2');
});

Route::get('home', function (){
    return view ('pages.home');
});