<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.index');
});

Route::get('/simulador', function () {
    return view('public.index');
});

Route::get('/multi-agente', function () {
    return view('public.index');
});

Route::get('/chat', function () {
    return view('public.index');
});
