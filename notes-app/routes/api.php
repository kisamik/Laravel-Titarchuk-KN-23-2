<?php

use App\Http\Controllers\Api\NoteController;
use Illuminate\Support\Facades\Route;

/*
 * JSON API для нотаток (лекція 2*).
 * Автентифікація - HTTP Basic: curl -u email:пароль http://127.0.0.1:8000/api/notes
 */
Route::middleware('auth.basic')->name('api.')->group(function () {
    Route::apiResource('notes', NoteController::class);
});
