<?php

use App\Http\Controllers\CarteController;
use App\Http\Controllers\StagiaireController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/stagiaires', [StagiaireController::class, 'index'])->name('stagiaires.index');
Route::get('/stagiaires/create', [StagiaireController::class, 'create'])->name('stagiaires.create');
Route::post('/stagiaires', [StagiaireController::class, 'store'])->name('stagiaires.store');
Route::get('/stagiaires/{id}', [StagiaireController::class, 'show'])->name('stagiaires.show');
Route::get('/stagiaires/{id}/edit', [StagiaireController::class, 'edit'])->name('stagiaires.edit');
Route::put('/stagiaires/{id}', [StagiaireController::class, 'update'])->name('stagiaires.update');
Route::delete('/stagiaires/{id}', [StagiaireController::class, 'destroy'])->name('stagiaires.destroy');

Route::get('/cartes', [CarteController::class, 'index'])->name('cartes.index');
Route::get('/cartes/create', [CarteController::class, 'create'])->name('cartes.create');
Route::post('/cartes', [CarteController::class, 'store'])->name('cartes.store');
Route::get('/cartes/{carte}', [CarteController::class, 'show'])->name('cartes.show');
Route::get('/cartes/{carte}/edit', [CarteController::class, 'edit'])->name('cartes.edit');
Route::put('/cartes/{carte}', [CarteController::class, 'update'])->name('cartes.update');
Route::delete('/cartes/{carte}', [CarteController::class, 'destroy'])->name('cartes.destroy');
