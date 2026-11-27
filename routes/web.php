<?php

use App\Http\Controllers\AppCatalogController;
use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WatchController;
use Illuminate\Support\Facades\Route;

// ─── Consumer site (translucent navbar over hero + footer) ───
Route::get('/', [WatchController::class, 'home'])->name('home');
Route::get('/browse', [WatchController::class, 'browse'])->name('browse');
Route::get('/titulo/{slug}', [WatchController::class, 'title'])->name('title');
Route::get('/assistir/{slug}', [WatchController::class, 'watch'])->name('watch');
Route::get('/minha-lista', [WatchController::class, 'myList'])->name('my-list');
Route::get('/planos', [WatchController::class, 'plans'])->name('plans');

// ─── Auth (guest only, blank layout) ─────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Management app (auth-gated, sidebar + topbar) ───────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/conteudo', [AppCatalogController::class, 'content'])->name('app.content');
    Route::get('/app/assinantes', [AppCatalogController::class, 'subscribers'])->name('app.subscribers');
    Route::get('/app/audiencia', [AppController::class, 'audience'])->name('app.audience');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
