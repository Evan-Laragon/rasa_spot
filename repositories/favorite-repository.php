<?php

require_once __DIR__ . '/menu-repository.php';
require_once __DIR__ . '/home-repository.php';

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

function getFavoriteRestaurantIds(?int $userId): array
{
    sessionStart();

    if ($userId === null) {
        return getSessionFavoriteRestaurantIds();
    }

    mergeGuestFavoritesIntoUser($userId);

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        "SELECT r.id FROM user_favorites f "
        . "JOIN restaurants r ON f.product_id = CONCAT('restaurant:', r.id) "
        . 'WHERE f.user_id = :user_id AND r.is_active = 1 ORDER BY f.created_at DESC'
    );
    $statement->execute(['user_id' => $userId]);

    return array_map('intval', $statement->fetchAll(PDO::FETCH_COLUMN));
}

function getSessionFavoriteRestaurantIds(): array
{
    sessionStart();
    $favoriteIds = $_SESSION['favorite_restaurants'] ?? [];

    if (!is_array($favoriteIds)) {
        return [];
    }

    return array_values(array_unique(array_filter(
        array_map('intval', $favoriteIds),
        static fn (int $restaurantId): bool => $restaurantId > 0
    )));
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

function setFavoriteRestaurantStatus(?int $userId, int $restaurantId, bool $isFavorite): void
{
    sessionStart();

    if (findRestaurantDetailById($restaurantId) === null) {
        throw new InvalidArgumentException('FoodSpot favorit tidak ditemukan.');
    }

    if ($userId === null) {
        $favoriteIds = getSessionFavoriteRestaurantIds();
        if ($isFavorite) {
            $favoriteIds[] = $restaurantId;
        } else {
            $favoriteIds = array_values(array_filter(
                $favoriteIds,
                static fn (int $favoriteId): bool => $favoriteId !== $restaurantId
            ));
        }
        $_SESSION['favorite_restaurants'] = array_values(array_unique($favoriteIds));
        return;
    }

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    if ($isFavorite) {
        $statement = $pdo->prepare(
            "INSERT IGNORE INTO user_favorites (user_id, product_id) "
            . "VALUES (:user_id, CONCAT('restaurant:', :restaurant_id))"
        );
    } else {
        $statement = $pdo->prepare(
            "DELETE FROM user_favorites WHERE user_id = :user_id "
            . "AND product_id = CONCAT('restaurant:', :restaurant_id)"
        );
    }
    $statement->execute([
        'user_id' => $userId,
        'restaurant_id' => $restaurantId,
    ]);
}

function mergeGuestFavoritesIntoUser(int $userId): void
{
    $favoriteIds = getSessionFavoriteIds();
    $restaurantIds = getSessionFavoriteRestaurantIds();
    if ($favoriteIds === [] && $restaurantIds === []) {
        unset($_SESSION['favorites'], $_SESSION['favorite_restaurants']);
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
        foreach ($restaurantIds as $restaurantId) {
            $statement->execute([
                'user_id' => $userId,
                'product_id' => 'restaurant:' . $restaurantId,
            ]);
        }
        $pdo->commit();
        unset($_SESSION['favorites'], $_SESSION['favorite_restaurants']);
    } catch (Throwable $exception) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $exception;
    }
}
