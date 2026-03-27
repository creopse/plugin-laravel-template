<?php

use Illuminate\Support\Facades\Route;
use Vendor\PluginName\Http\Controllers\ExampleController;

/*
|--------------------------------------------------------------------------
| Plugin Routes
|--------------------------------------------------------------------------
| All routes are automatically prefixed with /api by the PluginManager.
| Add your own sub-prefix below to namespace your plugin endpoints.
|
| Convention: /api/vendor/plugin-name/...
*/

Route::prefix('vendor/plugin-name')
    ->middleware(['auth:sanctum']) // adjust or remove to match your auth strategy
    ->group(function () {
        Route::get('/',      [ExampleController::class, 'index']);
        Route::post('/',     [ExampleController::class, 'store']);
    });
