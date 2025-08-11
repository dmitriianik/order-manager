<?php
namespace App\Infrastructure\Inventory;

use App\Domain\Contracts\ReservationsRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MySqlReservationsRepository implements ReservationsRepository
{
    public function createPending(string $orderUuid, int $skuId, int $qty, \DateTimeInterface $expiresAt): string
    {
        $rid = (string) Str::uuid(); // portable UUID
        DB::insert(
            'INSERT INTO inventory_reservations (reservation_id, order_id, sku_id, qty, status, expires_at)
             VALUES (?, ?, ?, ?, ?, ?)',
            [$rid, $orderUuid, $skuId, $qty, 'PENDING', $expiresAt->format('Y-m-d H:i:s')]
        );
        return $rid;
    }

    public function pendingByOrder(string $orderUuid): array
    {
        return array_map(fn($r) => (array)$r, DB::select(
            'SELECT reservation_id, sku_id, qty
               FROM inventory_reservations
              WHERE order_id = ? AND status = ?',
            [$orderUuid, 'PENDING']
        ));
    }

    public function pickExpired(int $limit = 500): array
    {
        return array_map(fn($r) => (array)$r, DB::select(
            'SELECT reservation_id, sku_id, qty
               FROM inventory_reservations
              WHERE status = ? AND expires_at < NOW()
              FOR UPDATE SKIP LOCKED
              LIMIT ' . (int)$limit,
            ['PENDING']
        ));
    }

    public function markConfirmed(string $reservationId): void
    {
        DB::update('UPDATE inventory_reservations SET status = ? WHERE reservation_id = ? AND status = ?', ['CONFIRMED', $reservationId, 'PENDING']);
    }

    public function markExpired(string $reservationId): void
    {
        DB::update('UPDATE inventory_reservations SET status = ? WHERE reservation_id = ? AND status = ?', ['EXPIRED', $reservationId, 'PENDING']);
    }
}
