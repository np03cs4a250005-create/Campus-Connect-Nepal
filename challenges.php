<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$activeNav = 'challenges';

// Single Challenge Detail View when ?id=... is provided
if (isset($_GET['id'])) {
    $chId = (int) $_GET['id'];
    $challenge = $challengesStore[$chId] ?? reset($challengesStore);
    $reqSkills = array_filter(array_map('trim', explode(',', (string) $challenge['required_skills'])));
    $participatingTeams = array_values(array_filter($teamsStore, static fn($t) => (int) $t['challenge_id'] === (int) $challenge['id']));
    $pageTitle = $challenge['short_title'] . ' — Campus Connect Nepal';

    require __DIR__ . '/includes/header.php';
    ?>
    <section class="solare-page-head">
        <div class="container position-relative z-2">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb small mb-0">
                    <li class="breadcrumb-item"><a href="challenges.php">Challenges</a></li>
                    <li class="breadcrumb-item active"><?= h($challenge['short_title']) ?></li>
                </ol>
            </nav>
            <div class="d-flex flex-wrap gap-2 mb-3">
                <span class="solare-tag-pill"><?= h($challenge['category']) ?></span>
                <span class="solare-live-pill py-1 px-3 font-mono" style="font-size: 0.74rem;"><?= h($challenge['track']) ?></span>
                <span class="solare-live-pill py-1 px-3" style="font-size: 0.74rem;"><?= h($challenge['difficulty']) ?></span>
            </div>
            <h1 class="solare-page-title mb-2"><?= h($challenge['title']) ?></h1>
            <p class="solare-muted mb-0">Hosted by <strong><?= h($challenge['organization_name']) ?></strong> &bull; Deadline: <strong><?= h($challenge['deadline']) ?></strong></p>
        </div>
    </section>

    <div class="container py-4 py-md-5">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="ccn-card p-4 p-md-5">
                    <div class="solare-glow-panel p-3 p-md-4 mb-4">
                        <div class="solare-micro-kicker mb-2">Recommended Skills</div>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($reqSkills as $sk): ?><span class="skill-chip"><?= h($sk) ?></span><?php endforeach; ?>
                        </div>
                    </div>
                    <h2 class="h4 fw-bold mb-3">Problem Statement &amp; Expectations</h2>
                    <div class="text-muted mb-4" style="white-space: pre-line; line-height: 1.7;"><?= h($challenge['description']) ?></div>
                    <div class="d-flex flex-wrap gap-2 pt-3 border-top solare-hairline">
                        <a href="create.php" class="btn btn-primary rounded-pill px-4">Start Project for This Challenge</a>
                        <a href="challenges.php" class="btn btn-outline-secondary rounded-pill px-3">Back to Challenges</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ccn-card p-4 mb-4">
                    <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Challenge Summary</h2>
                    <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li class="d-flex justify-content-between"><span>Prize / Grant:</span><strong class="text-success"><?= h($challenge['prize_pool']) ?></strong></li>
                        <li class="d-flex justify-content-between"><span>Max Team Size:</span><strong><?= (int) $challenge['max_team_size'] ?> students</strong></li>
                        <li class="d-flex justify-content-between"><span>Organizer:</span><strong><?= h($challenge['organizer_name']) ?></strong></li>
                        <li class="d-flex justify-content-between"><span>Active Teams:</span><strong><?= count($participatingTeams) ?></strong></li>
                    </ul>
                </div>
                <div class="ccn-card p-4">
                    <h2 class="h6 fw-bold mb-3">Participating Teams</h2>
                    <?php if (empty($participatingTeams)): ?>
                        <p class="small text-muted mb-0">No teams yet &mdash; be the first inter-college team!</p>
                    <?php else: ?>
                        <div class="d-flex flex-column gap-2">
                            <?php foreach ($participatingTeams as $t): ?>
                                <div class="ccn-surface-subtle p-3">
                                    <strong class="small d-block"><?= h($t['name']) ?></strong>
                                    <a href="workspace.php?id=<?= (int) $t['id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill mt-2 w-100">Open Workspace</a>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    require __DIR__ . '/includes/footer.php';
    exit;
}

// Challenges Directory (Desktop 3-Col + Mobile Wireframe 2-Col)
$pageTitle = 'Innovation Challenges — Campus Connect Nepal';

$q = trim((string) ($_GET['q'] ?? ''));
$cat = (string) ($_GET['category'] ?? '');
$diff = (string) ($_GET['difficulty'] ?? '');
$track = (string) ($_GET['track'] ?? '');
$mFilter = (string) ($_GET['mfilter'] ?? 'All');

$categories = array_values(array_unique(array_column($challengesStore, 'category')));
sort($categories);

$filtered = array_values(array_filter($challengesStore, static function (array $ch) use ($q, $cat, $diff, $track, $mFilter): bool {
    if ($cat !== '' && $ch['category'] !== $cat) return false;
    if ($diff !== '' && $ch['difficulty'] !== $diff) return false;
    if ($track !== '' && $ch['track'] !== $track) return false;
    if ($mFilter !== 'All' && ($ch['wf_filter'] ?? '') !== $mFilter) return false;
    if ($q !== '') {
        $haystack = strtolower($ch['title'] . ' ' . $ch['organization_name'] . ' ' . $ch['required_skills'] . ' ' . $ch['summary']);
        if (!str_contains($haystack, strtolower($q))) return false;
    }
    return true;
}));

$perPage = 6;
$totalItems = count($filtered);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$curPage = max(1, min($totalPages, (int) ($_GET['p'] ?? 1)));
$pagedItems = array_slice($filtered, ($curPage - 1) * $perPage, $perPage);

require __DIR__ . '/includes/header.php';
?>

<!-- DESKTOP CHALLENGES (>= 768px) -->
<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                <div>
                    <span class="solare-micro-kicker">Connect &amp; Solve &bull; Real-World Briefs</span>
                    <h1 class="solare-page-title mt-1 mb-2">Real-World Innovation <em class="solare-italic">Challenges</em></h1>
                    <p class="solare-muted mb-0" style="max-width: 640px;">Search, filter &amp; explore active innovation problem statements across Nepal's colleges and industry partners.</p>
                </div>
                <a href="teams.php" class="solare-btn solare-btn-primary">
                    <span class="solare-btn-label">Form a Team</span>
                    <span class="solare-btn-circle" aria-hidden="true">
                        <i class="bi bi-plus-lg solare-arrow-out"></i>
                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>

    <div class="container py-5">
        <div class="ccn-card p-3 p-md-4 mb-4">
            <form class="row g-3 align-items-end" method="GET" action="challenges.php">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold" for="filterQ">Search Challenges</label>
                    <div class="input-group">
                        <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                        <input id="filterQ" name="q" type="search" class="form-control" value="<?= h($q) ?>" placeholder="Skill, title, organization...">
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold" for="filterCat">Category</label>
                    <select id="filterCat" name="category" class="form-select">
                        <option value="">All Categories</option>
                        <?php foreach ($categories as $c): ?>
                            <option value="<?= h($c) ?>" <?= $cat === $c ? 'selected' : '' ?>><?= h($c) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold" for="filterDiff">Difficulty</label>
                    <select id="filterDiff" name="difficulty" class="form-select">
                        <option value="">Any Level</option>
                        <?php foreach (['Beginner', 'Intermediate', 'Advanced'] as $d): ?>
                            <option value="<?= $d ?>" <?= $diff === $d ? 'selected' : '' ?>><?= $d ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold" for="filterTrack">Challenge Track</label>
                    <select id="filterTrack" name="track" class="form-select">
                        <option value="">All Tracks</option>
                        <option value="HACKATHON" <?= $track === 'HACKATHON' ? 'selected' : '' ?>>HACKATHON</option>
                        <option value="RESEARCH" <?= $track === 'RESEARCH' ? 'selected' : '' ?>>RESEARCH</option>
                        <option value="SOCIAL_IMPACT" <?= $track === 'SOCIAL_IMPACT' ? 'selected' : '' ?>>SOCIAL_IMPACT</option>
                    </select>
                </div>
                <div class="col-md-1 d-grid">
                    <button type="submit" class="btn btn-primary rounded-pill">Go</button>
                </div>
            </form>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3 small text-muted">
            <span>Showing <?= count($pagedItems) ?> of <?= $totalItems ?> active challenges</span>
            <span class="font-mono">Page <?= $curPage ?> / <?= $totalPages ?></span>
        </div>

        <div class="row g-4">
            <?php if (empty($pagedItems)): ?>
                <div class="col-12"><div class="ccn-card p-5 text-center text-muted">No challenges matched your filter. <a href="challenges.php">Reset</a>.</div></div>
            <?php else: ?>
                <?php foreach ($pagedItems as $ch): ?>
                    <div class="col-md-6 col-lg-4"><?php renderChallengeCard($ch); ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="mt-4 d-flex justify-content-center" aria-label="Challenges pagination">
                <ul class="pagination">
                    <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                        <li class="page-item <?= $p === $curPage ? 'active' : '' ?>">
                            <a class="page-link" href="challenges.php?p=<?= $p ?>&amp;q=<?= urlencode($q) ?>&amp;category=<?= urlencode($cat) ?>&amp;difficulty=<?= urlencode($diff) ?>&amp;track=<?= urlencode($track) ?>"><?= $p ?></a>
                        </li>
                    <?php endfor; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
</div>

<!-- MOBILE WIREFRAME CHALLENGE (< 768px) -->
<div class="mobile-view m-screen">
    <form method="GET" action="challenges.php" class="wf-search-bar">
        <input type="hidden" name="mfilter" value="<?= h($mFilter) ?>">
        <input type="search" name="q" value="<?= h($q) ?>" placeholder="Search challenges..." aria-label="Search challenges">
        <button type="submit" class="wf-search-btn" aria-label="Search"><i class="bi bi-search"></i></button>
    </form>

    <div class="wf-pill-tabs">
        <?php foreach (['All', 'Hackathon', 'Social Impact'] as $opt): ?>
            <a href="challenges.php?mfilter=<?= urlencode($opt) ?>&amp;q=<?= urlencode($q) ?>"
               class="wf-pill-tab <?= $mFilter === $opt ? 'active' : '' ?>"><?= h($opt) ?></a>
        <?php endforeach; ?>
    </div>

    <div class="wf-challenge-grid">
        <?php foreach ($filtered as $ch): ?>
            <a href="challenges.php?id=<?= (int) $ch['id'] ?>" class="wf-challenge-card">
                <div class="wf-challenge-thumb tone-<?= h($ch['tone']) ?>">
                    <span class="wf-mini-tag"><?= h($ch['wf_filter']) ?></span>
                    <div class="d-flex justify-content-between align-items-end">
                        <span style="font-size: 0.68rem; font-weight: 700;"><?= h($ch['short_prize']) ?></span>
                        <i class="bi <?= h($ch['icon']) ?> fs-4"></i>
                    </div>
                </div>
                <div class="wf-challenge-body">
                    <div class="wf-card-name" style="font-size: 0.84rem;"><?= h($ch['short_title']) ?></div>
                    <p class="wf-card-desc" style="font-size: 0.71rem;"><?= h(truncateText($ch['summary'], 62)) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
