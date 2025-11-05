<?php

return [
    'large_expense_threshold' => env('LARGE_EXPENSE_THRESHOLD', 1000),
    
    'cache' => [
        'analytics_ttl' => env('ANALYTICS_CACHE_TTL', 3600), // 1 hour
    ],
];
