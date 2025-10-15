<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CourseApiController;

Route::middleware(['auth:sanctum', 'LogApiRequests'])
    ->get('/courses', [CourseApiController::class, 'index'])
    ->name('api.courses');

    