<?php
use App\Http\Controllers\AuthController;
// use App\Http\Controllers\AuthorController;
// use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

// Public auth routes
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login',    [AuthController::class, 'login']);
});

Route::middleware('auth:sanctum')->group(function(){
    Route::prefix('auth')->group(function(){
        Route::post('logout',[AuthController::class, 'logout']);
        Route::get('me',[AuthController::class,'me']);
    });

    Route::apiResource('authors',AuthorController::class);
    // Route::get('authors/{author}/books',BookController::class,'byAuthors');
    Route::apiResource('books',BookController::class);
    Route::get('/authors/{author}/books', [BookController::class, 'indexByAuthor']);

});