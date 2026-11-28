<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';

requireGuest();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
$success = $_SESSION['success'] ?? '';
unset($_SESSION['errors'], $_SESSION['old'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/auth.css')) ?>">
</head>
<body>
    <main class="auth-card">
        <?php require __DIR__ . '/../../components/auth-brand.php'; ?>

        <section class="auth-content" aria-labelledby="login-title">
            <div class="auth-form-wrap">
                <h1 class="auth-title" id="login-title">Login Akun</h1>

                <?php if ($success !== ''): ?>
                    <p class="form-message success-message" role="status"><?= e($success) ?></p>
                <?php endif; ?>
                <?php if (isset($errors['login'])): ?>
                    <p class="form-message error-message" role="alert"><?= e($errors['login']) ?></p>
                <?php endif; ?>
                <?php if (isset($errors['form'])): ?>
                    <p class="form-message error-message" role="alert"><?= e($errors['form']) ?></p>
                <?php endif; ?>

                <form action="<?= e(app_url('actions/auth/login.php')) ?>" method="post" class="auth-form">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                    <div class="form-field">
                        <label for="email"><i class="fa-regular fa-envelope" aria-hidden="true"></i> Email</label>
                        <input
                            id="email"
                            name="email"
                            type="email"
                            value="<?= e($old['email'] ?? '') ?>"
                            autocomplete="email"
                            maxlength="254"
                            placeholder="Email"
                            required
                        >
                        <?php if (isset($errors['email'])): ?>
                            <span class="field-error"><?= e($errors['email']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="password"><i class="fa-solid fa-lock" aria-hidden="true"></i> Password</label>
                        <div class="password-input">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                placeholder="Password"
                                required
                            >
                            <button class="password-toggle" type="button" aria-label="Tampilkan password" data-password-toggle="password">
                                <i class="fa-regular fa-eye" aria-hidden="true"></i>
                            </button>
                        </div>
                        <?php if (isset($errors['password'])): ?>
                            <span class="field-error"><?= e($errors['password']) ?></span>
                        <?php endif; ?>
                    </div>

                    <button class="submit-button" type="submit">Login</button>
                </form>

                <p class="auth-switch">Belum punya akun? <a href="<?= e(app_url('pages/auth/register.php')) ?>">Daftar</a></p>
                <p class="auth-switch">Administrator? <a href="<?= e(app_url('pages/admin/login.php')) ?>">Login Admin</a></p>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('assets/js/auth.js')) ?>" defer></script>
</body>
</html>
