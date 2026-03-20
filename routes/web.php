<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\ClienteController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', function () {
        $user = request()->user();

        return match ($user->role) {
            User::ROLE_ADMINISTRADOR => redirect()->route('admin.dashboard'),
            User::ROLE_VENDEDOR => redirect()->route('vendedor.dashboard'),
            default => redirect()->route('cliente.dashboard'),
        };
    })->name('dashboard');
});

Route::middleware(['auth', 'role:administrador'])->group(function () {
    Route::get('/admin', function () {
        return view('dashboard.administrador');
    })->name('admin.dashboard');

    Route::resource('/admin/clientes', ClienteController::class)
        ->parameters(['clientes' => 'cliente'])
        ->names('admin.clientes');
});

Route::middleware(['auth', 'role:vendedor'])->group(function () {
    Route::get('/vendedor', function () {
        return view('dashboard.vendedor');
    })->name('vendedor.dashboard');
});

Route::middleware(['auth', 'role:cliente'])->group(function () {
    Route::get('/cliente', function () {
        return view('dashboard.cliente');
    })->name('cliente.dashboard');
});
