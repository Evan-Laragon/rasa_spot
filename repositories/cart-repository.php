<?php

require_once __DIR__ . '/menu-repository.php';

function getCartItems(): array
{
    sessionStart();
    $cart = $_SESSION['cart'] ?? [];

    if (!is_array($cart)) {
        return [];
    }

    $items = [];
    foreach ($cart as $productId => $quantity) {
        if (!is_string($productId) || !is_numeric($quantity)) {
            continue;
        }

        $menu = findMenuById($productId);
        $quantity = (int) $quantity;
        if ($menu === null || $quantity < 1 || $quantity > 99) {
            continue;
        }

        $menu['quantity'] = $quantity;
        $menu['line_total'] = $menu['price_amount'] * $quantity;
        $items[] = $menu;
    }

    return $items;
}

function getCartTotal(array $items): int
{
    return array_sum(array_column($items, 'line_total'));
}
