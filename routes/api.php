<?php

use App\Http\Controllers\Api\SubmissionController;
use Illuminate\Support\Facades\Route;

Route::apiResource('submissions', SubmissionController::class)->names('api.submissions');
