<?php

namespace App\Ai\Tools;

use App\Models\Order;
use Illuminate\Contracts\JsonSchema\JsonSchema;
use Laravel\Ai\Contracts\Tool;
use Laravel\Ai\Tools\Request;
use Stringable;

class LookupOrder implements Tool
{
    public function description(): Stringable|string
    {
        return 'Look up order status, total amount, and tracking number using an order number (e.g. ORD-1001).';
    }

    public function schema(JsonSchema $schema): array
    {
        return [
            'order_number' => $schema->string()
                ->description('The unique order number, such as ORD-1001')
                ->required(),
        ];
    }

    public function handle(Request $request): Stringable|string
    {
        $order = Order::where('order_number', strtoupper(trim($request['order_number'])))->first();

        if (! $order) {
            return 'No order found with that order number.';
        }

        return json_encode([
            'order_number'    => $order->order_number,
            'status'          => $order->status,
            'total'           => $order->total,
            'tracking_number' => $order->tracking_number ?? 'Not assigned yet',
        ]);
    }
}
