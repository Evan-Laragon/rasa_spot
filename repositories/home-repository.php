<?php

function getRestaurants(): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->query(
        'SELECT name, image_path AS image, rating, review_count AS reviews '
        . 'FROM restaurants WHERE is_active = 1 ORDER BY id ASC'
    );

    return $statement->fetchAll();
}

function getPaymentMethods(): array
{
    return [
        'payments/Visa.png',
        'payments/master.png',
        'payments/bca.png',
        'payments/qris.png',
        'payments/seabank.png',
        'payments/Mandiri.png',
    ];
}
