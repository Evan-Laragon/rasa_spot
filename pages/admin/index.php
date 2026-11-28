<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../repositories/admin-repository.php';

requireAdmin();
$adminCurrentPage = 'dashboard';
$adminPageTitle = 'Dashboard';
$stats = getAdminDashboardStats();
$recentOrders = getRecentAdminOrders();
require __DIR__ . '/../../components/admin/shell-start.php';
?>
            <section class="admin-stats" aria-label="Ringkasan">
                <?php
                $statCards = [
                    ['label' => 'Total Restoran', 'value' => $stats['restaurants'], 'icon' => 'fa-utensils'],
                    ['label' => 'Total User', 'value' => $stats['users'], 'icon' => 'fa-users'],
                    ['label' => 'Total Order', 'value' => $stats['orders'], 'icon' => 'fa-receipt'],
                    ['label' => 'Promo Aktif', 'value' => $stats['promotions'], 'icon' => 'fa-percent'],
                ];
                ?>
                <?php foreach ($statCards as $card): ?>
                    <article class="admin-stat-card">
                        <div class="admin-stat-icon"><i class="fa-solid <?= e($card['icon']) ?>" aria-hidden="true"></i></div>
                        <p><?= e($card['label']) ?></p>
                        <strong><?= number_format($card['value'], 0, ',', '.') ?></strong>
                    </article>
                <?php endforeach; ?>
            </section>

            <section class="admin-panel">
                <div class="admin-section-heading">
                    <div>
                        <p class="admin-eyebrow">Aktivitas terbaru</p>
                        <h2>Pesanan Terbaru</h2>
                    </div>
                    <a class="admin-text-link" href="<?= e(app_url('pages/admin/users.php')) ?>">Lihat pengguna</a>
                </div>
                <?php if ($recentOrders === []): ?>
                    <div class="admin-empty-state">Belum ada pesanan yang masuk.</div>
                <?php else: ?>
                    <div class="admin-table-wrap">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Kode Pesanan</th>
                                    <th>Pelanggan</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order): ?>
                                    <tr>
                                        <td><?= e($order['order_code']) ?></td>
                                        <td><?= e($order['customer_name']) ?></td>
                                        <td>Rp <?= number_format((int) $order['total_amount'], 0, ',', '.') ?></td>
                                        <td><span class="admin-status active"><?= e(ucfirst($order['status'])) ?></span></td>
                                        <td><?= e(date('d/m/Y H:i', strtotime($order['created_at']))) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </section>
<?php require __DIR__ . '/../../components/admin/shell-end.php'; ?>
