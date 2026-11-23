<?php

function getRestaurants(): array
{
    return [
        [
            'name' => 'CW Coffee Gajah Mada',
            'image' => 'home/cw-coffee.png',
            'rating' => '4.7',
            'reviews' => '980',
        ],
        [
            'name' => 'Mie Gacoan Karya Baru',
            'image' => 'home/mie-gacoan.png',
            'rating' => '4.7',
            'reviews' => '980',
        ],
        [
            'name' => 'KFC Karya Baru',
            'image' => 'home/KFC.png',
            'rating' => '4.7',
            'reviews' => '980',
        ],
    ];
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
