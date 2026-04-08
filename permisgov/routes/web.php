<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\{LoginController, RegisterController};
use App\Http\Controllers\Admin;
use App\Http\Controllers\Agent;
use App\Http\Controllers\Demandeur;

// ── AUTH ──────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/',        [LoginController::class, 'showLogin'])->name('login');
    Route::get('/login',   [LoginController::class, 'showLogin']);
    Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
    Route::get('/register',[RegisterController::class, 'showRegister'])->name('register');
    Route::post('/register',[RegisterController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});

// ── ADMIN ─────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');

    // Demandes
    Route::get('/demandes',                   [Admin\DemandeController::class, 'index'])->name('demandes.index');
    Route::get('/demandes/{demande}',         [Admin\DemandeController::class, 'show'])->name('demandes.show');
    Route::post('/demandes/{demande}/approuver', [Admin\DemandeController::class, 'approuver'])->name('demandes.approuver');
    Route::post('/demandes/{demande}/rejeter',   [Admin\DemandeController::class, 'rejeter'])->name('demandes.rejeter');

    // Agents
    Route::get('/agents',              [Admin\AgentController::class, 'index'])->name('agents.index');
    Route::get('/agents/create',       [Admin\AgentController::class, 'create'])->name('agents.create');
    Route::post('/agents',             [Admin\AgentController::class, 'store'])->name('agents.store');
    Route::get('/agents/{agent}/edit', [Admin\AgentController::class, 'edit'])->name('agents.edit');
    Route::put('/agents/{agent}',      [Admin\AgentController::class, 'update'])->name('agents.update');
    Route::post('/agents/{agent}/toggle', [Admin\AgentController::class, 'toggleActif'])->name('agents.toggle');

    // Sanctions / Infractions
    Route::get('/sanctions',            [Admin\InfractionController::class, 'index'])->name('sanctions.index');
    Route::get('/sanctions/{infraction}',[Admin\InfractionController::class, 'show'])->name('sanctions.show');
    Route::post('/sanctions/{infraction}/traiter', [Admin\InfractionController::class, 'traiter'])->name('sanctions.traiter');
});

// ── AGENT (policier | urbanisme | commerce) ───────────────────────────────────
Route::middleware(['auth', 'role:policier,urbanisme,commerce'])->prefix('agent')->name('agent.')->group(function () {
    Route::get('/dashboard', [Agent\DashboardController::class, 'index'])->name('dashboard');

    // Permis filtrés par type accessible
    Route::get('/permis',          [Agent\PermisController::class, 'index'])->name('permis.index');
    Route::get('/permis/{permis}', [Agent\PermisController::class, 'show'])->name('permis.show');

    // Infractions
    Route::get('/sanctions',              [Agent\InfractionController::class, 'index'])->name('sanctions.index');
    Route::get('/sanctions/create',       [Agent\InfractionController::class, 'create'])->name('sanctions.create');
    Route::post('/sanctions',             [Agent\InfractionController::class, 'store'])->name('sanctions.store');
    Route::get('/sanctions/{infraction}', [Agent\InfractionController::class, 'show'])->name('sanctions.show');
});

// ── DEMANDEUR ────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:demandeur'])->prefix('espace')->name('demandeur.')->group(function () {
    Route::get('/dashboard', [Demandeur\DashboardController::class, 'index'])->name('dashboard');

    // Demandes
    Route::get('/demandes',            [Demandeur\DemandeController::class, 'index'])->name('demandes.index');
    Route::get('/demandes/create',     [Demandeur\DemandeController::class, 'create'])->name('demandes.create');
    Route::post('/demandes',           [Demandeur\DemandeController::class, 'store'])->name('demandes.store');
    Route::get('/demandes/{demande}',  [Demandeur\DemandeController::class, 'show'])->name('demandes.show');

    // Permis
    Route::get('/permis',          [Demandeur\PermisController::class, 'index'])->name('permis.index');
    Route::get('/permis/{permis}', [Demandeur\PermisController::class, 'show'])->name('permis.show');
});
