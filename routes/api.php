<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CowController;
use App\Http\Controllers\Api\CowFeedController;
// // Example: get the authenticated user (requires Sanctum & auth:sanctum)
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

// Route::get('/ping', function () {
//     return response()->json(['message' => 'pong']);
// });

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::any('/debug-api-register', function () {
    return response()->json([
        'source' => 'api.php',
        'route'  => '/api/debug-api-register',
    ]);
});
  Route::get('/cows', [CowController::class, 'index']);
    Route::post('/cows', [CowController::class, 'store']);
    Route::get('/cows/{cow}', [CowController::class, 'show']);
    Route::put('/cows/{cow}', [CowController::class, 'update']);
    Route::delete('/cows/{cow}', [CowController::class, 'destroy']);
    Route::post('/cows/identify', [CowController::class, 'identify']);
    Route::get('/cows/public', [CowController::class, 'indexWithoutEmbedding']);
    // Cow feed routes
Route::get('/cows/{cow}/feed', [CowFeedController::class, 'index']);
Route::post('/cows/{cow}/feed', [CowFeedController::class, 'store']);
// Cow feed from image (YOLO weight)
Route::post('/cows/{cow}/feed-from-image', [CowFeedController::class, 'storeFromImage']);
// Protected routes (require token)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', function (Request $request) {
        return $request->user();
    });
});
// Put your API routes below here
// Route::get('/farms', [\App\Http\Controllers\Api\FarmController::class, 'index']);