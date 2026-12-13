<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$userProjTab = (string) ($_GET['proj_tab'] ?? 'active');
if (!in_array($userProjTab, ['active', 'draft'], true)) {
    $userProjTab = 'active';
}

$activeProfileId = isset($_GET['id'])
    ? (int) $_GET['id']
    : (isset($currentUser['id']) && isset($students[$currentUser['id']]) ? (int) $currentUser['id'] : 2);
$profile = $students[$activeProfileId] ?? $students[2];

if ($currentUser !== null && !isset($_GET['id'])) {
    $profile['full_name'] = $currentUser['full_name'];
    $profile['email'] = $currentUser['email'];
    $profile['college_code'] = $currentUser['college_code'];
    $profile['college_name'] = $currentUser['college_name'] ?? $profile['college_name'];
    $profile['xp_points'] = (int) $currentUser['xp_points'];
}

$studentTeams = array_values(array_filter($teamsStore, static function (array $t) use ($profile): bool {
    foreach ($t['members'] as $m) {
        if ((int) $m['id'] === (int) $profile['id']) return true;
    }
    return false;
}));

$pageTitle = $profile['full_name'] . ' — Portfolio';
$activeNav = 'user';

require __DIR__ . '/includes/header.php';
?>

<!-- DESKTOP USER PORTFOLIO (>= 768px) -->
<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
                <div class="d-flex align-items-center gap-4">
                    <div class="brand-mark flex-shrink-0" style="width: 82px; height: 82px; font-size: 2.1rem; border-radius: 50%;">
                        <?= h(strtoupper(substr($profile['full_name'], 0, 1))) ?>
                    </div>
                    <div>
                        <span class="solare-micro-kicker">Verified Innovator Portfolio</span>
                        <h1 class="solare-page-title mt-1 mb-1"><?= h($profile['full_name']) ?></h1>
                        <div class="small fw-semibold"><?= h($profile['college_name']) ?> &bull; <?= h($profile['faculty']) ?> &bull; <?= h(provinceName((int) $profile['province'])) ?></div>
                    </div>
                </div>
                <div class="solare-live-pill">
                    <span class="font-mono fw-bold fs-6"><?= (int) $profile['xp_points'] ?> XP</span>
                    <span class="text-muted">&bull;</span>
                    <span><?= count($profile['badges']) ?> Badges</span>
                    <span class="text-muted">&bull;</span>
                    <span><?= (int) $profile['availability_hours'] ?> hrs/wk</span>
                </div>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-4">
                <div class="ccn-card p-4 text-center">
                    <div class="solare-glow-panel p-3 mb-3">
                        <div class="solare-micro-kicker">Verified Standing</div>
                        <div class="stat-kpi"><?= (int) $profile['xp_points'] ?> XP</div>
                        <div class="small text-muted"><?= count($profile['badges']) ?> Verified Badges &bull; <?= h($profile['joined']) ?></div>
                    </div>
                    <p class="small text-muted text-start mb-3"><?= h($profile['bio']) ?></p>
                    <div class="d-flex flex-wrap gap-1 justify-content-center mb-3">
                        <?php foreach ($profile['skills'] as $sk): ?><span class="skill-chip"><?= h($sk) ?></span><?php endforeach; ?>
                    </div>
                    <?php if (!empty($profile['github_url'])): ?>
                        <a href="<?= h($profile['github_url']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="bi bi-github me-1"></i>GitHub Profile</a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="ccn-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-award-fill text-warning me-2"></i>Earned Achievement Badges</h2>
                    <div class="row g-3">
                        <?php foreach ($profile['badges'] as $b): ?>
                            <div class="col-md-6">
                                <div class="ccn-surface-subtle p-3 h-100">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <strong class="small"><?= h($b['name']) ?></strong>
                                        <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= h($b['tier']) ?> &bull; +<?= (int) $b['xp_reward'] ?> XP</span>
                                    </div>
                                    <div class="small text-muted"><?= h($b['reason']) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="ccn-card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="h5 fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Inter-College Projects</h2>
                        <a href="create.php" class="btn btn-sm btn-primary rounded-pill px-3">+ New Project</a>
                    </div>
                    <div class="d-flex flex-column gap-2">
                        <?php foreach ($studentTeams as $t):
                            $chName = $challengesStore[$t['challenge_id']]['title'] ?? 'Innovation Challenge';
                        ?>
                            <div class="ccn-surface-subtle p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-bold small"><?= h($t['project']['title']) ?></div>
                                    <div class="small text-muted"><?= h($chName) ?> &bull; <?= strtoupper(h($t['project']['status'] ?? 'active')) ?></div>
                                </div>
                                <a href="workspace.php?id=<?= (int) $t['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill">View</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MOBILE WIREFRAME USER PROFILE (< 768px) -->
<div class="mobile-view m-screen">
    <section class="wf-profile-top">
        <div class="wf-profile-av"><?= h(strtoupper(substr($profile['full_name'], 0, 1))) ?></div>
        <div class="flex-grow-1 min-w-0">
            <div class="d-flex align-items-start justify-content-between gap-2">
                <div>
                    <h1 class="h5 fw-bold mb-0"><?= h($profile['full_name']) ?></h1>
                    <div style="font-size: 0.74rem; font-weight: 600; color: var(--solare-golden-deep);">
                        <?= h($profile['joined']) ?> &bull; <?= h($profile['college_code']) ?>
                    </div>
                </div>
                <a href="register.php" class="m-circle-btn" style="width: 30px; height: 30px; font-size: 0.85rem;" aria-label="Edit Account">
                    <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>
            <div class="wf-profile-squares">
                <div class="wf-mini-sq"><strong><?= (int) $profile['xp_points'] ?></strong><span>XP</span></div>
                <div class="wf-mini-sq"><strong><?= count($profile['badges']) ?></strong><span>Badges</span></div>
                <div class="wf-mini-sq"><strong>6</strong><span>Colleges</span></div>
            </div>
        </div>
    </section>

    <section class="wf-bento">
        <div class="wf-bento-tall">
            <div>
                <span class="font-mono" style="font-size: 0.64rem; font-weight: 700; text-transform: uppercase; color: var(--solare-golden-deep);">Campus Standing</span>
                <div class="font-editorial fw-bold mt-1" style="font-size: 1.5rem; line-height: 1.05;"><?= (int) $profile['xp_points'] ?> XP</div>
            </div>
            <div>
                <div style="font-size: 0.73rem; font-weight: 600;"><?= h($profile['college_name']) ?></div>
                <div class="wf-card-desc mt-1" style="font-size: 0.68rem;"><?= h($profile['faculty']) ?></div>
            </div>
        </div>
        <div class="wf-bento-box">
            <span class="font-mono" style="font-size: 0.62rem; color: var(--solare-taupe); text-transform: uppercase;">Milestones</span>
            <div class="fw-bold" style="font-size: 1rem;">12 Completed</div>
            <div class="wf-card-desc" style="font-size: 0.68rem;">Active sprint streak</div>
        </div>
        <div class="wf-bento-box">
            <span class="font-mono" style="font-size: 0.62rem; color: var(--solare-taupe); text-transform: uppercase;">Province</span>
            <div class="fw-bold" style="font-size: 1rem;"><?= h(provinceName((int) $profile['province'])) ?></div>
            <div class="wf-card-desc" style="font-size: 0.68rem;"><?= (int) $profile['availability_hours'] ?> hrs / week</div>
        </div>
    </section>

    <section>
        <div class="wf-section-head"><span>Skills</span></div>
        <div class="wf-skills-grid">
            <?php foreach ($profile['skill_icons'] as $sk): ?>
                <div>
                    <div class="wf-skill-circle"><i class="bi <?= h($sk['icon']) ?>"></i></div>
                    <div class="wf-skill-lbl"><?= h($sk['label']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <section>
        <div class="wf-section-head">
            <span>Projects</span>
            <a href="create.php" style="font-size: 0.74rem; color: var(--solare-golden-deep); text-decoration: none; font-weight: 700;">+ New</a>
        </div>
        <div class="wf-projects-frame">
            <div class="wf-two-tabs">
                <a href="user.php?proj_tab=active" class="<?= $userProjTab === 'active' ? 'active' : '' ?>">Active Projects</a>
                <a href="user.php?proj_tab=draft" class="<?= $userProjTab === 'draft' ? 'active' : '' ?>">Drafts</a>
            </div>
            <?php
            $shownProjects = array_values(array_filter($teamsStore, static fn($t) => ($t['project']['status'] ?? 'active') === $userProjTab));
            foreach (array_slice($shownProjects, 0, 3) as $tm):
                $p = $tm['project'];
            ?>
                <a href="workspace.php?id=<?= (int) $tm['id'] ?>" class="wf-split-card">
                    <div class="wf-split-media tone-<?= h($p['tone'] ?? 'amber') ?>">
                        <i class="bi <?= h($p['icon'] ?? 'bi-folder2-open') ?> fs-4"></i>
                        <span class="font-mono" style="font-size: 0.64rem; font-weight: 700;"><?= (int) $p['progress_percent'] ?>%</span>
                    </div>
                    <div class="wf-split-body">
                        <div class="wf-card-name" style="font-size: 0.86rem;"><?= h($p['title']) ?></div>
                        <p class="wf-card-desc" style="font-size: 0.72rem;"><?= h(truncateText($p['abstract'], 65)) ?></p>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
