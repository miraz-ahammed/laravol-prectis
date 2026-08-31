<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello, আমি Laravel শিখছি!';
});

Route::get('/My', function (){
    return 'My, name is parvez patwaryy';
});
Route::get('/registration',function(){
    return 'registration page ia running';
});
Route::get('/userpage',function(){
    return 'this is user page';
});