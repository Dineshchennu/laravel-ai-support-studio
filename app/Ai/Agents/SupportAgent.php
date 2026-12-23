<?php

namespace App\Ai\Agents;

use App\Ai\Tools\LookupOrder;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('gemini')]
#[Model('gemini-3.5-flash-lite')]
class SupportAgent implements Agent, HasTools
{
    use Promptable;

    public function instructions(): Stringable|string
    {
        return 'You are a helpful e-commerce support assistant. When a customer asks about an order, always use the LookupOrder tool to fetch real database details before replying. Never guess order statuses.';
    }

    public function tools(): iterable
    {
        return [
            new LookupOrder,
        ];
    }
}
