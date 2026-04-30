<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArticleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/articles', [ArticleController::class, 'index']);

Route::get('/articles/create', [ArticleController::class, 'update']);

Route::post('/articles', [ArticleController::class, 'store']);

Route::get('/articles/{id}/edit', [ArticleController::class, 'edit']);

Route::put('/articles/{id}', [ArticleController::class, 'update']);

Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);