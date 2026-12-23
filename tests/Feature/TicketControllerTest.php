<?php

namespace Tests\Feature;

use App\Jobs\TriageTicketJob;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TicketControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_posting_a_valid_ticket_creates_it_and_queues_triage(): void
    {
        Queue::fake([TriageTicketJob::class]);

        $response = $this->postJson('/api/tickets', [
            'message' => 'I need help with my order.',
        ]);

        $response->assertAccepted()
            ->assertJsonPath('data.body', 'I need help with my order.')
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseHas('tickets', [
            'body' => 'I need help with my order.',
            'status' => 'pending',
        ]);

        Queue::assertPushed(TriageTicketJob::class);
    }

    public function test_posting_a_ticket_without_a_message_returns_validation_error_422(): void
    {
        Queue::fake([TriageTicketJob::class]);

        $response = $this->postJson('/api/tickets', [
            'body' => 'I need help with my order.',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['message'])
            ->assertJsonPath('errors.message.0', 'The message field is required.');

        $this->assertDatabaseCount('tickets', 0);

        Queue::assertNothingPushed();
    }

    public function test_ticket_index_returns_tickets_under_the_data_key(): void
    {
        Ticket::create([
            'body' => 'I need help with my order.',
            'status' => 'pending',
        ]);

        $response = $this->getJson('/api/tickets');

        $response->assertOk()
            ->assertJsonPath('data.0.body', 'I need help with my order.');
    }
}
