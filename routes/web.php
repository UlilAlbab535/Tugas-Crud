<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.beranda');
});

Route::get('/beranda', function () {
    return view('user.beranda', [
        "title" => "Bot Creator Portofolio"
    ]);
});


Route::get('/home', function () {
    return view('home');
})->name('home');

Route::get('/user', function () {
    return view('user');
})->name('user');

Route::get('/portfolio', function () {
    return view('portofolio');
})->name('portfolio');

Route::get('/socials', function () {
    return view('socials');
})->name('socials');
