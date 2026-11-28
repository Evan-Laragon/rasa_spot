<?php

function getAdminDashboardStats(): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    return [
        'restaurants' => (int) $pdo->query('SELECT COUNT(*) FROM restaurants')->fetchColumn(),
        'users' => (int) $pdo->query('SELECT COUNT(*) FROM users WHERE is_admin = 0')->fetchColumn(),
        'orders' => (int) $pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn(),
        'promotions' => (int) $pdo->query('SELECT COUNT(*) FROM promotions WHERE is_active = 1')->fetchColumn(),
    ];
}

function getRecentAdminOrders(): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    return $pdo->query(
        'SELECT orders.order_code, users.name AS customer_name, orders.total_amount, '
        . 'orders.status, orders.created_at FROM orders '
        . 'INNER JOIN users ON users.id = orders.user_id '
        . 'ORDER BY orders.created_at DESC LIMIT 6'
    )->fetchAll();
}

function getAdminUsers(string $query = ''): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, phone, email, created_at FROM users '
        . 'WHERE is_admin = 0 AND (:query = \'\' OR name LIKE :name_query OR email LIKE :email_query) '
        . 'ORDER BY id DESC LIMIT 100'
    );
    $statement->execute([
        'query' => $query,
        'name_query' => '%' . $query . '%',
        'email_query' => '%' . $query . '%',
    ]);

    return $statement->fetchAll();
}

function findAdminCustomer(int $userId): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, phone, email FROM users WHERE id = :id AND is_admin = 0 LIMIT 1'
    );
    $statement->execute(['id' => $userId]);
    $user = $statement->fetch();

    return $user === false ? null : $user;
}

function updateAdminCustomer(int $userId, string $name, string $phone, string $email): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'UPDATE users SET name = :name, phone = :phone, email = :email '
        . 'WHERE id = :id AND is_admin = 0'
    );
    $statement->execute([
        'name' => $name,
        'phone' => $phone,
        'email' => $email,
        'id' => $userId,
    ]);

    if ($statement->rowCount() === 0 && findAdminCustomer($userId) === null) {
        throw new RuntimeException('Pengguna tidak ditemukan saat menyimpan perubahan.');
    }
}

function updateAdminPassword(int $adminId, string $passwordHash): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'UPDATE users SET password = :password WHERE id = :id AND is_admin = 1'
    );
    $statement->execute([
        'password' => $passwordHash,
        'id' => $adminId,
    ]);

    if ($statement->rowCount() !== 1) {
        throw new RuntimeException('Password admin tidak dapat diperbarui.');
    }
}
