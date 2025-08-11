<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Services\InventoryService;

class ConfirmOrderJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $orderUuid) {}

    public function handle(InventoryService $inventory): void
    {
        $order = Order::query()->findOrFail($this->orderUuid);

        $rows = DB::table('inventory_reservations')
            ->select(['reservation_id','sku_id','qty'])
            ->where('order_id', $order->uuid)
            ->where('status', 'PENDING')
            ->get()
            ->map(fn($r) => (array)$r)
            ->all();

        // Nothing to finalize
        if (empty($rows)) {
            return;
        }

        $inventory->confirm($rows);
        $order->update(['status' => 'CONFIRMED']);
    }

    public function tags(): array { return ['order:' . $this->orderUuid]; }
}
