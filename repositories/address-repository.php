<?php

function getUserAddresses(int $userId): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, location FROM user_addresses '
        . 'WHERE user_id = :user_id ORDER BY id DESC'
    );
    $statement->execute(['user_id' => $userId]);

    return $statement->fetchAll();
}

function findUserAddress(int $id, int $userId): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, location FROM user_addresses '
        . 'WHERE id = :id AND user_id = :user_id LIMIT 1'
    );
    $statement->execute(['id' => $id, 'user_id' => $userId]);
    $address = $statement->fetch();

    return $address === false ? null : $address;
}

function createUserAddress(int $userId, array $address): int
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'INSERT INTO user_addresses (user_id, name, location) VALUES (:user_id, :name, :location)'
    );
    $statement->execute([
        'user_id' => $userId,
        'name' => $address['name'],
        'location' => $address['location'],
    ]);

    return (int) $pdo->lastInsertId();
}

function updateUserAddress(int $id, int $userId, array $address): bool
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'UPDATE user_addresses SET name = :name, location = :location '
        . 'WHERE id = :id AND user_id = :user_id'
    );
    $statement->execute([
        'name' => $address['name'],
        'location' => $address['location'],
        'id' => $id,
        'user_id' => $userId,
    ]);

    return $statement->rowCount() > 0;
}

function deleteUserAddress(int $id, int $userId): bool
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'DELETE FROM user_addresses WHERE id = :id AND user_id = :user_id'
    );
    $statement->execute(['id' => $id, 'user_id' => $userId]);

    return $statement->rowCount() > 0;
}
