<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::prefix('/auth')->group(function(){
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    //middleware('auth:sanctum'): check if the user have token and login correctly that can logout 
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('is_login');
});



Route::middleware(['is_login','is_admin'])->group(function(){
    Route::get('/user', [UserController::class, 'index']);
    Route::post('/roles', [RoleController::class, 'store']);
    Route::get('/roles', [RoleController::class, 'index']);
    Route::put('/roles/{id}', [RoleController::class, 'update']);
    Route::delete('/roles/{id}', [RoleController::class, 'destroy']);
});


