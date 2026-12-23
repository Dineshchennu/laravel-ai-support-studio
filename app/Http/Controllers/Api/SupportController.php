<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\SupportAgent;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:1000'],
        ]);

        $response = SupportAgent::make()->prompt($validated['question']);

        return response()->json([
            'reply' => (string) $response,
        ]);
    }
}
