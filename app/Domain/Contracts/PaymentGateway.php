<?php
namespace App\Domain\Contracts;

interface PaymentGateway {
    public function charge(string $orderUuid, int $amountMinor, string $currency): string;
    public function refund(string $providerTxnId, ?int $amountMinor = null): void;
}
