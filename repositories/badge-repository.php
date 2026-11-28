<?php

function getUserExperiencePoints(int $userId): int
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT experience_points FROM user_badge_progress WHERE user_id = :user_id LIMIT 1'
    );
    $statement->execute(['user_id' => $userId]);
    $experiencePoints = $statement->fetchColumn();

    return $experiencePoints === false ? 0 : (int) $experiencePoints;
}
