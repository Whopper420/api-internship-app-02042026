<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;
use App\Http\Controllers\CommentController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/apply', [AppController::class, 'testingappmigrating']);

Route::post('/procedure', function (Request $request) {
    try {
        $result = DB::select('CALL create_application(?, ?, ?, ?, ?)', [
            $request->users_id,
            $request->group_id,
            $request->internships_id,
            $request->motivation_letter,
            null
        ]);

        return response()->json([
            'message' => 'Application created',
            'data' => $result
        ], 201);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage()
        ], 400);
    }
});

// Comments routes
Route::post('/applications/{id}/comments', [CommentController::class, 'storeApplicationComment']);
Route::get('/applications/{id}/comments', [CommentController::class, 'getApplicationComments']);
Route::post('/evaluations/{id}/comments', [CommentController::class, 'storeEvaluationComment']);
Route::get('/evaluations/{id}/comments', [CommentController::class, 'getEvaluationComments']);