<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Api\allDetailsController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    abort_unless($request->user()?->tokenCan('user:read'), 403, 'Forbidden.');

    return response()->json([
        'name' => $request->user()->name,
        'email' => $request->user()->email,
    ]);
});

Route::middleware(['throttle:api-register'])->group(function () {
    Route::post('register', [UserController::class, 'register']);
    Route::post('usercreate', [UserController::class, 'register']);
});

Route::middleware(['throttle:api-login'])->post('login', [UserController::class, 'loginUser']);

Route::middleware('auth:sanctum')->get('/all-details', [allDetailsController::class, 'index']);
