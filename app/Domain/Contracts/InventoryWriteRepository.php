<?php
namespace App\Domain\Contracts;

interface InventoryWriteRepository {
    public function conditionalDecrement(int $skuId, int $qty): bool;
    public function finalizeFromReserved(int $skuId, int $qty): void;
    public function releaseToAvailable(int $skuId, int $qty): void;
}
