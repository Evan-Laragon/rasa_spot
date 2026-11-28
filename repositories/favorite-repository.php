<?php

require_once __DIR__ . '/menu-repository.php';

function getFavoriteIds(?int $userId): array
{
    sessionStart();

    if ($userId === null) {
        return getSessionFavoriteIds();
    }

    mergeGuestFavoritesIntoUser($userId);

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT product_id FROM user_favorites WHERE user_id = :user_id ORDER BY created_at DESC'
    );
    $statement->execute(['user_id' => $userId]);

    return array_map('strval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

function getSessionFavoriteIds(): array
{
    sessionStart();
    $favoriteIds = $_SESSION['favorites'] ?? [];

    if (!is_array($favoriteIds)) {
        return [];
    }

    return array_values(array_unique(array_filter(
        $favoriteIds,
        static fn ($productId): bool => is_string($productId) && findMenuById($productId) !== null
    )));
}

function setFavoriteStatus(?int $userId, string $productId, bool $isFavorite): void
{
    sessionStart();

    if (findMenuById($productId) === null) {
        throw new InvalidArgumentException('Menu favorit tidak ditemukan.');
    }

    if ($userId === null) {
        $favoriteIds = getSessionFavoriteIds();
        if ($isFavorite) {
            $favoriteIds[] = $productId;
        } else {
            $favoriteIds = array_values(array_filter(
                $favoriteIds,
                static fn (string $favoriteId): bool => $favoriteId !== $productId
            ));
        }
        $_SESSION['favorites'] = array_values(array_unique($favoriteIds));
        return;
    }

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    if ($isFavorite) {
        $statement = $pdo->prepare(
            'INSERT IGNORE INTO user_favorites (user_id, product_id) VALUES (:user_id, :product_id)'
        );
    } else {
        $statement = $pdo->prepare(
            'DELETE FROM user_favorites WHERE user_id = :user_id AND product_id = :product_id'
        );
    }
    $statement->execute([
        'user_id' => $userId,
        'product_id' => $productId,
    ]);
}

function mergeGuestFavoritesIntoUser(int $userId): void
{
    $favoriteIds = getSessionFavoriteIds();
    if ($favoriteIds === []) {
        unset($_SESSION['favorites']);
        return;
    }

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $pdo->beginTransaction();
    try {
        $statement = $pdo->prepare(
            'INSERT IGNORE INTO user_favorites (user_id, product_id) VALUES (:user_id, :product_id)'
        );
        foreach ($favoriteIds as $productId) {
            $statement->execute([
                'user_id' => $userId,
                'product_id' => $productId,
            ]);
        }
        $pdo->commit();
        unset($_SESSION['favorites']);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}
