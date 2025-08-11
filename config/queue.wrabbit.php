<?php

// Replace for queue.php
return [
    'default' => env('QUEUE_CONNECTION', 'sync'),
    'connections' => [
        'sync' => ['driver' => 'sync'],
        'database' => ['driver' => 'database','table' => 'jobs','queue' => 'default','retry_after' => 90,'after_commit' => false],
        'redis' => ['driver' => 'redis','connection' => 'default','queue' => env('REDIS_QUEUE', 'default'),'retry_after' => 90,'block_for' => null,'after_commit' => false],
        'sqs' => ['driver' => 'sqs','key' => env('AWS_ACCESS_KEY_ID'),'secret' => env('AWS_SECRET_ACCESS_KEY'),'prefix' => env('SQS_PREFIX'),'queue' => env('SQS_QUEUE', 'default'),'suffix' => env('SQS_SUFFIX'),'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),'after_commit' => false],
        'null' => ['driver' => 'null'],
        'rabbitmq' => [
            'driver' => 'rabbitmq',
            'queue'  => env('RABBITMQ_QUEUE', 'orders'),
            'hosts'  => [[
                'host'     => env('RABBITMQ_HOST', '127.0.0.1'),
                'port'     => env('RABBITMQ_PORT', 5672),
                'user'     => env('RABBITMQ_USER', 'guest'),
                'password' => env('RABBITMQ_PASSWORD', 'guest'),
                'vhost'    => env('RABBITMQ_VHOST', '/'),
            ]],
            'options' => ['queue' => ['queue_max_priority' => 10, 'prioritize_delayed' => false]],
            'after_commit' => true,
        ],
    ],
    'batching' => ['database' => env('DB_CONNECTION', 'mysql'),'table' => 'job_batches','retry_after' => 90,'prune_batched_jobs' => true],
    'failed' => ['driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),'database' => env('DB_CONNECTION', 'mysql'),'table' => 'failed_jobs'],
];
