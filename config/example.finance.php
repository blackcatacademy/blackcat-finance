<?php

declare(strict_types=1);

return [
    'storage_path' => __DIR__ . '/../var',
    'ledgers' => [
        [
            'id' => 'general',
            'currency' => 'USD',
            'accounts' => ['cash', 'revenue', 'expenses'],
        ],
        [
            'id' => 'eu',
            'currency' => 'EUR',
            'accounts' => ['cash', 'deferred_revenue'],
        ],
    ],
    'invoice_templates' => [
        [
            'id' => 'standard',
            'description' => 'Standard subscription invoice',
            'currency' => 'USD',
            'line_items' => [
                ['description' => 'Subscription', 'unit_price' => 99, 'quantity' => 1],
            ],
        ],
    ],
];
