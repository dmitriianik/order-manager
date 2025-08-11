<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Domain\Contracts\{InventoryWriteRepository, ReservationsRepository, PaymentGateway};
use App\Infrastructure\Inventory\{MySqlInventoryWriteRepository, MySqlReservationsRepository};
use App\Infrastructure\Payments\FakeGateway;

class DomainServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->bind(InventoryWriteRepository::class, MySqlInventoryWriteRepository::class);
        $this->app->bind(ReservationsRepository::class,   MySqlReservationsRepository::class);
        $this->app->bind(PaymentGateway::class,           FakeGateway::class);
    }
}
