<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/restaurant-repository.php';

requireAdmin();
$adminCurrentPage = 'restaurants';
$adminPageTitle = 'Daftar Restoran';
$restaurants = getAdminRestaurants();
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$editingRestaurant = $editId ? findRestaurantById($editId) : null;
$message = $_SESSION['admin_message'] ?? null;
unset($_SESSION['admin_message']);
require __DIR__ . '/../../components/admin/shell-start.php';
?>
            <?php if (is_array($message)): ?>
                <p class="admin-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                    <?= e($message['text']) ?>
                </p>
            <?php endif; ?>

            <section class="admin-panel admin-form-panel">
                <div class="admin-section-heading">
                    <div>
                        <p class="admin-eyebrow"><?= $editingRestaurant ? 'Perbarui data' : 'Kelola tempat makan' ?></p>
                        <h2><?= $editingRestaurant ? 'Edit Restoran' : 'Tambah Restoran' ?></h2>
                    </div>
                </div>
                <form class="admin-form-grid" action="<?= e(app_url('actions/admin/save-restaurant.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($editingRestaurant['id'] ?? 0) ?>">
                    <label class="admin-field">
                        <span>Nama Restoran</span>
                        <input name="name" type="text" maxlength="100" value="<?= e($editingRestaurant['name'] ?? '') ?>" required>
                    </label>
                    <label class="admin-field">
                        <span>Kategori</span>
                        <input name="category" type="text" maxlength="60" value="<?= e($editingRestaurant['category'] ?? 'Makanan') ?>" required>
                    </label>
                    <label class="admin-field">
                        <span>Rating (0-5)</span>
                        <input name="rating" type="number" min="0" max="5" step="0.1" value="<?= e($editingRestaurant['rating'] ?? '0.0') ?>" required>
                    </label>
                    <label class="admin-field">
                        <span>Status</span>
                        <select name="is_active">
                            <option value="1" <?= (int) ($editingRestaurant['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= isset($editingRestaurant) && (int) $editingRestaurant['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </label>
                    <div class="admin-form-actions">
                        <button class="admin-button" type="submit">
                            <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i>
                            <?= $editingRestaurant ? 'Simpan Perubahan' : 'Tambah Restoran' ?>
                        </button>
                        <?php if ($editingRestaurant): ?>
                            <a class="admin-button secondary" href="<?= e(app_url('pages/admin/restaurants.php')) ?>">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="admin-panel">
                <div class="admin-section-heading">
                    <div>
                        <p class="admin-eyebrow"><?= count($restaurants) ?> restoran terdaftar</p>
                        <h2>Daftar Restoran</h2>
                    </div>
                </div>
                <?php if ($restaurants === []): ?>
                    <div class="admin-empty-state">Belum ada restoran. Tambahkan restoran pertama di atas.</div>
                <?php else: ?>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nama Restoran</th>
                                    <th>Kategori</th>
                                    <th>Rating</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($restaurants as $restaurant): ?>
                                    <tr>
                                        <td><?= e($restaurant['name']) ?></td>
                                        <td><?= e($restaurant['category']) ?></td>
                                        <td><?= e(number_format((float) $restaurant['rating'], 1)) ?></td>
                                        <td>
                                            <span class="admin-status <?= (int) $restaurant['is_active'] === 1 ? 'active' : 'inactive' ?>">
                                                <?= (int) $restaurant['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                            </span>
                                        </td>
                                        <td class="admin-actions">
                                            <a class="admin-icon-button" href="<?= e(app_url('pages/admin/restaurants.php?edit=' . (int) $restaurant['id'])) ?>" aria-label="Edit <?= e($restaurant['name']) ?>">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>
                                            <form action="<?= e(app_url('actions/admin/delete-restaurant.php')) ?>" method="post" onsubmit="return confirm('Hapus restoran ini?')">
                                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $restaurant['id'] ?>">
                                                <button class="admin-icon-button danger" type="submit" aria-label="Hapus <?= e($restaurant['name']) ?>">
                                                    <i class="fa-regular fa-trash-can" aria-hidden="true"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
<?php require __DIR__ . '/../../components/admin/shell-end.php'; ?>
