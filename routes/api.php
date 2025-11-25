<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Routes protégées
Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/quizzes', [QuizController::class, 'index']);
    // tu peux ajouter d’autres routes protégées ici
});

// Route::post('/register', [AuthController::class, 'register']);
// Route::post('/login', [AuthController::class, 'login']);
// Route::post('/logout', [AuthController::class, 'logout']);
// Route::get('/quizzes', [\App\Http\Controllers\QuizController::class, 'index']);

// Route::middleware('auth.api')->group(function () {
//     Route::post('/logout', [AuthController::class, 'logout']);
//     Route::get('/quizzes', [\App\Http\Controllers\QuizController::class, 'index']);
// });

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');


// Route::get('/quizzes', [QuizController::class, 'index']);
// Route::post('/quizzes', [QuizController::class, 'store']);
// Route::get('/quizzes/{id}', [QuizController::class, 'show']);