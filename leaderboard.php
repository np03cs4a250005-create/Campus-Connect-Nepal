<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Nepal Inter-College Leaderboard — Campus Connect Nepal';
$activeNav = 'leaderboard';

$sortedColleges = $colleges;
usort($sortedColleges, static fn($a, $b) => $b['total_college_xp'] <=> $a['total_college_xp']);

require __DIR__ . '/includes/header.php';
?>

<section class="solare-page-head">
    <div class="container position-relative z-2">
        <span class="solare-micro-kicker">Gamified Innovation Progress</span>
        <h1 class="solare-page-title mt-1 mb-2">Nepal Inter-College <em class="solare-italic">Leaderboard</em></h1>
        <p class="solare-muted mb-0" style="max-width: 660px;">National student innovator rankings, partner campus collaboration standings, and community achievement badges.</p>
    </div>
</section>

<div class="container py-4 py-md-5">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="ccn-card p-4">
                <h2 class="h5 fw-bold mb-3">Top Student Innovators</h2>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                        <tr><th>Rank</th><th>Student</th><th>Institution</th><th>Province</th><th>Badges</th><th>XP</th></tr>
                        </thead>
                        <tbody>
                        <?php $r = 1; foreach ($students as $l): ?>
                            <tr>
                                <td class="font-mono fw-bold">#<?= $r++ ?></td>
                                <td>
                                    <a href="user.php?id=<?= (int) $l['id'] ?>" class="fw-semibold text-decoration-none" style="color: var(--ccn-text);"><?= h($l['full_name']) ?></a>
                                    <div class="text-muted" style="font-size: 0.76rem;"><?= h($l['faculty']) ?></div>
                                </td>
                                <td><span class="skill-chip"><?= h($l['college_code']) ?></span></td>
                                <td class="small text-muted"><?= h(provinceName((int) $l['province'])) ?></td>
                                <td class="font-mono"><?= (int) $l['badge_count'] ?></td>
                                <td class="font-mono fw-bold text-primary"><?= (int) $l['xp_points'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="ccn-card p-4 mb-4">
                <h2 class="h5 fw-bold mb-3">Partner Campuses</h2>
                <div class="d-flex flex-column gap-2">
                    <?php foreach (array_slice($sortedColleges, 0, 8) as $cs): ?>
                        <div class="ccn-surface-subtle p-2 px-3 d-flex justify-content-between align-items-center small">
                            <div><strong><?= h($cs['short_code']) ?></strong> <span class="text-muted ms-1">P<?= (int) $cs['province'] ?></span></div>
                            <span class="font-mono text-primary fw-bold"><?= (int) $cs['total_college_xp'] ?> XP</span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="ccn-card p-4">
                <h2 class="h5 fw-bold mb-3">Achievement Badges</h2>
                <div class="d-flex flex-column gap-2">
                    <?php foreach ($badgesCatalog as $b): ?>
                        <div class="ccn-surface-subtle p-2 px-3 small">
                            <div class="d-flex justify-content-between">
                                <strong><?= h($b['name']) ?></strong>
                                <span class="badge bg-warning-subtle text-warning-emphasis">+<?= (int) $b['xp_reward'] ?> XP</span>
                            </div>
                            <div class="text-muted" style="font-size: 0.76rem;"><?= h($b['description']) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
