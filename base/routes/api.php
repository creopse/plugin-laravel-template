<?php

use Illuminate\Support\Facades\Route;
use VendorName\PluginName\Http\Controllers\NoteController;

// Under /api. Keep the name of the plugin in front, not to meet the routes of another one.
Route::prefix('vendor-name/plugin-name')
    ->middleware(['auth:sanctum', 'permission:vendor-name-plugin-name.manage'])
    ->group(function () {
        Route::apiResource('notes', NoteController::class)->only(['index', 'store', 'destroy'])->names('vendor-name-plugin-name.notes');
    });
