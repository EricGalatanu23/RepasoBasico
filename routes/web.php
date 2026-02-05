<?php

use Illuminate\Support\Facades\Route;

Route::get('/hola', function () {
    return 'Hola Sandra';
});

Route::get('/usuario/{nombre}', function ($nombre) {
    return 'Hola ' . $nombre;
});

Route::get('/suma/{a}/{b}', function ($a, $b) {
    return $a + $b;
});

Route::get('/', function () {
    return view('welcome');
});
