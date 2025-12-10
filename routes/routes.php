<?php

use App\Services\Route;


Route::add('/', 'DashboardController', 'index', 'GET');
Route::add('/login', 'LoginController', 'index', 'GET');
