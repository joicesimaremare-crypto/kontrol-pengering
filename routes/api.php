<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DehydratorController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/sensor', [DehydratorController::class, 'sensor']);
Route::get('/latest', [DehydratorController::class, 'latest']);