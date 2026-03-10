<?php
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
// Une seule ligne génère les 5 routes CRUD
Route::apiResource('products', ProductController::class);
// Équivaut à :
// GET /api/products → index() (liste)
// POST /api/products → store() (créer)
// GET /api/products/{id} → show() (détail)
// PUT /api/products/{id} → update() (modifier)
// DELETE /api/products/{id} → destroy() (supprimer)php artisan route:list



use App\Http\Controllers\TodoController;
Route::apiResource('todos', TodoController::class);
Route::patch('/todos/{id}/complete', [TodoController::class, 'complete']);


use App\Http\Controllers\LoanController;
Route::apiResource('loans', LoanController::class);
Route::patch('/loans/{id}/return', [LoanController::class, 'returnLoan']);