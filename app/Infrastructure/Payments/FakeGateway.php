<?php
namespace App\Infrastructure\Payments;

use App\Domain\Contracts\PaymentGateway;

class FakeGateway implements PaymentGateway
{
    public function charge(string $orderUuid, int $amountMinor, string $currency): string
    {
        return $orderUuid;
    }
    public function capture(string $providerTxnId): void {}
    public function refund(string $providerTxnId, ?int $amountMinor = null): void {}
}
