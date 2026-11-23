<?php

function isEmailTaken(string $email): bool
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare('SELECT 1 FROM users WHERE email = :email LIMIT 1');
    $statement->execute(['email' => $email]);

    return $statement->fetchColumn() !== false;
}

function findUserByEmail(string $email): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, phone, email, password FROM users WHERE email = :email LIMIT 1'
    );
    $statement->execute(['email' => $email]);
    $user = $statement->fetch();

    return $user === false ? null : $user;
}

function findUserById(int $id): ?array
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT id, name, phone, email, password FROM users WHERE id = :id LIMIT 1'
    );
    $statement->execute(['id' => $id]);
    $user = $statement->fetch();

    return $user === false ? null : $user;
}

function isEmailTakenByAnotherUser(string $email, int $userId): bool
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'SELECT 1 FROM users WHERE email = :email AND id <> :id LIMIT 1'
    );
    $statement->execute([
        'email' => $email,
        'id' => $userId,
    ]);

    return $statement->fetchColumn() !== false;
}

function createUser(array $user): int
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'INSERT INTO users (name, phone, email, password) '
        . 'VALUES (:name, :phone, :email, :password)'
    );
    $statement->execute([
        'name' => $user['name'],
        'phone' => $user['phone'],
        'email' => $user['email'],
        'password' => $user['password'],
    ]);

    return (int) $pdo->lastInsertId();
}

function updateUser(int $id, array $user): void
{
    global $pdo;
    require_once __DIR__ . '/../config/database.php';

    $statement = $pdo->prepare(
        'UPDATE users SET name = :name, email = :email, phone = :phone, password = :password '
        . 'WHERE id = :id'
    );
    $statement->execute([
        'name' => $user['name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'password' => $user['password'],
        'id' => $id,
    ]);
}

function getProfile(): array
{
    $user = getAuthUser();

    if ($user === null) {
        return [
            'nama' => '',
            'email' => '',
            'telepon' => '',
            'foto' => 'profile/users-profile.png',
        ];
    }

    return [
        'nama' => $user['name'],
        'email' => $user['email'],
        'telepon' => $user['phone'],
        'foto' => 'profile/users-profile.png',
    ];
}
