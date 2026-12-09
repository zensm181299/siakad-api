<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\Auth\RoleController;
use App\Http\Controllers\API\Auth\MenuController;

Route::prefix('roles')->group(function() {
    Route::get('/',[RoleController::class,'index']);
    Route::post('/',[RoleController::class,'store']);
    Route::get('/{id}',[RoleController::class,'show']);
    Route::put('/{id}',[RoleController::class,'update']);
    Route::delete('/{id}',[RoleController::class,'destroy']);
});

Route::prefix('menus')->group(function() {
    Route::get('/',[MenuController::class,'index']);
    Route::post('/',[MenuController::class,'store']);
    Route::get('/{id}',[MenuController::class,'show']);
    Route::put('/{id}',[MenuController::class,'update']);
    Route::delete('/{id}',[MenuController::class,'destroy']);
});