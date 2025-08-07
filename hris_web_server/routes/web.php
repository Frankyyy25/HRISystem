<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContentFilesController;
use App\Http\Controllers\employees\SamplePrintController;

Route::prefix('files')->group(function () {
    Route::post('message_upload', [ContentFilesController::class, 'upload_file']);
});

Route::get('sample_print', SamplePrintController::class);
