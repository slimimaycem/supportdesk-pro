<?php

use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\TicketExportController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function (): void {
    Route::get('/connexion', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/connexion', [AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/inscription', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/inscription', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.store');
});

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::post('/deconnexion', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/parametres', SettingsController::class)->name('settings.index');
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/nouveau', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->whereNumber('ticket')->name('tickets.show');
    Route::patch('/tickets/{ticket}', [TicketController::class, 'update'])->whereNumber('ticket')->name('tickets.update');
    Route::post('/tickets/{ticket}/commentaires', [TicketController::class, 'comment'])->whereNumber('ticket')->name('tickets.comments.store');
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->whereNumber('ticket')->name('tickets.destroy');
    Route::get('/faq', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/faq/{article:slug}', [ArticleController::class, 'show'])->name('articles.show');

    Route::middleware('role:admin')->group(function (): void {
        Route::get('/rapports', ReportsController::class)->name('reports.index');
        Route::get('/export/tickets.csv', TicketExportController::class)->name('tickets.export');
        Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
        Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
        Route::patch('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::get('/utilisateurs', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/utilisateurs', [AdminUserController::class, 'store'])->name('users.store');
        Route::patch('/utilisateurs/{user}', [AdminUserController::class, 'update'])->name('users.update');
        Route::delete('/utilisateurs/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
        Route::get('/gestion/faq', [ArticleController::class, 'manage'])->name('articles.manage');
        Route::get('/gestion/faq/nouvel-article', [ArticleController::class, 'create'])->name('articles.create');
        Route::post('/gestion/faq', [ArticleController::class, 'store'])->name('articles.store');
        Route::get('/gestion/faq/{article}/modifier', [ArticleController::class, 'edit'])->name('articles.edit');
        Route::patch('/gestion/faq/{article}', [ArticleController::class, 'update'])->name('articles.update');
        Route::delete('/gestion/faq/{article}', [ArticleController::class, 'destroy'])->name('articles.destroy');
    });
});
