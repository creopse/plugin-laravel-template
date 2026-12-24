<?php

namespace VendorName\PluginName\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use VendorName\PluginName\Models\Note;

class NoteController
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => Note::latest('id')->limit(100)->get(['id', 'text'])]);
    }

    public function store(Request $request): JsonResponse
    {
        $values = $request->validate(['text' => ['required', 'string', 'max:255']]);

        return response()->json(['data' => Note::create($values)->only(['id', 'text'])], 201);
    }

    public function destroy(int $note): Response
    {
        Note::findOrFail($note)->delete();

        return response()->noContent();
    }
}
