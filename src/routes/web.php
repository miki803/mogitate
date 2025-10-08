<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;



Route::get('/products', [ProductController::class, 'index']); // 商品一覧
Route::get('/products/register', [ProductController::class, 'create']); // 登録画面
Route::post('/products', [ProductController::class, 'store']); // 登録処理
Route::get('/products/{product}', [ProductController::class, 'show']); // 商品詳細
Route::get('/products/{product}/update', [ProductController::class, 'edit']); // 編集画面
Route::put('/products/{product}', [ProductController::class, 'update']); // 更新処理

Route::delete('/products/{product}/delete', [ProductController::class, 'destroy']); // 削除
Route::get('/products/search', [ProductController::class, 'search']); // 検索
