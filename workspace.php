<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$teamId = (int) ($_GET['id'] ?? ($_POST['team_id'] ?? 1));
if (!isset($teamsStore[$teamId])) {
    $teamId = (int) array_key_first($teamsStore);
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'endorse_project') {
        $teamsStore[$teamId]['project']['endorsements']++;
        setFlash('success', 'Endorsed "' . $teamsStore[$teamId]['project']['title'] . '"!');
        redirectTo('workspace.php?id=' . $teamId);
    }

    if ($action === 'move_milestone') {
        $msId = (int) ($_POST['milestone_id'] ?? 0);
        $newStatus = (string) ($_POST['status'] ?? 'todo');
        if (in_array($newStatus, ['todo', 'in_progress', 'completed'], true)) {
            $totalWeight = 0;
            $completedWeight = 0;
            foreach ($teamsStore[$teamId]['project']['milestones'] as &$ms) {
                if ((int) $ms['id'] === $msId) {
                    $ms['status'] = $newStatus;
                }
                $totalWeight += (int) $ms['weight_points'];
                if ($ms['status'] === 'completed') {
                    $completedWeight += (int) $ms['weight_points'];
                }
            }
            unset($ms);
            $teamsStore[$teamId]['project']['progress_percent'] = $totalWeight > 0 ? (int) round(($completedWeight / $totalWeight) * 100) : 0;
            setFlash('success', 'Milestone status updated.');
        }
        redirectTo('workspace.php?id=' . $teamId);
    }

    if ($action === 'add_milestone') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $weight = max(5, min(100, (int) ($_POST['weight_points'] ?? 20)));
        if ($title !== '') {
            $teamsStore[$teamId]['project']['milestones'][] = [
                'id' => random_int(1000, 99999),
                'title' => $title,
                'description' => 'Added via workspace milestone board.',
                'weight_points' => $weight,
                'status' => 'todo',
            ];
            $totalWeight = array_sum(array_column($teamsStore[$teamId]['project']['milestones'], 'weight_points'));
            $completedWeight = 0;
            foreach ($teamsStore[$teamId]['project']['milestones'] as $ms) {
                if ($ms['status'] === 'completed') {
                    $completedWeight += (int) $ms['weight_points'];
                }
            }
            $teamsStore[$teamId]['project']['progress_percent'] = $totalWeight > 0 ? (int) round(($completedWeight / $totalWeight) * 100) : 0;
            setFlash('success', 'New milestone "' . $title . '" added to To Do.');
        }
        redirectTo('workspace.php?id=' . $teamId);
    }

    if ($action === 'add_comment') {
        $commentText = trim((string) ($_POST['comment_text'] ?? ''));
        if ($commentText !== '') {
            $teamsStore[$teamId]['project']['comments'][] = [
                'full_name' => $currentUser['full_name'] ?? 'Guest Reviewer',
                'college_code' => $currentUser['college_code'] ?? 'NEPAL',
                'created_at' => date('Y-m-d H:i'),
                'comment_text' => $commentText,
            ];
            setFlash('success', 'Review comment posted.');
        }
        redirectTo('workspace.php?id=' . $teamId);
    }
}

$team = $teamsStore[$teamId];
$project = $team['project'];
$chInfo = $challengesStore[$team['challenge_id']] ?? reset($challengesStore);
$collegesDistinct = count(array_unique(array_column($team['members'], 'college_code')));
$milestonesByStatus = ['todo' => [], 'in_progress' => [], 'completed' => []];
foreach ($project['milestones'] as $m) {
    $milestonesByStatus[$m['status']][] = $m;
}

$pageTitle = $project['title'] . ' — Workspace';
$activeNav = 'teams';

require __DIR__ . '/includes/header.php';
?>

<section class="solare-page-head">
    <div class="container position-relative z-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="solare-tag-pill"><?= h($chInfo['short_title']) ?></span>
                    <span class="solare-live-pill py-1 px-3" style="font-size: 0.74rem;"><?= $collegesDistinct ?> Partner Colleges</span>
                </div>
                <h1 class="solare-page-title mb-2"><?= h($project['title']) ?></h1>
                <p class="solare-muted mb-3"><?= h($project['abstract']) ?></p>
                <div class="d-flex flex-wrap gap-2">
                    <?php foreach ($team['members'] as $m): ?>
                        <a href="user.php?id=<?= isset($students[$m['id']]) ? (int) $m['id'] : 2 ?>" class="skill-chip text-decoration-none">
                            <i class="bi bi-person-fill"></i> <?= h($m['full_name']) ?> (<?= h($m['college_code']) ?>)
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="ccn-card p-4 text-lg-end">
                    <span class="solare-micro-kicker d-block">Milestone Progress</span>
                    <span class="stat-kpi" style="font-size: 2.3rem;"><?= (int) $project['progress_percent'] ?>%</span>
                    <div class="progress my-3" style="height: 10px; background: var(--solare-pill-bg);">
                        <div class="progress-bar" style="width: <?= (int) $project['progress_percent'] ?>%; background: linear-gradient(90deg, var(--solare-golden-deep), var(--solare-golden));"></div>
                    </div>
                    <form method="POST" action="workspace.php?id=<?= (int) $team['id'] ?>" class="d-inline">
                        <input type="hidden" name="action" value="endorse_project">
                        <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="bi bi-hand-thumbs-up me-1"></i>Endorse (<?= (int) $project['endorsements'] ?>)
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="container py-4 py-md-5">
    <div class="ccn-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 fw-bold mb-0"><i class="bi bi-kanban me-2 text-primary"></i>Milestone Kanban</h2>
            <form method="POST" action="workspace.php?id=<?= (int) $team['id'] ?>" class="d-flex flex-wrap gap-2">
                <input type="hidden" name="action" value="add_milestone">
                <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                <input type="text" name="title" class="form-control form-control-sm" placeholder="New milestone..." required style="width: 190px;">
                <input type="number" name="weight_points" class="form-control form-control-sm" value="20" min="5" max="100" style="width: 72px;">
                <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">+ Add</button>
            </form>
        </div>
        <div class="row g-3">
            <?php
            $colMeta = ['todo' => ['To Do', 'secondary'], 'in_progress' => ['In Progress', 'primary'], 'completed' => ['Completed', 'success']];
            foreach ($colMeta as $statusKey => [$label, $color]): ?>
                <div class="col-md-4">
                    <div class="kanban-col">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-<?= $color ?>-subtle text-<?= $color ?> rounded-pill px-3"><?= $label ?></span>
                            <span class="small font-mono text-muted"><?= count($milestonesByStatus[$statusKey]) ?></span>
                        </div>
                        <?php foreach ($milestonesByStatus[$statusKey] as $ms): ?>
                            <div class="milestone-card">
                                <div class="d-flex justify-content-between gap-2 mb-1">
                                    <strong class="small"><?= h($ms['title']) ?></strong>
                                    <span class="badge bg-light text-dark border font-mono"><?= (int) $ms['weight_points'] ?>w</span>
                                </div>
                                <p class="text-muted mb-2" style="font-size: 0.78rem;"><?= h($ms['description']) ?></p>
                                <div class="d-flex gap-1 flex-wrap">
                                    <?php foreach (['todo' => 'To Do', 'in_progress' => 'Active', 'completed' => 'Done'] as $k => $lbl): if ($k === $statusKey) continue; ?>
                                        <form method="POST" action="workspace.php?id=<?= (int) $team['id'] ?>">
                                            <input type="hidden" name="action" value="move_milestone">
                                            <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                            <input type="hidden" name="milestone_id" value="<?= (int) $ms['id'] ?>">
                                            <input type="hidden" name="status" value="<?= $k ?>">
                                            <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-2" style="font-size: 0.72rem;"><?= $lbl ?></button>
                                        </form>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="ccn-card p-4">
        <h2 class="h5 fw-bold mb-3"><i class="bi bi-chat-square-text me-2 text-primary"></i>Mentor &amp; Peer Review Feed</h2>
        <form method="POST" action="workspace.php?id=<?= (int) $team['id'] ?>" class="mb-3">
            <input type="hidden" name="action" value="add_comment">
            <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
            <div class="input-group">
                <input type="text" name="comment_text" class="form-control" required placeholder="Post mentor guidance or review feedback...">
                <button type="submit" class="btn btn-outline-primary">Post</button>
            </div>
        </form>
        <div class="d-flex flex-column gap-2">
            <?php foreach ($project['comments'] as $c): ?>
                <div class="ccn-surface-subtle p-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <strong><?= h($c['full_name']) ?> (<?= h($c['college_code']) ?>)</strong>
                        <span class="text-muted"><?= h($c['created_at']) ?></span>
                    </div>
                    <div class="small text-muted"><?= h($c['comment_text']) ?></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
