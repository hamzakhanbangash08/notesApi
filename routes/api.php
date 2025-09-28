<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\NoteController;
use App\Http\Controllers\Api\TagController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
  return $request->user();
})->middleware('auth:sanctum');



Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
  //notes route
  Route::apiResource('notes', NoteController::class);

  // restore  and force delete
  // url: /notes/{id}/restore
  Route::post('/notes/{id}/restore', [NoteController::class, 'restore']); // restore

  // url: /notes/{id}/force
  Route::delete('/notes/{id}/force', [NoteController::class, 'forceDelete']); // force delete

  // tags
  Route::apiResource('tags', TagController::class);
  Route::post('/logout', [AuthController::class, 'logout']);
});
