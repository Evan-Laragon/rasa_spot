<?php

function getRestaurantReviews(int $restaurantId): array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT u.name AS reviewer_name, u.profile_photo, rr.rating, rr.review_text, rr.created_at '
        . 'FROM restaurant_reviews rr '
        . 'JOIN users u ON u.id = rr.user_id '
        . 'WHERE rr.restaurant_id = :restaurant_id '
        . 'ORDER BY rr.created_at DESC, rr.id DESC'
    );
    $statement->execute(['restaurant_id' => $restaurantId]);

    return $statement->fetchAll();
}

function addRestaurantReview(int $restaurantId, int $userId, int $rating, string $reviewText): void
{
    $reviewText = trim($reviewText);
    if ($rating < 1 || $rating > 5 || $reviewText === '' || strlen($reviewText) > 1000) {
        throw new InvalidArgumentException('Ulasan atau rating tidak valid.');
    }

    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'INSERT INTO restaurant_reviews (restaurant_id, user_id, rating, review_text) '
        . 'VALUES (:restaurant_id, :user_id, :rating, :review_text)'
    );
    $statement->execute([
        'restaurant_id' => $restaurantId,
        'user_id' => $userId,
        'rating' => $rating,
        'review_text' => $reviewText,
    ]);
}
