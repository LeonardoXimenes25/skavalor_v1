<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/aprende-sql', function () {
    return view('aprendeSql');
});

Route::get('/students', [StudentController::class, 'index']);
