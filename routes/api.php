<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\IssueController;
use App\Http\Controllers\Api\LabelController;
use App\Http\Controllers\Api\CommentController;



Route::apiResource('projects', ProjectController::class);
Route::apiResource('issues', IssueController::class);
Route::get('projects/{projectId}/issues/open-urgent', [IssueController::class, 'openUrgentByProject']);
Route::apiResource('labels', LabelController::class);
Route::apiResource('comment', LabelController::class);

/*
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');*/
