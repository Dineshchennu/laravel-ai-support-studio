<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Jobs\TriageTicketJob;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $ticket = Ticket::create([
            'body'   => $validated['message'],
            'status' => 'pending',
        ]);

        TriageTicketJob::dispatch($ticket);

        return response()->json([
            'message' => 'Ticket queued for AI triage.',
            'data'    => $ticket,
        ], 202);
    }

    public function show(Ticket $ticket): JsonResponse
    {
        return response()->json(['data' => $ticket]);
    }

    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Ticket::latest()->take(15)->get(),
        ]);
    }
}
