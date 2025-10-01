<?php
use App\Http\Controllers\Api\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;

Route::apiResource('users', UserController::class);
Route::post('users/login', [UserController::class, 'login']);
Route::get('/test', function () {
    return response()->json(['message' => 'API OK']);
});
Route::post('/test-post', function() {
    return response()->json(['message' => 'POST OK']);
});

Route::get('users/{user}/profile', [ProfileController::class, 'show']);
Route::post('users/{user}/profile', [ProfileController::class, 'store']);
Route::put('users/{user}/profile', [ProfileController::class, 'update']);
Route::delete('users/{user}/profile', [ProfileController::class, 'destroy']);


