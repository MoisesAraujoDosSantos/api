<?php

use App\Http\Route;

Route::get('/', 'HomeController@index');

Route::post('/users/create','HomeController@store');
Route::get('/users', 'HomeController@fetch');

Route::post('/users/login','UserController@login');
Route::get('/account','UserController@fetch');
Route::post('/account/create','UserController@store');
Route::put('/account/update', 'UserController@update');
Route::delete('/account/delete', 'UserController@remove');

