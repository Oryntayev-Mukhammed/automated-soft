<?php

use Illuminate\Support\Facades\Route;

Route::view('/app', 'base::index')->name('base.home');
Route::view('/generic', 'base::generic')->name('base.generic');
Route::view('/elements', 'base::elements')->name('base.elements');
Route::redirect('/', '/app');
