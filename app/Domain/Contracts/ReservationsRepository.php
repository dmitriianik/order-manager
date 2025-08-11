<?php
namespace App\Domain\Contracts;

interface ReservationsRepository {
    public function createPending(string $orderUuid, int $skuId, int $qty, \DateTimeInterface $expiresAt): string;
    public function pendingByOrder(string $orderUuid): array;
    public function pickExpired(int $limit = 600): array;
    public function markConfirmed(string $reservationId): void;
    public function markExpired(string $reservationId): void;
}
