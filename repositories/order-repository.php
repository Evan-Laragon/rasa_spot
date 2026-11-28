<?php

const ORDER_EXPERIENCE_POINTS = 100;

function createUserOrder(
    int $userId,
    string $recipientName,
    string $recipientPhone,
    string $location,
    string $paymentMethod,
    array $items,
    string $checkoutToken
): array {
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $total = array_sum(array_map(
        static fn (array $item): int => (int) $item['line_total'],
        $items
    ));

    if ($items === [] || $total < 1) {
        throw new RuntimeException('Keranjang kosong atau total pesanan tidak valid.');
    }

    $pdo->beginTransaction();

    try {
        $orderCode = 'RS-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
        $statement = $pdo->prepare(
            'INSERT INTO orders (user_id, order_code, checkout_token, recipient_name, recipient_phone, '
            . 'delivery_location, payment_method, total_amount, experience_points, status) '
            . 'VALUES (:user_id, :order_code, :checkout_token, :recipient_name, :recipient_phone, '
            . ':delivery_location, :payment_method, :total_amount, :experience_points, :status)'
        );
        $statement->execute([
            'user_id' => $userId,
            'order_code' => $orderCode,
            'checkout_token' => $checkoutToken,
            'recipient_name' => $recipientName,
            'recipient_phone' => $recipientPhone,
            'delivery_location' => $location,
            'payment_method' => $paymentMethod,
            'total_amount' => $total,
            'experience_points' => ORDER_EXPERIENCE_POINTS,
            'status' => 'success',
        ]);
        $orderId = (int) $pdo->lastInsertId();

        $itemStatement = $pdo->prepare(
            'INSERT INTO order_items (order_id, product_id, product_name, product_image, unit_price, quantity) '
            . 'VALUES (:order_id, :product_id, :product_name, :product_image, :unit_price, :quantity)'
        );
        foreach ($items as $item) {
            $itemStatement->execute([
                'order_id' => $orderId,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'product_image' => $item['image'],
                'unit_price' => $item['price_amount'],
                'quantity' => $item['quantity'],
            ]);
        }

        $experienceStatement = $pdo->prepare(
            'INSERT INTO user_badge_progress (user_id, experience_points) '
            . 'VALUES (:user_id, :experience_points) '
            . 'ON DUPLICATE KEY UPDATE experience_points = experience_points + VALUES(experience_points)'
        );
        $experienceStatement->execute([
            'user_id' => $userId,
            'experience_points' => ORDER_EXPERIENCE_POINTS,
        ]);

        $pdo->commit();

        return [
            'id' => $orderId,
            'code' => $orderCode,
            'experience_points' => ORDER_EXPERIENCE_POINTS,
        ];
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}

function findOrderByCheckoutToken(string $checkoutToken, int $userId): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, order_code, experience_points FROM orders '
        . 'WHERE checkout_token = :checkout_token AND user_id = :user_id LIMIT 1'
    );
    $statement->execute([
        'checkout_token' => $checkoutToken,
        'user_id' => $userId,
    ]);
    $order = $statement->fetch();

    return $order === false ? null : $order;
}

function findUserOrderByCode(string $orderCode, int $userId): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, order_code, payment_method, total_amount, experience_points, status, created_at, '
        . 'recipient_name, recipient_phone, delivery_location '
        . 'FROM orders WHERE order_code = :order_code AND user_id = :user_id LIMIT 1'
    );
    $statement->execute([
        'order_code' => $orderCode,
        'user_id' => $userId,
    ]);
    $order = $statement->fetch();

    if ($order === false) {
        return null;
    }

    $items = $pdo->prepare(
        'SELECT product_id, product_name, product_image, unit_price, quantity '
        . 'FROM order_items WHERE order_id = :order_id ORDER BY id ASC'
    );
    $items->execute(['order_id' => $order['id']]);
    $order['items'] = $items->fetchAll();

    return $order;
}

function getUserOrders(int $userId): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, order_code, total_amount, experience_points, status, created_at '
        . 'FROM orders WHERE user_id = :user_id ORDER BY id DESC'
    );
    $statement->execute(['user_id' => $userId]);

    return $statement->fetchAll();
}
