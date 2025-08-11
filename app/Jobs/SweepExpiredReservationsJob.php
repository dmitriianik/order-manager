<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use App\Services\InventoryService;

class SweepExpiredReservationsJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public int $limit = 500) {}

    public function handle(InventoryService $svc): void
    {
        $svc->expireBatch($this->limit);
    }

    public function tags(): array { return ['housekeeping']; }
}
