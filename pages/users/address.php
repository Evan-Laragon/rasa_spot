<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';
require_once __DIR__ . '/../../repositories/address-repository.php';

sessionStart();
requireAuth();

$authUser = getAuthUser();
$settings = getSettings();
$currentPage = 'address';
$addresses = getUserAddresses((int) $authUser['id']);
$mode = $_GET['mode'] === 'add' ? 'add' : ($_GET['mode'] === 'edit' ? 'edit' : 'list');
$editingAddress = null;

if ($mode === 'edit') {
    $addressId = filter_var($_GET['id'] ?? 0, FILTER_VALIDATE_INT);
    $addressId = $addressId === false ? 0 : (int) $addressId;
    $editingAddress = findUserAddress($addressId, (int) $authUser['id']);
    if ($editingAddress === null) {
        $mode = 'list';
    }
}

$errors = $_SESSION['address_errors'] ?? [];
$old = $_SESSION['address_old'] ?? [];
$message = $_SESSION['address_message'] ?? null;
unset($_SESSION['address_errors'], $_SESSION['address_old'], $_SESSION['address_message']);

$formName = $old['name'] ?? ($editingAddress['name'] ?? '');
$formLocation = $old['location'] ?? ($editingAddress['location'] ?? '');
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alamat - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/address.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body class="address-page" data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="address-content">
                <?php if ($mode === 'list'): ?>
                    <div class="address-panel address-list-panel">
                    <h1 class="address-title">Alamat</h1>

                    <?php if ($message !== null): ?>
                        <p class="address-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                            <?= e($message['text']) ?>
                        </p>
                    <?php endif; ?>

                    <section class="address-list" aria-label="Daftar alamat">
                        <?php if ($addresses === []): ?>
                            <p class="address-empty">Belum ada alamat tersimpan.</p>
                        <?php else: ?>
                            <?php foreach ($addresses as $address): ?>
                                <article class="address-card">
                                    <div class="address-card-info">
                                        <h2><?= e($address['name']) ?></h2>
                                        <p><?= e($address['location']) ?></p>
                                    </div>
                                    <a class="address-edit" href="<?= e(app_url('pages/users/address.php?mode=edit&id=' . $address['id'])) ?>">Edit</a>
                                </article>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </section>

                    <a class="address-add" href="<?= e(app_url('pages/users/address.php?mode=add')) ?>">
                        <span>Tambah Alamat</span>
                    </a>
                    </div>
                <?php else: ?>
                    <div class="address-panel address-form-panel">
                    <h1 class="address-title"><?= $mode === 'edit' ? 'Edit Alamat' : 'Tambah Alamat' ?></h1>
                    <form id="address-edit-form" class="address-form" action="<?= e(app_url('actions/address/update.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="operation" value="<?= $mode === 'edit' ? 'update' : 'create' ?>">
                        <?php if ($mode === 'edit'): ?>
                            <input type="hidden" name="address_id" value="<?= e((string) $editingAddress['id']) ?>">
                        <?php endif; ?>

                        <div class="address-field">
                            <label for="address-name">
                                <i class="fa-regular fa-comment" aria-hidden="true"></i>
                                <span>Nama Alamat</span>
                            </label>
                            <input id="address-name" name="name" type="text" value="<?= e($formName) ?>" maxlength="100" placeholder="Nama Alamat" required>
                            <?php if (isset($errors['name'])): ?>
                                <span class="address-field-error"><?= e($errors['name']) ?></span>
                            <?php endif; ?>
                        </div>

                        <div class="address-field">
                            <label for="address-location">
                                <i class="fa-regular fa-map" aria-hidden="true"></i>
                                <span>Lokasi Alamat</span>
                            </label>
                            <input id="address-location" name="location" type="text" value="<?= e($formLocation) ?>" maxlength="255" placeholder="Lokasi" required>
                            <?php if (isset($errors['location'])): ?>
                                <span class="address-field-error"><?= e($errors['location']) ?></span>
                            <?php endif; ?>
                        </div>

                    </form>
                    <div class="address-form-actions">
                        <button type="submit" form="address-edit-form" class="address-save">Simpan</button>
                        <?php if ($mode === 'edit'): ?>
                            <form class="address-delete-form" action="<?= e(app_url('actions/address/update.php')) ?>" method="post">
                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                <input type="hidden" name="operation" value="delete">
                                <input type="hidden" name="address_id" value="<?= e((string) $editingAddress['id']) ?>">
                                <button type="submit" class="address-delete" onclick="return confirm('Hapus alamat ini?')">Hapus</button>
                            </form>
                        <?php endif; ?>
                        <?php if ($mode === 'add'): ?>
                            <a class="address-cancel" href="<?= e(app_url('pages/users/address.php')) ?>">Batal</a>
                        <?php endif; ?>
                    </div>
                    </div>
                <?php endif; ?>
            </main>
        </div>
    </div>
</body>
</html>
