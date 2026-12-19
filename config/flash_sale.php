<?php

return [
    'reservation_ttl' => (int) env('RESERVATION_TTL', 300),
    'cache_ttl' => (int) env('PRODUCTS_CACHE_TTL', 60),
    'transaction_attempts' => (int) env('TRANSACTION_ATTEMPTS', 3),
];
