<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';

requireAdmin();
$adminCurrentPage = 'users';
$adminPageTitle = 'Daftar Pengguna';
$query = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$users = getAdminUsers($query);
$editId = filter_var($_GET['edit'] ?? null, FILTER_VALIDATE_INT);
$editingUser = $editId ? findAdminCustomer($editId) : null;
$message = $_SESSION['admin_message'] ?? null;
unset($_SESSION['admin_message']);
require __DIR__ . '/../../components/admin/shell-start.php';
?>
            <?php if (is_array($message)): ?>
                <p class="admin-message <?= e($message['type']) ?>" role="<?= $message['type'] === 'error' ? 'alert' : 'status' ?>">
                    <?= e($message['text']) ?>
                </p>
            <?php endif; ?>

            <?php if ($editingUser): ?>
                <section class="admin-panel admin-form-panel">
                    <div class="admin-section-heading">
                        <div>
                            <p class="admin-eyebrow">Kelola akun pengguna</p>
                            <h2>Edit Pengguna</h2>
                        </div>
                    </div>
                    <form class="admin-form-grid" action="<?= e(app_url('actions/admin/save-user.php')) ?>" method="post">
                        <input type="hidden" name="csrf_token" value="<?= e(getCsrfToken()) ?>">
                        <input type="hidden" name="id" value="<?= (int) $editingUser['id'] ?>">
                        <label class="admin-field">
                            <span>Nama</span>
                            <input name="name" type="text" maxlength="100" value="<?= e($editingUser['name']) ?>" required>
                        </label>
                        <label class="admin-field">
                            <span>No. Telepon</span>
                            <input name="phone" type="tel" maxlength="20" value="<?= e($editingUser['phone']) ?>" required>
                        </label>
                        <label class="admin-field">
                            <span>Email</span>
                            <input name="email" type="email" maxlength="254" value="<?= e($editingUser['email']) ?>" required>
                        </label>
                        <div class="admin-form-actions">
                            <button class="admin-button" type="submit">Simpan Perubahan</button>
                            <a class="admin-button secondary" href="<?= e(app_url('pages/admin/users.php')) ?>">Batal</a>
                        </div>
                    </form>
                </section>
            <?php endif; ?>

            <section class="admin-panel">
                <div class="admin-section-heading admin-users-heading">
                    <div>
                        <p class="admin-eyebrow">Menampilkan maksimal 100 akun</p>
                        <h2>Daftar Users</h2>
                    </div>
                    <form class="admin-search-form" action="<?= e(app_url('pages/admin/users.php')) ?>" method="get">
                        <label class="visually-hidden" for="user-search">Cari nama atau email</label>
                        <input id="user-search" name="q" type="search" value="<?= e($query) ?>" placeholder="Cari nama atau email">
                        <button class="admin-button" type="submit"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Cari</button>
                    </form>
                </div>
                <?php if ($users === []): ?>
                    <div class="admin-empty-state">Tidak ada pengguna yang cocok dengan pencarian.</div>
                <?php else: ?>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Nama Pengguna</th>
                                    <th>No. Telepon</th>
                                    <th>Email</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= e($user['name']) ?></td>
                                        <td><?= e($user['phone']) ?></td>
                                        <td><?= e($user['email']) ?></td>
                                        <td><?= e(date('d/m/Y', strtotime($user['created_at']))) ?></td>
                                        <td class="admin-actions">
                                            <a class="admin-icon-button" href="<?= e(app_url('pages/admin/users.php?edit=' . (int) $user['id'])) ?>" aria-label="Edit <?= e($user['name']) ?>">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
<?php require __DIR__ . '/../../components/admin/shell-end.php'; ?>
