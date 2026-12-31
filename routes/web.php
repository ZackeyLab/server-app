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

    // ユーザー関連のルート
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::patch('/profile/{user}', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/{profile}/file', [ProfileController::class, 'file'])->name('profile.file');

    // サーバー関連のルート
    Route::get('servers', [ServerController::class, 'index'])->name('servers.index');
    Route::get('/servers/{server}', [ServerController::class, 'show'])->name('servers.show');
    Route::post('/servers', [ServerController::class, 'store'])->name('servers.store');
    Route::put('/servers/{server}', [ServerController::class, 'update'])->name('servers.update');
    Route::delete('/servers/{server}', [ServerController::class, 'destroy'])->name('servers.destroy');
    Route::get('/servers/{server}/health', [ServerController::class, 'health'])->name('servers.health');
    Route::get('/servers/{server}/system', [ServerController::class, 'system'])->name('servers.system');
    Route::get('/servers/{server}/containers', [ServerController::class, 'containers'])->name('servers.containers');
    Route::get('/servers/{server}/metrics', [ServerController::class, 'metrics'])->name('servers.metrics');

});
