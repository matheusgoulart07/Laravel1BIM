<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/olamundo', function () {
    return "ola mundo";
});

Route::get('/faleconosco/{id?}',
function ($id = null)
{ return "recebi o valor = $id"; }
);

Route::post('/contato', function () {
    dd($_POST);
});

