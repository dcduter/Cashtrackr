<?php

use Illuminate\Support\Facades\Route;

// metodo clousure, se usa view para que vaya la ruta del archivo
Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/register', function(){
    return view("auth.register");
})->name('register');
Route::get('/auth/login', function(){
    return view("auth.login");
})->name('login');

//metodo controlador
