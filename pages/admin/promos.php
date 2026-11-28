<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/promotion-repository.php';

requireAdmin();
$adminCurrentPage = 'promos';
$adminPageTitle = 'Daftar Promo';
$promotions = getPromotions();
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$editingPromotion = $editId ? findPromotionById($editId) : null;
$message = $_SESSION['admin_message'] ?? null;
unset($_SESSION['admin_message']);
$discountPresets = [10, 15, 20, 25, 30, 35, 40, 45, 50];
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
                        <p class="admin-eyebrow"><?= $editingPromotion ? 'Perbarui penawaran' : 'Buat penawaran baru' ?></p>
                        <h2><?= $editingPromotion ? 'Edit Promo' : 'Tambah Promo' ?></h2>
                    </div>
                </div>
                <form class="admin-form-grid" action="<?= e(app_url('actions/admin/save-promotion.php')) ?>" method="post">
                    <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                    <input type="hidden" name="id" value="<?= e($editingPromotion['id'] ?? 0) ?>">
                    <label class="admin-field">
                        <span>Nama Promo</span>
                        <input name="title" type="text" maxlength="100" value="<?= e($editingPromotion['title'] ?? '') ?>" placeholder="Contoh: Diskon Akhir Pekan" required>
                    </label>
                    <label class="admin-field">
                        <span>Diskon (%)</span>
                        <input name="discount_percent" type="number" min="1" max="100" value="<?= e($editingPromotion['discount_percent'] ?? '') ?>" required>
                    </label>
                    <label class="admin-field">
                        <span>Status</span>
                        <select name="is_active">
                            <option value="1" <?= (int) ($editingPromotion['is_active'] ?? 1) === 1 ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= isset($editingPromotion) && (int) $editingPromotion['is_active'] === 0 ? 'selected' : '' ?>>Nonaktif</option>
                        </select>
                    </label>
                    <div class="admin-form-actions">
                        <button class="admin-button" type="submit">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                            <?= $editingPromotion ? 'Simpan Perubahan' : 'Tambah Promo' ?>
                        </button>
                        <?php if ($editingPromotion): ?>
                            <a class="admin-button secondary" href="<?= e(app_url('pages/admin/promos.php')) ?>">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </section>

            <section class="admin-promo-presets" aria-label="Pilihan diskon cepat">
                <?php foreach ($discountPresets as $discount): ?>
                    <form class="admin-promo-preset" action="<?= e(app_url('actions/admin/save-promotion.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="title" value="Diskon <?= $discount ?>%">
                        <input type="hidden" name="discount_percent" value="<?= $discount ?>">
                        <input type="hidden" name="is_active" value="1">
                        <strong><?= $discount ?>%</strong>
                        <button type="submit" aria-label="Buat promo diskon <?= $discount ?>%">
                            <i class="fa-solid fa-plus" aria-hidden="true"></i>
                        </button>
                    </form>
                <?php endforeach; ?>
            </section>

            <section class="admin-panel">
                <div class="admin-section-heading">
                    <div>
                        <p class="admin-eyebrow"><?= count($promotions) ?> promo terdaftar</p>
                        <h2>Daftar Promo</h2>
                    </div>
                </div>
                <?php if ($promotions === []): ?>
                    <div class="admin-empty-state">Belum ada promo. Tambahkan lewat formulir atau pilih diskon cepat.</div>
                <?php else: ?>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nama Promo</th>
                                    <th>Diskon</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($promotions as $promotion): ?>
                                    <tr>
                                        <td><?= e($promotion['title']) ?></td>
                                        <td><?= (int) $promotion['discount_percent'] ?>%</td>
                                        <td>
                                            <span class="admin-status <?= (int) $promotion['is_active'] === 1 ? 'active' : 'inactive' ?>">
                                                <?= (int) $promotion['is_active'] === 1 ? 'Aktif' : 'Nonaktif' ?>
                                            </span>
                                        </td>
                                        <td class="admin-actions">
                                            <a class="admin-icon-button" href="<?= e(app_url('pages/admin/promos.php?edit=' . (int) $promotion['id'])) ?>" aria-label="Edit <?= e($promotion['title']) ?>">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>
                                            <form action="<?= e(app_url('actions/admin/delete-promotion.php')) ?>" method="post" onsubmit="return confirm('Hapus promo ini?')">
                                                <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                                                <input type="hidden" name="id" value="<?= (int) $promotion['id'] ?>">
                                                <button class="admin-icon-button danger" type="submit" aria-label="Hapus <?= e($promotion['title']) ?>">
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
