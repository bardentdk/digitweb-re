<?php

use App\Http\Controllers\SimulatorController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ClientAreaController;
use App\Http\Controllers\Admin\AdminTicketController;
use App\Http\Controllers\BlogController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use Inertia\Inertia;

// Page d'accueil (Layout principal)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::inertia('/services', 'Guest/Services')->name('services');
Route::inertia('/portfolio', 'Guest/Portfolio')->name('portfolio');
Route::inertia('/contact', 'Guest/Contact')->name('contact');

// Routes pour la signature client
Route::get('/quotes/{quote}/sign', [App\Http\Controllers\QuoteSignatureController::class, 'show'])->name('quote.sign.show');
Route::post('/quotes/{quote}/sign', [App\Http\Controllers\QuoteSignatureController::class, 'store'])->name('quote.sign.store');
Route::get('/quote/success', function () {
    return Inertia::render('Quote/Success');
})->name('quote.success');

Route::get('/simulation/sent', function () {
    return Inertia::render('Simulator/Success');
})->name('simulator.success');

// Le Simulateur
Route::get('/simulator', [SimulatorController::class, 'show'])->name('simulator.show');
Route::post('/api/simulator/submit', [SimulatorController::class, 'store'])->name('simulator.store');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'create'])->name('login');
    Route::post('login', [LoginController::class, 'store']);
});

Route::post('logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Espace Client Protégé
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [ClientAreaController::class, 'index'])->name('dashboard');
    Route::post('/tickets', [TicketController::class, 'store'])
        ->middleware('auth')
        ->name('tickets.store');
    // Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store'); // Sera fait juste après
});

Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    // Dashboard (Placeholder simple)
    Route::get('/', [AdminController::class, 'index'])->name('admin.dashboard');
    // Routes Profil
    Route::get('/admin/profile', [AdminProfileController::class, 'edit'])->name('admin.profile.edit');
    Route::post('/admin/profile', [AdminProfileController::class, 'update'])->name('admin.profile.update');
    // Tickets
    Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
    Route::put('/tickets/{ticket}', [AdminTicketController::class, 'update'])->name('tickets.update');
});