<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('articles.index');
});

Route::resource('categories', CategoryController::class)->except(['show']);
Route::resource('articles', ArticleController::class);
