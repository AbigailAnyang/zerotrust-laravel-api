<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/test', function () {
    return "API is working";
});

Route::middleware(['auth:sanctum', 'zerotrust'])->get('/dashboard', function (Request $request) {
    return response()->json([
        'message' => 'Welcome to secure dashboard',
        'user' => $request->user()
    ]);
});

Route::middleware('auth:sanctum')->post('/update-profile', function (Request $request) {

    $request->validate([
        'name' => 'required|string|max:255'
    ]);

    return response()->json([
        'message' => 'Profile updated successfully'
    ]);
});