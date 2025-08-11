<?php
namespace App\Services;

use App\Domain\Contracts\{InventoryWriteRepository, ReservationsRepository};
use App\Domain\Exceptions\OutOfStockException;
use Illuminate\Support\Facades\DB;

class InventoryService
{
    public function __construct(
        private InventoryWriteRepository $inv,
        private ReservationsRepository   $res,
    ) {}

    public function reserve(string $orderUuid, array $items, int $ttlMinutes = 10): void
    {
        $items = $this->aggregateAndSort($items);
        $expiresAt = now()->addMinutes($ttlMinutes);

        DB::transaction(function () use ($orderUuid, $items, $expiresAt) {
            $failed = [];
            $created = [];

            foreach ($items as $it) {
                if (!$this->inv->conditionalDecrement($it['sku_id'], $it['qty'])) {
                    $failed[] = (int)$it['sku_id'];
                }
            }

            if (!empty($failed)) {
                throw new OutOfStockException($failed);
            }

            foreach ($items as $it) {
                $rid = $this->res->createPending($orderUuid, $it['sku_id'], $it['qty'], $expiresAt);
                $created[] = ['reservation_id' => $rid, 'sku_id' => $it['sku_id'], 'qty' => $it['qty']];
            }

            // Confirmation for gifts
            $skuIds = array_map(fn($r) => (int)$r['sku_id'], $created);
            if (!empty($skuIds)) {
                $rows = DB::table('inventory')->select(['sku_id','price_minor'])->whereIn('sku_id', $skuIds)->get();
                $allZero = true;
                foreach ($rows as $r) {
                    if ((int)$r->price_minor > 0) {
                        $allZero = false;
                        break;
                    }
                }

                // Confirm the entire order for gifts: move all to sold
                if ($allZero) {
                    foreach ($created as $row) {
                        $this->inv->finalizeFromReserved((int)$row['sku_id'], (int)$row['qty']);
                        $this->res->markConfirmed($row['reservation_id']);
                    }
                }
                // else: leave all as PENDING until webhook arrive
            }
        });
    }

    public function confirm(array $rows): void
    {
        DB::transaction(function () use ($rows) {
            foreach ($rows as $r) {
                $this->inv->finalizeFromReserved((int)$r['sku_id'], (int)$r['qty']);
                $this->res->markConfirmed($r['reservation_id']);
            }
        });
    }

    public function expireBatch(int $limit = 500): int
    {
        return DB::transaction(function () use ($limit) {
            $rows = $this->res->pickExpired($limit);
            foreach ($rows as $r) {
                $this->inv->releaseToAvailable((int)$r['sku_id'], (int)$r['qty']);
                $this->res->markExpired($r['reservation_id']);
            }
            return count($rows);
        });
    }

    private function aggregateAndSort(array $items): array
    {
        $acc = [];
        foreach ($items as $it) {
            $sku = (int)($it['sku_id'] ?? 0);
            $qty = (int)($it['qty'] ?? 0);
            if ($sku <= 0 || $qty <= 0) continue;
            $acc[$sku] = ($acc[$sku] ?? 0) + $qty;
        }
        $out = [];
        foreach ($acc as $sku => $qty) { $out[] = ['sku_id' => $sku, 'qty' => $qty]; }
        usort($out, fn($a,$b) => $a['sku_id'] <=> $b['sku_id']);
        return $out;
    }
}
