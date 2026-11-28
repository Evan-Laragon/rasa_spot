<?php

function getAdminRestaurants(): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    return $pdo->query(
        'SELECT id, name, category, rating, is_active FROM restaurants ORDER BY id DESC'
    )->fetchAll();
}

function findRestaurantById(int $id): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, category, rating, is_active FROM restaurants WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $restaurant = $statement->fetch();

    return $restaurant === false ? null : $restaurant;
}

function saveRestaurant(array $restaurant): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    if ($restaurant['id'] > 0) {
        $statement = $pdo->prepare(
            'UPDATE restaurants SET name = :name, category = :category, rating = :rating, '
            . 'is_active = :is_active WHERE id = :id'
        );
        $statement->execute([
            'id' => $restaurant['id'],
            'name' => $restaurant['name'],
            'category' => $restaurant['category'],
            'rating' => $restaurant['rating'],
            'is_active' => $restaurant['is_active'],
        ]);
        return;
    }

    $statement = $pdo->prepare(
        'INSERT INTO restaurants (name, category, rating, is_active) '
        . 'VALUES (:name, :category, :rating, :is_active)'
    );
    $statement->execute([
        'name' => $restaurant['name'],
        'category' => $restaurant['category'],
        'rating' => $restaurant['rating'],
        'is_active' => $restaurant['is_active'],
    ]);
}

function deleteRestaurant(int $id): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare('DELETE FROM restaurants WHERE id = :id');
    $statement->execute(['id' => $id]);
}
