<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;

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

    // ユーザー関連のルート
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    // プロフィール関連のルート
    Route::patch('/profile/{user}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{profile}/file', [ProfileController::class, 'file'])->name('profile.file');

    // サーバー関連のルート
    Route::resource('servers', ServerController::class);
    // コンテナ
    Route::get('/container', [ContainerController::class,'index'])->name('container.index');

});
