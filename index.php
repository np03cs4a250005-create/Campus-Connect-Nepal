<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$pageTitle = 'Campus Connect Nepal — Inter-College Innovation Platform';
$activeNav = 'home';

$homeTab = (string) ($_GET['tab'] ?? 'collab');
if (!in_array($homeTab, ['collab', 'project', 'program'], true)) {
    $homeTab = 'collab';
}

$featuredChallenges = array_slice($challengesStore, 0, 3);
$showcaseTeams = array_slice(
    array_filter($teamsStore, static fn($t) => ($t['project']['status'] ?? 'active') === 'active'),
    0,
    3
);
$topLeaderboard = array_slice($students, 0, 5);
$featuredColleges = array_slice($colleges, 0, 6);

require __DIR__ . '/includes/header.php';
?>

<!-- ======================== DESKTOP HOME (>= 768px) ======================== -->
<div class="desktop-view">
    <!-- 1. Solare Cosmic Sunrise Hero -->
    <section id="intro" class="solare-hero position-relative overflow-hidden">
        <div class="solare-cursor-glow" aria-hidden="true"></div>
        <div class="solare-sun-orbit" aria-hidden="true">
            <div class="solare-sun-core"></div>
            <div class="solare-sun-ring solare-sun-ring-1"></div>
            <div class="solare-sun-ring solare-sun-ring-2"></div>
        </div>

        <div class="container position-relative z-2 py-5">
            <div class="row justify-content-center text-center">
                <div class="col-xl-10">
                    <div class="solare-eyebrow-pill mb-4 solare-reveal">
                        <span class="pulse-dot"></span>
                        <span>Live Across <?= (int) $stats['colleges'] ?> Colleges &amp; <?= (int) $stats['provinces'] ?> Provinces of Nepal</span>
                    </div>

                    <h1 class="solare-hero-title mb-4 solare-reveal">
                        Turn Individual <em class="solare-italic solare-morph">Talent</em><br>
                        into Inter-College <em class="solare-italic solare-morph">Innovation</em>
                    </h1>

                    <p class="solare-hero-lead mx-auto mb-5 solare-reveal">
                        Campus Connect Nepal bridges the skills-to-opportunity gap across Nepal's universities.
                        Discover real-world challenges, form complementary <strong>inter-college teams</strong>,
                        build in structured workspaces, and showcase verified student prototypes.
                    </p>

                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-5 solare-reveal">
                        <a href="challenges.php" class="solare-btn solare-btn-primary">
                            <span class="solare-btn-label">Explore Challenges</span>
                            <span class="solare-btn-circle" aria-hidden="true">
                                <i class="bi bi-arrow-right solare-arrow-out"></i>
                                <i class="bi bi-arrow-right solare-arrow-in"></i>
                            </span>
                        </a>
                        <a href="teams.php" class="solare-btn solare-btn-ghost">
                            <span class="solare-btn-label">Browse Teams</span>
                            <span class="solare-btn-circle" aria-hidden="true">
                                <i class="bi bi-people solare-arrow-out"></i>
                                <i class="bi bi-arrow-right solare-arrow-in"></i>
                            </span>
                        </a>
                        <a href="create.php" class="solare-text-link px-3 py-2">
                            <span>Create Project</span>
                            <i class="bi bi-arrow-up-right ms-1"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="solare-kpi-strip mt-3 pt-4 solare-reveal">
                <div class="row g-4 align-items-center">
                    <div class="col-md-3">
                        <div class="solare-kpi-label">Partner Campuses</div>
                        <div class="solare-kpi-value"><?= (int) $stats['colleges'] ?>+</div>
                    </div>
                    <div class="col-md-3">
                        <div class="solare-kpi-label">Open Challenges</div>
                        <div class="solare-kpi-value"><?= (int) $stats['challenges'] ?></div>
                    </div>
                    <div class="col-md-3">
                        <div class="solare-kpi-label">National Reach</div>
                        <div class="solare-kpi-value"><?= (int) $stats['provinces'] ?> Provinces</div>
                    </div>
                    <div class="col-md-3 text-md-end">
                        <a href="#architecture" class="solare-scroll-cue text-decoration-none">
                            <span class="small text-uppercase fw-semibold">Scroll to discover</span>
                            <span class="solare-scroll-dot ms-2"><i class="bi bi-arrow-down"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Arched Sanctuary Portal -->
    <section id="architecture" class="solare-section-beige pt-5 pb-4">
        <div class="container">
            <div class="solare-arch-portal mx-auto solare-reveal">
                <div class="text-center mb-5 px-3">
                    <span class="solare-micro-kicker">Casa di Innovation &bull; Core Platform Pillars</span>
                    <h2 class="solare-section-title mt-2 mb-3">
                        A collaborative sanctuary<br>
                        built for <em class="solare-italic">inter-college teams</em>
                    </h2>
                    <p class="solare-muted mx-auto mb-0" style="max-width: 600px;">
                        Every interaction flows seamlessly across challenge discovery, cross-campus teamwork, and verified student project showcases.
                    </p>
                </div>

                <div class="solare-engine-list mx-auto">
                    <div class="solare-engine-row">
                        <div class="d-flex align-items-center gap-3">
                            <span class="solare-engine-badge"><i class="bi bi-lightning-charge"></i></span>
                            <div>
                                <div class="solare-engine-kicker">01 &bull; Discovery Layer</div>
                                <h3 class="solare-engine-name mb-0">Real-World Challenge Hub</h3>
                            </div>
                        </div>
                        <p class="solare-engine-desc mb-0">Browse curated industry and university problem statements across FinTech, EdTech, AgriTech, and HealthTech with category filters.</p>
                        <a href="challenges.php" class="solare-status-tag text-decoration-none"><span class="pulse-dot"></span> Explore</a>
                    </div>
                    <div class="solare-engine-row">
                        <div class="d-flex align-items-center gap-3">
                            <span class="solare-engine-badge solare-badge-amber"><i class="bi bi-people"></i></span>
                            <div>
                                <div class="solare-engine-kicker">02 &bull; Collaboration Layer</div>
                                <h3 class="solare-engine-name mb-0">Cross-Campus Teams &amp; Workspaces</h3>
                            </div>
                        </div>
                        <p class="solare-engine-desc mb-0">Form squads across Nepal's 7 provinces, manage team invitations, and organize deliverables on a shared milestone Kanban board.</p>
                        <a href="teams.php" class="solare-status-tag text-decoration-none">Open Teams <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                    <div class="solare-engine-row">
                        <div class="d-flex align-items-center gap-3">
                            <span class="solare-engine-badge solare-badge-dark"><i class="bi bi-trophy"></i></span>
                            <div>
                                <div class="solare-engine-kicker">03 &bull; Recognition Layer</div>
                                <h3 class="solare-engine-name mb-0">Showcase, Portfolios &amp; XP Merit</h3>
                            </div>
                        </div>
                        <p class="solare-engine-desc mb-0">Present student prototypes publicly, receive peer endorsements, collect achievement badges, and climb the national leaderboard.</p>
                        <a href="leaderboard.php" class="solare-status-tag text-decoration-none">Leaderboard <i class="bi bi-arrow-up-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Rounded Capsule Workflow -->
    <section id="workflow" class="solare-section-beige py-5">
        <div class="container">
            <div class="solare-capsule p-4 p-md-5 solare-reveal">
                <div class="row align-items-end mb-4 pb-3 border-bottom solare-hairline">
                    <div class="col-lg-7">
                        <span class="solare-micro-kicker">Main Application Workflow</span>
                        <h2 class="solare-section-title mt-1 mb-0">
                            Connect <span class="solare-dot-sep">&bull;</span> Team Up <span class="solare-dot-sep">&bull;</span> Challenge <span class="solare-dot-sep">&bull;</span> <em class="solare-italic">Create</em>
                        </h2>
                    </div>
                    <div class="col-lg-5 text-lg-end">
                        <span class="solare-muted small">Hover each phase to explore how teams move from campus profile to verified prototype</span>
                    </div>
                </div>

                <div class="solare-specimen-list">
                    <a href="register.php" class="solare-specimen-row text-decoration-none">
                        <div class="solare-specimen-index font-mono">01</div>
                        <div class="solare-specimen-title solare-morph">Connect Across Colleges</div>
                        <div class="solare-specimen-meta">Students across Tribhuvan, Kathmandu, Pokhara, Purbanchal &amp; British-affiliated campuses register verified skills.</div>
                        <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="teams.php" class="solare-specimen-row text-decoration-none">
                        <div class="solare-specimen-index font-mono">02</div>
                        <div class="solare-specimen-title solare-morph">Form Inter-College Teams</div>
                        <div class="solare-specimen-meta">Invite peers from different faculties and institutions to combine development, design, and domain expertise.</div>
                        <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="challenges.php" class="solare-specimen-row text-decoration-none">
                        <div class="solare-specimen-index font-mono">03</div>
                        <div class="solare-specimen-title solare-morph">Solve Real Challenges</div>
                        <div class="solare-specimen-meta">Tackle Idea Studio, CodeYatra 2.0, AgriTech &amp; FinTech briefs with live Kanban milestones and workspace tracking.</div>
                        <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                    <a href="showcase.php" class="solare-specimen-row text-decoration-none">
                        <div class="solare-specimen-index font-mono">04</div>
                        <div class="solare-specimen-title solare-morph">Showcase &amp; Earn Merit</div>
                        <div class="solare-specimen-meta">Publish prototypes to the public gallery, earn campus achievement badges, and grow your verified student portfolio.</div>
                        <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Interactive Manifesto Studio -->
    <section id="specimen" class="solare-section-beige py-4">
        <div class="container">
            <div class="solare-tester-card p-4 p-lg-5 solare-reveal">
                <div class="row g-4 align-items-center mb-4 pb-3 border-bottom solare-hairline">
                    <div class="col-lg-4">
                        <span class="solare-micro-kicker">Interactive Manifesto Studio</span>
                        <h2 class="h4 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Test Your Innovation Motto</h2>
                    </div>
                    <div class="col-lg-8">
                        <div class="row g-3 align-items-center">
                            <div class="col-sm-4">
                                <label for="solareSizeRange" class="solare-slider-label"><span>Scale</span><span id="solareSizeVal" class="font-mono">2.8rem</span></label>
                                <input type="range" class="form-range" id="solareSizeRange" min="18" max="58" value="44">
                            </div>
                            <div class="col-sm-4">
                                <label for="solareWeightRange" class="solare-slider-label"><span>Weight</span><span id="solareWeightVal" class="font-mono">360</span></label>
                                <input type="range" class="form-range" id="solareWeightRange" min="200" max="850" value="360">
                            </div>
                            <div class="col-sm-4">
                                <label for="solareSoftRange" class="solare-slider-label"><span>Intensity</span><span id="solareSoftVal" class="font-mono">55</span></label>
                                <input type="range" class="form-range" id="solareSoftRange" min="0" max="100" value="55">
                            </div>
                        </div>
                    </div>
                </div>
                <div id="solareSpecimenPreview" class="solare-tester-preview py-4 text-center" contenteditable="true" spellcheck="false">Bridging <?= (int) $stats['colleges'] ?> Nepal campuses &mdash; build what solo talent cannot.</div>
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top solare-hairline">
                    <div class="d-flex flex-wrap gap-2">
                        <button type="button" class="solare-chip-btn active" data-solare-preset="Bridging <?= (int) $stats['colleges'] ?> Nepal campuses — build what solo talent cannot." data-weight="360" data-soft="55">Editorial</button>
                        <button type="button" class="solare-chip-btn" data-solare-preset="Idea Studio • CodeYatra 2.0 • AgriTech • FinTech Nepal" data-weight="680" data-soft="100">Intense Showcase</button>
                        <button type="button" class="solare-chip-btn" data-solare-preset="Connect • Team Up • Challenge • Create Across 7 Provinces" data-weight="260" data-soft="10">Fine Technical</button>
                    </div>
                    <span class="small solare-muted"><i class="bi bi-pencil me-1"></i>Click the text above to type your own team pitch</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Active Innovation Challenges -->
    <section id="challenges" class="solare-section-beige py-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3 border-bottom solare-hairline solare-reveal">
                <div>
                    <span class="solare-micro-kicker">Real-World Problem Statements</span>
                    <h2 class="solare-section-title mt-1 mb-0">Active Innovation <em class="solare-italic">Challenges</em></h2>
                </div>
                <a href="challenges.php" class="solare-btn solare-btn-ghost solare-btn-sm">
                    <span class="solare-btn-label">View All Challenges</span>
                    <span class="solare-btn-circle" aria-hidden="true">
                        <i class="bi bi-arrow-right solare-arrow-out"></i>
                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                    </span>
                </a>
            </div>
            <div class="row g-4">
                <?php foreach ($featuredChallenges as $ch): ?>
                    <div class="col-md-6 col-lg-4 solare-reveal"><?php renderChallengeCard($ch); ?></div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 6. Featured Prototypes, Top Innovators & Partner Campuses -->
    <section id="showcase" class="solare-section-beige py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7 solare-reveal">
                    <div class="d-flex justify-content-between align-items-end mb-3 pb-2 border-bottom solare-hairline">
                        <div>
                            <span class="solare-micro-kicker">Verified Deliverables</span>
                            <h2 class="h3 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Featured Student Prototypes</h2>
                        </div>
                        <a href="showcase.php" class="solare-text-link small fw-semibold">Explore Showcase <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($showcaseTeams as $tm):
                            $proj = $tm['project'];
                            $campusCount = count(array_unique(array_column($tm['members'], 'college_code')));
                        ?>
                            <div class="ccn-card ccn-card-hover p-4">
                                <div class="d-flex justify-content-between align-items-start gap-3">
                                    <div>
                                        <span class="solare-tag-pill mb-2"><?= h($proj['category']) ?></span>
                                        <h3 class="h5 fw-bold mb-1" style="font-family: 'Fraunces', serif;">
                                            <a href="workspace.php?id=<?= (int) $tm['id'] ?>" class="text-decoration-none" style="color: var(--solare-ink);"><?= h($proj['title']) ?></a>
                                        </h3>
                                        <p class="small text-muted mb-2"><?= h($proj['abstract']) ?></p>
                                        <div class="small text-muted"><strong><?= h($tm['name']) ?></strong> &bull; <?= $campusCount ?> partner campuses</div>
                                    </div>
                                    <div class="text-end flex-shrink-0">
                                        <?php if (!empty($proj['best_score'])): ?>
                                            <div class="match-score-pill"><?= number_format((float) $proj['best_score'], 1) ?></div>
                                            <small class="fw-bold d-block mt-1" style="color: var(--solare-golden-deep);">Grade <?= h($proj['best_grade']) ?></small>
                                        <?php else: ?>
                                            <span class="solare-tag-pill"><?= (int) $proj['progress_percent'] ?>% Built</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="col-lg-5 solare-reveal">
                    <div class="d-flex justify-content-between align-items-end mb-3 pb-2 border-bottom solare-hairline">
                        <div>
                            <span class="solare-micro-kicker">Gamified Merit</span>
                            <h2 class="h3 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Top Innovators (XP)</h2>
                        </div>
                        <a href="leaderboard.php" class="solare-text-link small fw-semibold">Full Leaderboard <i class="bi bi-arrow-right"></i></a>
                    </div>
                    <div class="ccn-card p-3 p-md-4">
                        <?php $rank = 1; foreach ($topLeaderboard as $leader): ?>
                            <a href="user.php?id=<?= (int) $leader['id'] ?>" class="solare-leader-row text-decoration-none">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="solare-leader-rank font-mono">#<?= $rank++ ?></span>
                                    <div>
                                        <div class="solare-leader-name solare-morph"><?= h($leader['full_name']) ?></div>
                                        <div class="text-muted" style="font-size: 0.78rem;"><?= h($leader['college_code']) ?> &bull; <?= (int) $leader['badge_count'] ?> badges</div>
                                    </div>
                                </div>
                                <span class="solare-xp-pill font-mono"><?= (int) $leader['xp_points'] ?> XP</span>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="mt-5 pt-4 border-top solare-hairline solare-reveal">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <span class="solare-micro-kicker mb-0">Featured Partner Campuses</span>
                    <span class="small solare-muted">Inter-college collaboration across Nepal</span>
                </div>
                <div class="row g-3">
                    <?php foreach ($featuredColleges as $col): ?>
                        <div class="col-md-4 col-lg-2">
                            <div class="solare-campus-tile h-100">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold font-mono small" style="color: var(--solare-golden-deep);"><?= h($col['short_code']) ?></span>
                                    <span class="small text-muted">P<?= (int) $col['province'] ?></span>
                                </div>
                                <div class="small fw-semibold text-truncate" title="<?= h($col['name']) ?>"><?= h($col['name']) ?></div>
                                <div class="text-muted mt-1" style="font-size: 0.74rem;"><?= (int) $col['student_count'] ?> builders &bull; <?= (int) $col['total_college_xp'] ?> XP</div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. Closing Sunrise Banner -->
    <section class="solare-closing-cta py-5">
        <div class="container py-lg-5 text-center solare-reveal">
            <span class="solare-micro-kicker">Start Creating With Bridge X</span>
            <h2 class="solare-closing-title mt-2 mb-4">Build together across <em class="solare-italic">every campus</em></h2>
            <div class="d-flex flex-wrap justify-content-center gap-3">
                <a href="<?= $currentUser !== null ? 'teams.php' : 'register.php' ?>" class="solare-btn solare-btn-dark">
                    <span class="solare-btn-label"><?= $currentUser !== null ? 'Go to My Teams' : 'Join Campus Connect' ?></span>
                    <span class="solare-btn-circle" aria-hidden="true">
                        <i class="bi bi-arrow-right solare-arrow-out"></i>
                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                    </span>
                </a>
                <a href="showcase.php" class="solare-btn solare-btn-ghost">
                    <span class="solare-btn-label">View Prototypes</span>
                    <span class="solare-btn-circle" aria-hidden="true">
                        <i class="bi bi-stars solare-arrow-out"></i>
                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                    </span>
                </a>
            </div>
        </div>
    </section>
</div>

<!-- ======================== MOBILE WIREFRAME HOME (< 768px) ======================== -->
<div class="mobile-view m-screen">
    <section class="wf-hero-box">
        <div class="wf-hero-orb" aria-hidden="true"></div>
        <div class="solare-eyebrow-pill" style="padding: 4px 10px; font-size: 0.66rem; width: fit-content;">
            <span class="pulse-dot" style="width:7px;height:7px;"></span>
            <span><?= (int) $stats['colleges'] ?> Colleges &bull; <?= (int) $stats['provinces'] ?> Provinces</span>
        </div>
        <div class="position-relative z-2">
            <h1 style="font-size: 1.48rem; line-height: 1.12; margin: 10px 0 6px;">
                Turn Talent into <em class="solare-italic">Inter-College</em> Innovation
            </h1>
            <p style="font-size: 0.78rem; margin: 0; opacity: 0.88;">
                Connect across campuses, solve challenges, and build prototypes together.
            </p>
        </div>
    </section>

    <div class="wf-section-head">
        <span>Ongoing</span>
        <span class="font-mono" style="font-size: 0.68rem; color: var(--solare-taupe);"><?= ucfirst($homeTab) ?></span>
    </div>

    <div class="wf-pill-tabs" role="tablist">
        <a href="index.php?tab=collab" class="wf-pill-tab <?= $homeTab === 'collab' ? 'active' : '' ?>">Collab</a>
        <a href="index.php?tab=project" class="wf-pill-tab <?= $homeTab === 'project' ? 'active' : '' ?>">Project</a>
        <a href="index.php?tab=program" class="wf-pill-tab <?= $homeTab === 'program' ? 'active' : '' ?>">Program</a>
    </div>

    <?php if ($homeTab === 'collab'): ?>
        <?php foreach (array_slice($students, 0, 4) as $st): ?>
            <article class="wf-circle-card">
                <div class="wf-av-lg"><?= h($st['initials']) ?></div>
                <div class="flex-grow-1 min-w-0">
                    <div class="wf-card-name"><?= h($st['full_name']) ?></div>
                    <p class="wf-card-desc"><?= h($st['college_code']) ?> &bull; <?= h($st['faculty']) ?></p>
                </div>
                <a href="user.php?id=<?= (int) $st['id'] ?>" class="m-circle-btn" style="width: 32px; height: 32px;">
                    <i class="bi bi-arrow-right"></i>
                </a>
            </article>
        <?php endforeach; ?>

    <?php elseif ($homeTab === 'project'): ?>
        <?php foreach ($teamsStore as $tm): if (($tm['project']['status'] ?? 'active') !== 'active') continue;
            $p = $tm['project'];
        ?>
            <a href="workspace.php?id=<?= (int) $tm['id'] ?>" class="wf-split-card">
                <div class="wf-split-media tone-<?= h($p['tone'] ?? 'amber') ?>">
                    <i class="bi <?= h($p['icon'] ?? 'bi-folder2-open') ?> fs-3"></i>
                    <span class="font-mono" style="font-size: 0.66rem; font-weight: 700;"><?= (int) $p['progress_percent'] ?>%</span>
                </div>
                <div class="wf-split-body">
                    <span class="font-mono" style="font-size: 0.64rem; color: var(--solare-golden-deep); font-weight: 700;"><?= h($p['category']) ?></span>
                    <div class="wf-card-name mt-1"><?= h($p['title']) ?></div>
                    <p class="wf-card-desc"><?= h(truncateText($p['abstract'], 74)) ?></p>
                </div>
            </a>
        <?php endforeach; ?>

    <?php else: ?>
        <?php foreach ($defaultPrograms as $prog): ?>
            <a href="<?= h($prog['link']) ?>" class="wf-program-card">
                <div class="wf-program-banner tone-<?= h($prog['tone']) ?>">
                    <span class="wf-mini-tag"><?= h($prog['tag']) ?></span>
                    <div class="d-flex align-items-center justify-content-between">
                        <span style="font-family: 'Fraunces', serif; font-size: 1rem; font-weight: 600;">Bridge X Track</span>
                        <i class="bi <?= h($prog['icon']) ?> fs-3"></i>
                    </div>
                </div>
                <div class="wf-program-body">
                    <div class="wf-card-name"><?= h($prog['name']) ?></div>
                    <p class="wf-card-desc"><?= h($prog['description']) ?></p>
                </div>
            </a>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
