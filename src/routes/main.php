<?php

use App\Http\Route;

Route::get('/', 'HomeController@index');


Route::post('/account/create','UserController@store');
Route::post('/account/login','UserController@login');
Route::get('/account/me','UserController@fetch');
Route::put('/account', 'UserController@update');
Route::delete('/account', 'UserController@remove');

Route::get('/admin/users','AdminController@listUsers');


// é impossivel revogar um jwt diretamente, pq ele é stateless

// resolvi, no logout vou apagar o jwt e ai vou ter uma rota que sempre que trocar de tela va verificar se o 
// jwt é valido/existe, e se nao existir manda alguma mensagem para o front redirecionar para a tela de login

// o melhor caminho é o front guardar o jwt no cookie dele e mandar em cada requisição



// por exemplo https://leopard.api.ipeweb.tech/public/uploads/profile-picture/$imageName.png