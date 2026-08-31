<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function () {
    return 'Hello, আমি Laravel শিখছি!';
});

Route::get('/My', function () {
    return 'My, name is parvez patwaryy';
});
Route::get('/registration', function () {
    return 'registration page ia running';
});
Route::get('/userpage', function () {
    return 'this is user page';
});
Route::post('/user', function () {
    return 'User created successfully';
});
Route::post('/users', function () {
    return 'নতুন ইউজার তৈরি করা হলো';
});
Route::put('/users/{id}', function ($id) {
    return "ইউজার ID $id এর সম্পূর্ণ তথ্য আপডেট হলো";
});
Route::patch('/users/{id}', function ($id) {
    return "ইউজার ID $id এর আংশিক তথ্য আপডেট হলো";
});
Route::delete('/users/{id}', function ($id) {
    return "ইউজার ID $id ডিলিট করা হলো";
});
