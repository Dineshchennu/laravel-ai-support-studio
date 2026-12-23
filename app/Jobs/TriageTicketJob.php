<?php

namespace App\Jobs;

use App\Ai\Agents\TicketClassifier;
use App\Models\Ticket;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Throwable;

class TriageTicketJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $timeout = 120;
    public array $backoff = [10, 30];

    public function __construct(public Ticket $ticket) {}

    public function handle(): void
    {
        $analysis = TicketClassifier::make()->prompt($this->ticket->body);

        $this->ticket->update([
            'status'    => 'completed',
            'category'  => $analysis['category'],
            'priority'  => $analysis['priority'],
            'sentiment' => $analysis['sentiment'],
            'summary'   => $analysis['summary'],
        ]);
    }

    public function failed(?Throwable $exception): void
    {
        $this->ticket->update(['status' => 'failed']);
    }
}
