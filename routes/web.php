<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('dashboard');
});

Route::get('/hello',function() {
    return 'Hello, World!';
});

// resource routes for jurnal (indonesian)
use App\Http\Controllers\JournalController;
Route::get('/jurnal', [JournalController::class, 'index']);
Route::get('/jurnal/create', [JournalController::class, 'create']);
Route::post('/jurnal', [JournalController::class, 'store']);
Route::get('/jurnal/{id}', [JournalController::class, 'show']);
Route::get('/jurnal/{id}/edit', [JournalController::class, 'edit']);
Route::post('/jurnal/{id}/update', [JournalController::class, 'update']);
Route::post('/jurnal/{id}/delete', [JournalController::class, 'destroy']);