<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';

requireGuest();

$errors = $_SESSION['errors'] ?? [];
$old = $_SESSION['old'] ?? [];
unset($_SESSION['errors'], $_SESSION['old']);
$countryCode = $old['country_code'] ?? '+62';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/auth.css')) ?>">
</head>
<body>
    <main class="auth-card register-card">
        <?php require __DIR__ . '/../../components/auth-brand.php'; ?>

        <section class="auth-content" aria-labelledby="register-title">
            <div class="auth-form-wrap">
                <h1 class="auth-title" id="register-title">Daftar Akun</h1>

                <?php if (isset($errors['form'])): ?>
                    <p class="form-message error-message" role="alert"><?= e($errors['form']) ?></p>
                <?php endif; ?>

                <form action="<?= e(app_url('actions/auth/register.php')) ?>" method="post" class="auth-form">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">

                    <div class="form-field">
                        <label for="name"><i class="fa-regular fa-user" aria-hidden="true"></i> Nama</label>
                        <input
                            id="name"
                            name="name"
                            type="text"
                            value="<?= e($old['name'] ?? '') ?>"
                            autocomplete="name"
                            maxlength="100"
                            placeholder="Nama"
                            required
                        >
                        <?php if (isset($errors['name'])): ?>
                            <span class="field-error"><?= e($errors['name']) ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="form-field">
                        <label for="phone"><i class="fa-solid fa-phone" aria-hidden="true"></i> No. Telepon</label>
                        <div class="phone-input">
                            <select name="country_code" aria-label="Kode negara">
                                <option value="+62" <?= $countryCode === '+62' ? 'selected' : '' ?>>+62</option>
                                <option value="+60" <?= $countryCode === '+60' ? 'selected' : '' ?>>+60</option>
                                <option value="+65" <?= $countryCode === '+65' ? 'selected' : '' ?>>+65</option>
                            </select>
                            <input
                                id="phone"
                                name="phone"
                                type="tel"
                                value="<?= e($old['phone'] ?? '') ?>"
                                autocomplete="tel-national"
                                inputmode="numeric"
                                pattern="[0-9]{8,13}"
                                maxlength="13"
                                placeholder="No. Telepon"
                                required
                            >
                        </div>
                        <?php if (isset($errors['phone'])): ?>
                            <span class="field-error"><?= e($errors['phone']) ?></span>
                        <?php endif; ?>
                    </div>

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
                                autocomplete="new-password"
                                minlength="8"
                                maxlength="72"
                                placeholder="Password (minimal 8 karakter)"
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

                    <button class="submit-button" type="submit">Daftar</button>
                </form>

                <p class="auth-switch">Sudah punya akun? <a href="<?= e(app_url('pages/auth/login.php')) ?>">Login</a></p>
            </div>
        </section>
    </main>
    <script src="<?= e(app_url('assets/js/auth.js')) ?>" defer></script>
</body>
</html>
