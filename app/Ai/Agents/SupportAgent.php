<?php

namespace App\Ai\Agents;

use App\Ai\Tools\LookupOrder;
use App\Ai\Tools\SearchPolicies;
use Laravel\Ai\Attributes\Model;
use Laravel\Ai\Attributes\Provider;
use Laravel\Ai\Concerns\RemembersConversations;
use Laravel\Ai\Contracts\Agent;
use Laravel\Ai\Contracts\Conversational;
use Laravel\Ai\Contracts\HasTools;
use Laravel\Ai\Promptable;
use Stringable;

#[Provider('gemini')]
#[Model('gemini-3.5-flash-lite')]
class SupportAgent implements Agent, Conversational, HasTools
{
    use Promptable, RemembersConversations;

    public function instructions(): Stringable|string
    {
        return 'You are a helpful e-commerce support assistant. Use LookupOrder for customer order details and SearchPolicies for return, refund, shipping, or warranty rules. Base answers strictly on tool results and never guess policies or order statuses.';
    }

    public function tools(): iterable
    {
        return [
            new LookupOrder,
            new SearchPolicies,
        ];
    }
}
