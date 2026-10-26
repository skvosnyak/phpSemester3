<?php

use App\Http\Controllers\API\ArticleController;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Route;

// Все роуты получают префикс /api (подключены в bootstrap/app.php)

// Публичные роуты
Route::post('/register', [AuthController::class, 'register'])->name('api.register');
Route::post('/login', [AuthController::class, 'login'])->name('api.login');

Route::get('/articles', [ArticleController::class, 'index'])->name('api.articles.index');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('api.articles.show')
    ->whereNumber('article')
    ->middleware('log.article.view');

// Защищённые роуты — заголовок Authorization: Bearer <token>
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user'])->name('api.user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('api.logout');

    Route::apiResource('articles', ArticleController::class)
        ->except(['index', 'show'])
        ->names('api.articles');
});
