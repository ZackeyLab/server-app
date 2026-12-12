<?php

use Illuminate\Support\Facades\Route;

// 公開ルート（誰でもアクセス可能）
Route::middleware('web')->group(function () {
    Route::view('/', 'home')->name('home');
});

// ゲスト専用ルート（未認証のみ）
Route::middleware('guest')->group(function () {
    
});

// 認証済みルート
Route::middleware('auth')->group(function () {
    
});