<?php

function getMenus(string $query = ''): array
{
    $menus = [
        [
            'id' => 'soto-madura',
            'name' => 'Soto Madura',
            'category' => 'Sup',
            'image' => 'search/soto-madura.png',
            'rating' => '4.5',
            'reviews' => '620',
            'price' => 'Rp 25.000',
            'price_amount' => 25000,
        ],
        [
            'id' => 'iga-bakar-jumbo',
            'name' => 'Iga Bakar Jumbo',
            'category' => 'Daging',
            'image' => 'search/iga-bakar-jumbo.png',
            'rating' => '4.9',
            'reviews' => '985',
            'price' => 'Rp 30.000',
            'price_amount' => 30000,
        ],
        [
            'id' => 'nasi-ayam-spesial',
            'name' => 'Nasi Ayam Spesial',
            'category' => 'Ayam',
            'image' => 'search/nasi-ayam-spesial.png',
            'rating' => '4.7',
            'reviews' => '980',
            'price' => 'Rp 28.000',
            'price_amount' => 28000,
        ],
        [
            'id' => 'nasi-padang',
            'name' => 'Nasi Padang',
            'category' => 'Nasi',
            'image' => 'search/nasi-padang.png',
            'rating' => '4.8',
            'reviews' => '432',
            'price' => 'Rp 25.000',
            'price_amount' => 25000,
        ],
        [
            'id' => 'ayam-geprek',
            'name' => 'Ayam Geprek',
            'category' => 'Ayam',
            'image' => 'search/ayam-geprek.png',
            'rating' => '5.0',
            'reviews' => '1200',
            'price' => 'Rp 18.000',
            'price_amount' => 18000,
        ],
        [
            'id' => 'nasi-goreng-gokil',
            'name' => 'Nasi Goreng gokil',
            'category' => 'Nasi',
            'image' => 'search/nasi-goreng-gokil.png',
            'rating' => '5.0',
            'reviews' => '2180',
            'price' => 'Rp 20.000',
            'price_amount' => 20000,
        ],
    ];

    if ($query === '') {
        return $menus;
    }

    return array_values(array_filter(
        $menus,
        static fn (array $menu): bool => stripos($menu['name'], $query) !== false
    ));
}

function findMenuById(string $id): ?array
{
    foreach (getMenus() as $menu) {
        if ($menu['id'] === $id) {
            return $menu;
        }
    }

    return null;
}
