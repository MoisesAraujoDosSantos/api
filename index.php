<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/routes/main.php';

use App\Core\Core;
use App\Http\Route;
//depois trocar pro dominio do front
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
Core::dispatch(Route::routes());