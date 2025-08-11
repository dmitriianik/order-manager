<?php
namespace App\Infrastructure\Inventory;

use App\Domain\Contracts\InventoryWriteRepository;
use Illuminate\Support\Facades\DB;

class MySqlInventoryWriteRepository implements InventoryWriteRepository
{
    public function conditionalDecrement(int $skuId, int $qty): bool
    {
        $affected = DB::update(
            'UPDATE inventory
               SET available = available - ?, reserved = reserved + ?, version = version + 1
             WHERE sku_id = ? AND available >= ?',
            [$qty, $qty, $skuId, $qty]
        );
        return $affected === 1;
    }

    public function finalizeFromReserved(int $skuId, int $qty): void
    {
        DB::update('UPDATE inventory SET reserved = reserved - ?, version = version + 1 WHERE sku_id = ?', [$qty, $skuId]);
    }

    public function releaseToAvailable(int $skuId, int $qty): void
    {
        DB::update('UPDATE inventory SET available = available + ?, reserved = reserved - ?, version = version + 1 WHERE sku_id = ?', [$qty, $skuId]);
    }
}
