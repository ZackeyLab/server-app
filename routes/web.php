<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContainerController;

// 公開ルート（誰でもアクセス可能）
Route::middleware('web')->group(function () {

});

// ゲスト専用ルート（未認証のみ）
Route::middleware('guest')->group(function () {

});

// 認証済みルート
Route::middleware('auth')->group(function () {
    // ホームページのルート
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/servers/{server}/metrics', [HomeController::class, 'metrics'])->name('servers.metrics');
    // サーバーリソースのルート
    Route::resource('servers', ServerController::class);
    // コンテナ
    Route::get('/container', [ContainerController::class,'index'])->name('container.index');

});
