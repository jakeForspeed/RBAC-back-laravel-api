<?php

use App\Http\Controllers\api\AuthController;
use App\Http\Controllers\oauth\GoogleAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);




Route::middleware('auth:sanctum')->group(function () {

    Route::get('/me', function (Request $request) {
        return [
            'user' => $request->user(),
            'roles' => $request->user()->getRoleNames(),
            'permissions' => $request->user()->getAllPermissions()->pluck('name'),
        ];
    });

    Route::post('/logout', [AuthController::class, 'logout']);

});
