<?php

use App\Http\Controllers\Api\StudentController;
use Illuminate\Support\Facades\Route;

Route::patch('students/{id}', [StudentController::class, 'updatePart']);
Route::apiResource('students', StudentController::class);

