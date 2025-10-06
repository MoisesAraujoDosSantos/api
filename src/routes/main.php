<?php

use App\Http\Route;

Route::get('/', 'HomeController@index');

Route::post('/users/create','HomeController@store');
Route::post('/users/login','HomeController@login');
Route::get('/users', 'HomeController@fetch');

Route::get('/account','UserController@fetch');
Route::put('/account/update', 'UserController@update');
Route::delete('/account/delete', 'UserController@remove');

