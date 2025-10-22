<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\TransactionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{id}', [GenreController::class, 'show']);


Route::get('/authors', [AuthorController::class, 'index']);
Route::get('/authors/{id}', [AuthorController::class, 'show']);

Route::post('/register', [AuthorController::class, 'register']);
Route::post('/login', [AuthorController::class, 'login']);

Route::get('/books', [BookController::class, 'index']);


// Customer routes (harus login)
Route::middleware(['auth:sanctum', 'role:customer'])->group(function () {
    Route::post('/transactions', [TransactionController::class, 'store']);   // Create
    Route::get('/transactions/{id}', [TransactionController::class, 'show']); // Show detail
    Route::put('/transactions/{id}', [TransactionController::class, 'update']); // Update
});

// ✅ Admin routes
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::get('/transactions', [TransactionController::class, 'index']); // Read all
    Route::delete('/transactions/{id}', [TransactionController::class, 'destroy']); // Delete
});


Route::middleware(['admin'])->group(function () {
    // Genre CRUD khusus admin
    Route::post('/genres', [GenreController::class, 'store']);
    Route::put('/genres/{id}', [GenreController::class, 'update']);
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']);

    // Author CRUD khusus admin
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::put('/authors/{id}', [AuthorController::class, 'update']);
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);
});


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
