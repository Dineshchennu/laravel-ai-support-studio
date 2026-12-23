<?php

namespace App\Ai\Tools;

use App\Models\PolicyDocument;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Embeddings;
use Laravel\Ai\Enums\Lab;
use Laravel\Ai\Tools\Request;
use Stringable;

class SearchPolicies implements Tool
{
    public function description(): Stringable|string
    {
        return 'Search store policies for rules on returns, refunds, shipping, delivery times, damaged items, and warranty.';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'query' => $schema->string()
                ->description('The customer question or policy topic to search for')
                ->required(),
        ];
    }

    public function handle(Request $request): Stringable|string
    {
        $matches = PolicyDocument::query()
            ->whereVectorSimilarTo('embedding', $request['query'], minSimilarity: 0.45)
            ->limit(2)
            ->get();

        if ($matches->isEmpty()) {
            return 'No relevant store policy found for this question.';
        }

        return $matches->map(fn (PolicyDocument $doc) => "## {$doc->title}\n{$doc->content}")->implode("\n\n");
    }
}
