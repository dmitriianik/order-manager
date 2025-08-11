<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Models\Order;
use App\Services\InventoryService;
use Illuminate\Support\Facades\DB;
use App\Domain\Exceptions\OutOfStockException;

class PlaceOrderJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $orderUuid) {}

    public function handle(InventoryService $inventory): void
    {
        $order = Order::query()->findOrFail($this->orderUuid);

        try {
            $inventory->reserve($order->uuid, $order->items, 20);
            $pending = DB::table('inventory_reservations')->where('order_id', $order->uuid)->where('status','PENDING')->count();
            $order->update(['status' => $pending > 0 ? 'RESERVED' : 'CONFIRMED', 'rejection' => null]);
        } catch (OutOfStockException $e) {
            $order->update([
                'status'    => 'REJECTED',
                'rejection' => ['type'=>'OUT_OF_STOCK','skus'=>$e->skus,'message'=>'One or more items are out of stock.'],
            ]);
        }
    }

    public function tags(): array { return ['order:' . $this->orderUuid]; }
}
