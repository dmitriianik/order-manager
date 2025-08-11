# Order Manager Module (Laravel + RabbitMQ + MySQL)

## Endpoints
- `POST /api/orders` — create order, enqueue reservation job. Requires `Idempotency-Key` header.
- `GET /api/orders/{uuid}` — pull order status.
- `POST /api/payments/webhook` — payment provider webhook; send `{ "event": "payment_succeeded", "order_uuid": "" }`.

## Quick start
1) Create a new Laravel app:
   composer create-project laravel/laravel shop && cd shop
   composer require vladimir-yuldashev/laravel-queue-rabbitmq
2) Copy the source files to the project root.
3) Rename `config/queue.wrabbit.php` as `config/queue.php`.
4) Add scheduler from `app/Console/Kernel.append.php` to your `Kernel::schedule()`.
5) Put values from `.env.example.append` into `.env`.
6) `php artisan migrate`
7) Run worker: `php artisan rabbitmq:consume --queue=orders --sleep=1 --tries=1`

