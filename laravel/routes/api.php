<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::controller(CategoryController::class)
    ->prefix('categories')
    ->group(function () {

        Route::get('/', 'getCategories');              // GET /api/categories
        Route::post('/', 'createCategory');            // POST /api/categories
        Route::get('/{categoryId}', 'getCategory');    // GET /api/categories/{id}
        Route::patch('/{categoryId}', 'updateCategory'); // PATCH
        Route::delete('/{categoryId}', 'deleteCategory'); // DELETE
    });
