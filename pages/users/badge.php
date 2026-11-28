<?php

require_once __DIR__ . '/../../config/app.php';
require_once __DIR__ . '/../../middleware/auth.php';
require_once __DIR__ . '/../../middleware/security-headers.php';
require_once __DIR__ . '/../../repositories/settings-repository.php';
require_once __DIR__ . '/../../repositories/badge-repository.php';

requireAuth();

$authUser = getAuthUser();
$settings = getSettings();
$currentPage = 'badge';
$experiencePoints = getUserExperiencePoints((int) $authUser['id']);
$levels = [
    [
        'level' => 1,
        'required_xp' => 0,
    ],
    [
        'level' => 2,
        'required_xp' => 500,
        'benefit' => 'Cashback Rp5.000',
    ],
    [
        'level' => 3,
        'required_xp' => 1000,
        'benefit' => 'Diskon 5%',
    ],
    [
        'level' => 4,
        'required_xp' => 2000,
        'benefit' => 'Gratis ongkir',
    ],
];

$currentLevelIndex = 0;
foreach ($levels as $index => $level) {
    if ($experiencePoints >= $level['required_xp']) {
        $currentLevelIndex = $index;
    }
}

$currentLevel = $levels[$currentLevelIndex];
$nextLevel = $levels[$currentLevelIndex + 1] ?? null;
$progressStart = $currentLevel['required_xp'];
$progressEnd = $nextLevel['required_xp'] ?? $progressStart;
$progressPoints = $nextLevel === null
    ? 0
    : $experiencePoints - $progressStart;
$progressPercent = $nextLevel === null
    ? 100
    : min(100, (int) floor(($progressPoints / ($progressEnd - $progressStart)) * 100));
$progressTarget = $nextLevel['required_xp'] ?? $currentLevel['required_xp'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Badge &amp; Level - RasaSpot</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="<?= e(app_url('styles/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/components/sidebar.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/pages/badge.css')) ?>">
    <link rel="stylesheet" href="<?= e(app_url('styles/themes.css')) ?>">
</head>
<body data-theme="<?= e($settings['theme']) ?>">
    <div class="app-container">
        <div class="main-layout">
            <?php require __DIR__ . '/../../components/sidebar.php'; ?>

            <main class="badge-content">
                <h1 class="badge-title">Badge</h1>

                <section class="level-progress-card" aria-label="Progress level saat ini">
                    <div class="level-progress-icon" aria-hidden="true">
                        <i class="fa-solid fa-star"></i>
                    </div>
                    <div class="level-progress-details">
                        <div class="level-progress-heading">
                            <div>
                                <h2>Level <?= e((string) $currentLevel['level']) ?></h2>
                                <p class="xp-count"><?= e((string) $experiencePoints) ?>/<?= e((string) $progressTarget) ?></p>
                            </div>
                            <span class="next-level-label"><?= $nextLevel === null ? 'Level Maks' : 'Level ' . e((string) $nextLevel['level']) ?></span>
                        </div>
                        <div
                            class="xp-progress-track"
                            role="progressbar"
                            aria-label="Progress menuju level berikutnya"
                            aria-valuemin="0"
                            aria-valuemax="<?= e((string) ($nextLevel['required_xp'] ?? $currentLevel['required_xp'])) ?>"
                            aria-valuenow="<?= e((string) min($experiencePoints, $nextLevel['required_xp'] ?? $currentLevel['required_xp'])) ?>"
                        >
                            <span class="xp-progress-fill" style="width: <?= e((string) $progressPercent) ?>%"></span>
                        </div>
                    </div>
                </section>

                <section class="badge-level-section" aria-label="Level badge">
                    <div class="badge-level-grid">
                        <?php foreach (array_slice($levels, 1) as $level): ?>
                            <article class="badge-level-card" data-level="<?= e((string) $level['level']) ?>">
                                <div class="badge-level-icon" aria-hidden="true">
                                    <i class="fa-solid fa-star"></i>
                                </div>
                                <span>Level <?= e((string) $level['level']) ?></span>
                            </article>
                        <?php endforeach; ?>
                    </div>
                </section>

                <section class="badge-benefits" aria-labelledby="badge-benefits-heading">
                    <h2 id="badge-benefits-heading">Benefits</h2>
                    <ul>
                        <?php foreach (array_slice($levels, 1) as $level): ?>
                            <li><?= e($level['benefit']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </section>

                <section class="badge-rewards" aria-labelledby="badge-rewards-heading">
                    <h2 id="badge-rewards-heading">Hadiah</h2>
                    <div class="reward-card">
                        <span>Discount 50% and cashback 5% untuk 100 ribu pembelian</span>
                        <span class="reward-claim">Klaim</span>
                    </div>
                    <div class="reward-card">
                        <span>Discount 50% and cashback 5% untuk 200 ribu pembelian</span>
                        <span class="reward-claim">Klaim</span>
                    </div>
                </section>
            </main>
        </div>
    </div>
</body>
</html>
