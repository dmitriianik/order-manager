<?php
$schedule->job(
    new \App\Jobs\SweepExpiredReservationsJob(500),
    env('RABBITMQ_QUEUE', 'orders')
)->everyMinute();

