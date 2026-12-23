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
        $queryVector = Embeddings::for([$request['query']])
            ->generate(Lab::Gemini)
            ->embeddings[0];

        $matches = PolicyDocument::whereNotNull('embedding')
            ->get()
            ->map(function (PolicyDocument $doc) use ($queryVector) {
                $doc->similarity = $this->cosineSimilarity($queryVector, $doc->embedding);

                return $doc;
            })
            ->filter(fn (PolicyDocument $doc) => $doc->similarity >= 0.45)
            ->sortByDesc('similarity')
            ->take(2);

        if ($matches->isEmpty()) {
            return 'No relevant store policy found for this question.';
        }

        return $matches->map(fn (PolicyDocument $doc) => "## {$doc->title}\n{$doc->content}")->implode("\n\n");
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;

        foreach ($a as $i => $val) {
            $bVal = $b[$i] ?? 0.0;
            $dot += $val * $bVal;
            $normA += $val * $val;
            $normB += $bVal * $bVal;
        }

        return ($normA > 0 && $normB > 0) ? $dot / (sqrt($normA) * sqrt($normB)) : 0.0;
    }
}
