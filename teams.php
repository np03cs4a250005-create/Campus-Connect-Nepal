<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'toggle_connect') {
        $sid = (int) ($_POST['student_id'] ?? 0);
        $returnTo = (string) ($_POST['return_to'] ?? 'teams.php');
        if ($sid > 0 && isset($students[$sid])) {
            $connectedIds[$sid] = empty($connectedIds[$sid]);
            setFlash('success', !empty($connectedIds[$sid])
                ? 'Connection request sent to ' . $students[$sid]['full_name'] . '!'
                : 'Removed connection with ' . $students[$sid]['full_name'] . '.');
        }
        redirectTo($returnTo);
    }

    if ($action === 'respond_invite') {
        $invId = (int) ($_POST['invitation_id'] ?? 0);
        $decision = (string) ($_POST['decision'] ?? '');
        if (isset($invitationsStore[$invId]) && in_array($decision, ['accepted', 'declined'], true)) {
            $invitationsStore[$invId]['status'] = $decision;
            if ($decision === 'accepted' && $currentUser !== null) {
                $_SESSION['ccn_user']['xp_points'] = (int) $_SESSION['ccn_user']['xp_points'] + 40;
            }
            setFlash(
                $decision === 'accepted' ? 'success' : 'secondary',
                $decision === 'accepted'
                    ? 'Invitation accepted! You joined ' . $invitationsStore[$invId]['team_name'] . ' (+40 XP).'
                    : 'Invitation declined.'
            );
        }
        redirectTo('teams.php');
    }

    if ($action === 'create_team') {
        $challengeId = (int) ($_POST['challenge_id'] ?? 1);
        $teamName = trim((string) ($_POST['name'] ?? ''));
        $projectTitle = trim((string) ($_POST['project_title'] ?? ''));
        $projectAbstract = trim((string) ($_POST['project_abstract'] ?? ''));
        $neededSkills = trim((string) ($_POST['needed_skills'] ?? 'PHP, UI/UX Design, MySQL'));
        $maxMembers = max(2, min(6, (int) ($_POST['max_members'] ?? 4)));

        if ($teamName !== '' && $projectTitle !== '') {
            $newId = max(array_keys($teamsStore)) + 1;
            $leaderName = $currentUser['full_name'] ?? 'Aarav Shrestha';
            $leaderCollege = $currentUser['college_code'] ?? 'HCK';
            $category = $challengesStore[$challengeId]['category'] ?? 'EdTech';
            $teamsStore[$newId] = [
                'id' => $newId,
                'challenge_id' => $challengeId,
                'name' => $teamName,
                'tagline' => $projectAbstract !== '' ? $projectAbstract : 'New inter-college innovation squad',
                'needed_skills' => $neededSkills,
                'max_members' => $maxMembers,
                'members' => [
                    ['id' => $currentUser['id'] ?? 2, 'full_name' => $leaderName, 'college_code' => $leaderCollege, 'role' => 'Team Lead'],
                ],
                'project' => [
                    'id' => $newId,
                    'title' => $projectTitle,
                    'abstract' => $projectAbstract !== '' ? $projectAbstract : 'Inter-college project workspace created for ' . $teamName . '.',
                    'category' => $category,
                    'tech_stack' => $neededSkills !== '' ? $neededSkills : 'PHP, Bootstrap 5, MySQL',
                    'stage' => 'ideation',
                    'status' => 'active',
                    'progress_percent' => 25,
                    'best_score' => null,
                    'best_grade' => null,
                    'endorsements' => 1,
                    'icon' => 'bi-folder2-open',
                    'tone' => 'amber',
                    'milestones' => [
                        ['id' => $newId * 10 + 1, 'title' => 'Problem Discovery & Wireframes', 'description' => 'Align cross-campus requirements and initial UI/UX layout.', 'weight_points' => 30, 'status' => 'todo'],
                        ['id' => $newId * 10 + 2, 'title' => 'Core Prototype Implementation', 'description' => 'Build key interactive flows and relational data models.', 'weight_points' => 40, 'status' => 'todo'],
                        ['id' => $newId * 10 + 3, 'title' => 'Campus Demo & Showcase Prep', 'description' => 'Finalize documentation and publish in Student Showcase.', 'weight_points' => 30, 'status' => 'todo'],
                    ],
                    'comments' => [],
                ],
            ];
            setFlash('success', 'Team "' . $teamName . '" created with starter workspace!');
            redirectTo('workspace.php?id=' . $newId);
        }
        setFlash('warning', 'Please enter a team name and prototype title.');
        redirectTo('teams.php');
    }
}

$pageTitle = 'Teams & Collaborators — Campus Connect Nepal';
$activeNav = 'teams';

$qCollab = trim((string) ($_GET['q'] ?? ''));
$grp = (string) ($_GET['grp'] ?? 'All');
$filteredStudents = array_values(array_filter($students, static function (array $s) use ($qCollab, $grp): bool {
    if ($grp !== 'All' && ($s['group'] ?? '') !== $grp) return false;
    if ($qCollab !== '') {
        $hay = strtolower($s['full_name'] . ' ' . $s['college_name'] . ' ' . $s['college_code'] . ' ' . $s['faculty']);
        if (!str_contains($hay, strtolower($qCollab))) return false;
    }
    return true;
}));

require __DIR__ . '/includes/header.php';
?>

<!-- DESKTOP TEAMS & INVITATIONS (>= 768px) -->
<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2">
            <span class="solare-micro-kicker">Inter-College Collaboration</span>
            <h1 class="solare-page-title mt-1 mb-2">My Teams &amp; <em class="solare-italic">Invitations</em></h1>
            <p class="solare-muted mb-0" style="max-width: 640px;">Form cross-campus squads, respond to peer invitations, and enter your shared project workspace.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="ccn-card p-4 mb-4">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-envelope-paper me-2 text-primary"></i>Team Invitations Inbox</h2>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($invitationsStore as $inv): ?>
                            <div class="ccn-surface-subtle p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div>
                                        <span class="badge bg-primary-subtle text-primary rounded-pill mb-1"><?= h($inv['challenge_title']) ?></span>
                                        <h3 class="h6 fw-bold mb-1"><?= h($inv['team_name']) ?></h3>
                                        <div class="small text-muted mb-1">Invited by <strong><?= h($inv['sender_name']) ?></strong> (<?= h($inv['sender_college']) ?>)</div>
                                    </div>
                                    <span class="solare-tag-pill"><?= h($inv['role_tag']) ?></span>
                                </div>
                                <p class="small text-muted mb-2"><?= h($inv['message']) ?></p>
                                <div class="d-flex gap-2">
                                    <?php if ($inv['status'] === 'pending'): ?>
                                        <form method="POST" action="teams.php">
                                            <input type="hidden" name="action" value="respond_invite">
                                            <input type="hidden" name="invitation_id" value="<?= (int) $inv['id'] ?>">
                                            <input type="hidden" name="decision" value="accepted">
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3"><i class="bi bi-check-lg me-1"></i>Accept &amp; Join (+40 XP)</button>
                                        </form>
                                        <form method="POST" action="teams.php">
                                            <input type="hidden" name="action" value="respond_invite">
                                            <input type="hidden" name="invitation_id" value="<?= (int) $inv['id'] ?>">
                                            <input type="hidden" name="decision" value="declined">
                                            <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Decline</button>
                                        </form>
                                    <?php else: ?>
                                        <span class="badge bg-<?= $inv['status'] === 'accepted' ? 'success' : 'secondary' ?>-subtle text-<?= $inv['status'] === 'accepted' ? 'success' : 'secondary' ?> rounded-pill"><?= strtoupper(h($inv['status'])) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="ccn-card p-4">
                    <h2 class="h5 fw-bold mb-3"><i class="bi bi-people-fill me-2 text-primary"></i>Active Inter-College Teams</h2>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($teamsStore as $t):
                            $chTitle = $challengesStore[$t['challenge_id']]['title'] ?? 'Innovation Challenge';
                            $distinctColleges = count(array_unique(array_column($t['members'], 'college_code')));
                        ?>
                            <div class="ccn-surface-subtle p-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                    <div>
                                        <h3 class="h6 fw-bold mb-1"><?= h($t['name']) ?></h3>
                                        <div class="small text-muted mb-2"><?= h($chTitle) ?></div>
                                        <div class="d-flex flex-wrap gap-2 small">
                                            <span class="skill-chip"><?= count($t['members']) ?>/<?= (int) $t['max_members'] ?> Members</span>
                                            <span class="skill-chip skill-chip-teal"><?= $distinctColleges ?> Colleges</span>
                                            <span class="skill-chip skill-chip-amber"><?= (int) $t['project']['progress_percent'] ?>% Milestones</span>
                                        </div>
                                    </div>
                                    <div class="d-flex flex-column gap-2">
                                        <a href="workspace.php?id=<?= (int) $t['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3">Open Workspace</a>
                                        <a href="challenges.php?id=<?= (int) $t['challenge_id'] ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">View Challenge</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="ccn-card p-4">
                    <h2 class="h5 fw-bold mb-1"><i class="bi bi-plus-circle me-2 text-primary"></i>Form a New Inter-College Team</h2>
                    <p class="small text-muted mb-3">Automatically provisions a collaborative workspace, project tracker, and 3 starter milestones.</p>
                    <form method="POST" action="teams.php">
                        <input type="hidden" name="action" value="create_team">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Challenge *</label>
                            <select name="challenge_id" class="form-select" required>
                                <?php foreach ($challengesStore as $ch): ?>
                                    <option value="<?= (int) $ch['id'] ?>"><?= h($ch['title']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Team Name *</label>
                            <input type="text" name="name" class="form-control" required placeholder="e.g. Everest CodeCrafters">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Project Prototype Title *</label>
                            <input type="text" name="project_title" class="form-control" required placeholder="e.g. Smart Rural Tele-Clinic">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Project Abstract</label>
                            <textarea name="project_abstract" rows="2" class="form-control" placeholder="Brief summary of the solution..."></textarea>
                        </div>
                        <div class="row g-2 mb-3">
                            <div class="col-8">
                                <label class="form-label small fw-semibold">Skills Needed</label>
                                <input type="text" name="needed_skills" class="form-control" placeholder="PHP, UI/UX Design, MySQL">
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-semibold">Max Members</label>
                                <input type="number" name="max_members" class="form-control" min="2" max="6" value="4">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">Create Team &amp; Launch Workspace</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MOBILE WIREFRAME COLLAB (< 768px) -->
<div class="mobile-view m-screen">
    <form method="GET" action="teams.php" class="wf-search-bar">
        <input type="hidden" name="grp" value="<?= h($grp) ?>">
        <input type="search" name="q" value="<?= h($qCollab) ?>" placeholder="Search students or campuses..." aria-label="Search collaborators">
        <button type="submit" class="wf-search-btn" aria-label="Search"><i class="bi bi-search"></i></button>
    </form>

    <div class="wf-pill-tabs">
        <?php foreach (['All', 'Developers', 'Designers'] as $opt): ?>
            <a href="teams.php?grp=<?= urlencode($opt) ?>&amp;q=<?= urlencode($qCollab) ?>"
               class="wf-pill-tab <?= $grp === $opt ? 'active' : '' ?>"><?= h($opt) ?></a>
        <?php endforeach; ?>
    </div>

    <?php foreach ($filteredStudents as $st):
        $isConn = !empty($connectedIds[$st['id']]);
    ?>
        <article class="wf-circle-card align-items-start">
            <div class="wf-av-lg"><?= h($st['initials']) ?></div>
            <div class="flex-grow-1 min-w-0">
                <a href="user.php?id=<?= (int) $st['id'] ?>" class="text-decoration-none">
                    <div class="wf-card-name"><?= h($st['full_name']) ?></div>
                </a>
                <p class="wf-card-desc"><?= h($st['college_code']) ?> &bull; <?= h($st['faculty']) ?></p>
                <form method="POST" action="teams.php?grp=<?= urlencode($grp) ?>&amp;q=<?= urlencode($qCollab) ?>" class="m-0">
                    <input type="hidden" name="action" value="toggle_connect">
                    <input type="hidden" name="student_id" value="<?= (int) $st['id'] ?>">
                    <input type="hidden" name="return_to" value="teams.php?grp=<?= urlencode($grp) ?>&q=<?= urlencode($qCollab) ?>">
                    <button type="submit" class="wf-action-pill <?= $isConn ? 'connected' : '' ?>">
                        <i class="bi <?= $isConn ? 'bi-check2' : 'bi-person-plus' ?>"></i>
                        <span><?= $isConn ? 'Connected' : 'Connect' ?></span>
                    </button>
                </form>
            </div>
        </article>
    <?php endforeach; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
