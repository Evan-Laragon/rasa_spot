<?php

function getPromotions(): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    return $pdo->query(
        'SELECT id, title, discount_percent, is_active FROM promotions ORDER BY id DESC'
    )->fetchAll();
}

function findPromotionById(int $id): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, title, discount_percent, is_active FROM promotions WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $promotion = $statement->fetch();

    return $promotion === false ? null : $promotion;
}

function savePromotion(array $promotion): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    if ($promotion['id'] > 0) {
        $statement = $pdo->prepare(
            'UPDATE promotions SET title = :title, discount_percent = :discount_percent, '
            . 'is_active = :is_active WHERE id = :id'
        );
        $statement->execute([
            'id' => $promotion['id'],
            'title' => $promotion['title'],
            'discount_percent' => $promotion['discount_percent'],
            'is_active' => $promotion['is_active'],
        ]);
        return;
    }

    $statement = $pdo->prepare(
        'INSERT INTO promotions (title, discount_percent, is_active) '
        . 'VALUES (:title, :discount_percent, :is_active)'
    );
    $statement->execute([
        'title' => $promotion['title'],
        'discount_percent' => $promotion['discount_percent'],
        'is_active' => $promotion['is_active'],
    ]);
}

function deletePromotion(int $id): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare('DELETE FROM promotions WHERE id = :id');
    $statement->execute(['id' => $id]);
}
