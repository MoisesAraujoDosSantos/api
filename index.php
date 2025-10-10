<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/routes/main.php';
require_once __DIR__ . '/config/.env';

use App\Core\Core;
use App\Http\Middleware\CorsMiddleware;
use App\Http\Route;



CorsMiddleware::handle();
Core::dispatch(Route::routes());