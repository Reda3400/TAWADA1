<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AiController;

Route::inertia('/', 'Welcome')->name('home');

Route::withoutMiddleware(\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class)->group(function () {
    Route::post('/api/ai/questions', [AiController::class, 'generateQuestions']);
    Route::post('/api/ai/itinerary', [AiController::class, 'generateItinerary']);
});

Route::middleware(['auth'])->group(function () {
    Route::inertia('onboarding', 'auth/Onboarding')->name('onboarding');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'Dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
