<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'endorse_project') {
    $tid = (int) ($_POST['team_id'] ?? 0);
    if (isset($teamsStore[$tid])) {
        $teamsStore[$tid]['project']['endorsements']++;
        setFlash('success', 'Endorsed "' . $teamsStore[$tid]['project']['title'] . '"!');
    }
    redirectTo('showcase.php');
}

$pageTitle = 'Student Project Showcase — Campus Connect Nepal';
$activeNav = 'showcase';

require __DIR__ . '/includes/header.php';
?>

<section class="solare-page-head">
    <div class="container position-relative z-2">
        <span class="solare-micro-kicker">Public Innovation Outcomes</span>
        <h1 class="solare-page-title mt-1 mb-2">Student Project <em class="solare-italic">Showcase</em></h1>
        <p class="solare-muted mb-0" style="max-width: 640px;">Verified cross-campus student prototypes, team deliverables, and peer-endorsed solutions built across Nepal.</p>
    </div>
</section>

<div class="container py-4 py-md-5">
    <div class="row g-4">
        <?php foreach ($teamsStore as $tm):
            $proj = $tm['project'];
            $campusCount = count(array_unique(array_column($tm['members'], 'college_code')));
        ?>
            <div class="col-md-6 col-lg-4">
                <article class="ccn-card ccn-card-hover p-4 h-100 d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="badge bg-primary-subtle text-primary rounded-pill"><?= h($proj['category']) ?></span>
                        <?php if (!empty($proj['best_score'])): ?>
                            <span class="badge bg-success text-white rounded-pill font-mono"><?= number_format((float) $proj['best_score'], 1) ?> &bull; <?= h($proj['best_grade']) ?></span>
                        <?php else: ?>
                            <span class="badge bg-info-subtle text-info rounded-pill"><?= strtoupper(h($proj['stage'])) ?></span>
                        <?php endif; ?>
                    </div>
                    <h2 class="h5 fw-bold mb-1"><?= h($proj['title']) ?></h2>
                    <div class="small text-muted mb-2"><?= h($tm['name']) ?> &bull; <?= $campusCount ?> partner campuses</div>
                    <p class="small text-muted flex-grow-1 mb-3"><?= h($proj['abstract']) ?></p>
                    <div class="d-flex flex-wrap gap-1 mb-3">
                        <?php foreach (array_slice(array_filter(array_map('trim', explode(',', (string) $proj['tech_stack']))), 0, 4) as $tech): ?>
                            <span class="skill-chip"><?= h($tech) ?></span>
                        <?php endforeach; ?>
                    </div>
                    <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                        <form method="POST" action="showcase.php">
                            <input type="hidden" name="action" value="endorse_project">
                            <input type="hidden" name="team_id" value="<?= (int) $tm['id'] ?>">
                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                <i class="bi bi-hand-thumbs-up-fill text-warning me-1"></i><?= (int) $proj['endorsements'] ?> Endorse
                            </button>
                        </form>
                        <a href="workspace.php?id=<?= (int) $tm['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">Inspect</a>
                    </div>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
