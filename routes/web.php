<?php

use App\Http\Controllers\AppNgoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DonateController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── Public site (navbar + footer) ───────────────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/campanhas', [SiteController::class, 'campaigns'])->name('campaigns');
Route::get('/campanhas/{slug}', [SiteController::class, 'campaign'])->name('campaign');
Route::get('/doar', [DonateController::class, 'show'])->name('donate');
Route::get('/transparencia', [SiteController::class, 'transparency'])->name('transparency');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');
Route::get('/contato', [SiteController::class, 'contact'])->name('contact');

// ─── Auth (guest only) ───────────────────────────────────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── App (auth-gated, mock) ──────────────────────────────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppNgoController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/campanhas', [AppNgoController::class, 'campaigns'])->name('app.campaigns');
    Route::get('/app/doacoes', [AppNgoController::class, 'donations'])->name('app.donations');
    Route::get('/app/doadores', [AppNgoController::class, 'donors'])->name('app.donors');
    Route::get('/app/projetos', [AppNgoController::class, 'projects'])->name('app.projects');
    Route::get('/app/configuracoes', [AppNgoController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
