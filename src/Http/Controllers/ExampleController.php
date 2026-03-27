<?php

namespace Vendor\PluginName\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExampleController
{
    public function index(): JsonResponse
    {
        return response()->json([
            'plugin' => 'vendor/plugin-name',
            'data'   => [],
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            // define your rules here
        ]);

        return response()->json(['status' => 'created'], 201);
    }
}
