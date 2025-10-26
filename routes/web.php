<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layouts.header');
});
Route::resource('product',ProductController::class);
Route::resource('category',CategoryController::class);
Route::resource('comment',CommentController::class);
Route::post('product/{product}/comment', [CommentController::class, 'store'])->name('product.comment.store');
  

