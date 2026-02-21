<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\AccountController;

// Route d'accueil - affiche la page d'accueil
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes pour les factures
Route::get('/invoices', [InvoiceController::class, 'index'])->name('invoices.index');
Route::get('/invoices/create', [InvoiceController::class, 'create'])->name('invoices.create');
Route::post('/invoices', [InvoiceController::class, 'store'])->name('invoices.store');
Route::get('/invoices/{invoice}', [InvoiceController::class, 'show'])->name('invoices.show');
Route::get('/invoices/{invoice}/edit', [InvoiceController::class, 'edit'])->name('invoices.edit');
Route::put('/invoices/{invoice}', [InvoiceController::class, 'update'])->name('invoices.update');
Route::delete('/invoices/{invoice}', [InvoiceController::class, 'destroy'])->name('invoices.destroy');
Route::patch('/invoices/{invoice}/status', [InvoiceController::class, 'updateStatus'])->name('invoices.updateStatus');

// Routes pour les clients
Route::get('/clients', [InvoiceController::class, 'clientsIndex'])->name('invoices.clients');
Route::post('/clients', [InvoiceController::class, 'clientsStore'])->name('invoices.clients.store');
Route::delete('/clients/{client}', [InvoiceController::class, 'clientsDestroy'])->name('invoices.clients.destroy');

// Routes pour le compte utilisateur
Route::get('/account', [AccountController::class, 'profile'])->name('account.profile');
Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile.update');
Route::put('/account/company', [AccountController::class, 'updateCompany'])->name('account.company.update');
