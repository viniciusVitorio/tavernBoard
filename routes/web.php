<?php

use App\Http\Controllers\TopicController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TopicController::class, 'index']);

Route::post('/topics', [TopicController::class, 'store']);
Route::delete('/topics/{topic}', [TopicController::class, 'destroy']);

Route::post('/comments', [CommentController::class, 'store']);
Route::delete('/comments/{comment}', [CommentController::class, 'destroy']);

Route::put('/topics/{topic}', [TopicController::class, 'update']);
Route::put('/comments/{comment}', [CommentController::class, 'update']);