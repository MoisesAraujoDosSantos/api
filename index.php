<?php

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/src/routes/main.php';

use Ipeweb\App\Core\Core;
use Ipeweb\App\Http\Route;

Core::dispatch(Route::routes());