<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Jobs\ConfirmOrderJob;

class PaymentWebhookController extends Controller
{
    /**
     * Payment webhook provider.
     * Expected JSON: { "event": "payment_succeeded", "order_uuid": "" }
     */
    public function handle(Request $request): JsonResponse
    {
        $data = $request->json()->all();

        if (($data['event'] ?? null) === 'payment_succeeded' && !empty($data['order_uuid'])) {
            dispatch(new ConfirmOrderJob($data['order_uuid']))->onQueue(env('RABBITMQ_QUEUE','orders'));
            return response()->json(['ok' => true]);
        }

        return response()->json(['ok' => false, 'error' => 'Unsupported payload'], 400);
    }
}
