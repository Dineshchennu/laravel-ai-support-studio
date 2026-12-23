<?php

namespace App\Ai\Agents;

use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasStructuredOutput;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('gemini')]
#[Model('gemini-3.5-flash-lite')]
class TicketClassifier implements Agent, HasStructuredOutput
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return 'You are a customer support triage assistant. Analyze the incoming message and classify its category, priority, sentiment, and a short summary.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'category'  => $schema->string()->enum(['billing', 'bug', 'account', 'general'])->required(),
            'priority'  => $schema->string()->enum(['low', 'medium', 'high'])->required(),
            'sentiment' => $schema->string()->enum(['positive', 'neutral', 'angry'])->required(),
            'summary'   => $schema->string()->required(),
        ];
    }
}
