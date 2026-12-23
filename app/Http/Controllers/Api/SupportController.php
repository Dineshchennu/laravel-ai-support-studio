<?php

namespace App\Http\Controllers\Api;

use App\Ai\Agents\SupportAgent;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function ask(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question'        => ['required', 'string', 'max:1000'],
            'conversation_id' => ['nullable', 'string'],
        ]);

        // In production, use $request->user() via Sanctum auth
        $user = User::firstOrFail();

        $agent = SupportAgent::make();

        $response = ! empty($validated['conversation_id'])
            ? $agent->continue($validated['conversation_id'], as: $user)->prompt($validated['question'])
            : $agent->forUser($user)->prompt($validated['question']);

        return response()->json([
            'conversation_id' => $response->conversationId,
            'reply'           => (string) $response,
        ]);
    }
}
