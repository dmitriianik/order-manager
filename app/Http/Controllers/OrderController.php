<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Jobs\PlaceOrderJob;

class OrderController extends Controller
{
    /** Create order and enqueue reservation job */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.sku_id' => 'required|integer|min:1',
            'items.*.qty'    => 'required|integer|min:1',
        ]);

        // HTTP idempotency via Idempotency-Key
        $idempKey = $request->header('Idempotency-Key');
        if (!$idempKey) {
            return response()->json(['error' => 'Idempotency-Key header required'], 422);
        }

        $normalize = function(array $items) {
            $acc = [];
            foreach ($items as $it) {
                $sku = (int)($it['sku_id'] ?? 0);
                $qty = (int)($it['qty'] ?? 0);
                if ($sku <= 0 || $qty <= 0) continue;
                $acc[$sku] = ($acc[$sku] ?? 0) + $qty;
            }
            ksort($acc);
            return $acc;
        };

        // Check Idempotency
        if ($existing = Order::query()->where('idempotency_key', $idempKey)->first()) {
            if ($normalize($existing->items) !== $normalize($data['items'])) {
                return response()->json([
                    'error' => 'Idempotency-Key already used with a different payload',
                    'order_id' => $existing->uuid,
                    'status' => $existing->status,
                ], 409);
            }
            return response()->json([
                'order_id' => $existing->uuid,
                'status'   => $existing->status,
                'rejection'=> $existing->rejection,
            ], $existing->status === 'PENDING' ? 202 : 200);
        }

        $order = Order::create([
            'uuid'             => (string) Str::uuid(),
            'status'           => 'PENDING',
            'items'            => $data['items'],
            'rejection'        => null,
            'idempotency_key'  => $idempKey,
        ]);

        dispatch(new PlaceOrderJob($order->uuid))->onQueue(env('RABBITMQ_QUEUE', 'orders'));

        return response()->json(['order_id' => $order->uuid, 'status' => 'PENDING'], 202);
    }

    /** Return current order state */
    public function show(Order $order): JsonResponse
    {
        return response()->json([
            'order_id'  => $order->uuid,
            'status'    => $order->status,
            'rejection' => $order->rejection,
        ]);
    }
}
