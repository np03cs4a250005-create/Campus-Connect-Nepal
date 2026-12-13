<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST' && ($_POST['action'] ?? '') === 'create_project') {
    $projectTitle = trim((string) ($_POST['project_name'] ?? ''));
    $category = trim((string) ($_POST['project_category'] ?? 'EdTech'));
    $projectAbstract = trim((string) ($_POST['description'] ?? ''));
    $saveMode = (string) ($_POST['save_mode'] ?? 'active');
    $isDraft = ($saveMode === 'draft');

    if ($projectTitle === '') {
        setFlash('warning', 'Please enter a project name to continue.');
        redirectTo('create.php');
    }

    $newId = max(array_keys($teamsStore)) + 1;
    $leaderName = $currentUser['full_name'] ?? 'Aarav Shrestha';
    $leaderCollege = $currentUser['college_code'] ?? 'HCK';
    $teamsStore[$newId] = [
        'id' => $newId,
        'challenge_id' => 1,
        'name' => $projectTitle . ' Squad',
        'tagline' => $projectAbstract !== '' ? $projectAbstract : 'New inter-college innovation project',
        'needed_skills' => 'PHP, UI/UX Design, MySQL',
        'max_members' => 4,
        'members' => [
            ['id' => $currentUser['id'] ?? 2, 'full_name' => $leaderName, 'college_code' => $leaderCollege, 'role' => 'Team Lead'],
        ],
        'project' => [
            'id' => $newId,
            'title' => $projectTitle,
            'abstract' => $projectAbstract !== '' ? $projectAbstract : 'Inter-college project workspace created under ' . $category . '.',
            'category' => $category !== '' ? $category : 'EdTech',
            'tech_stack' => 'PHP, Bootstrap 5, MySQL',
            'stage' => $isDraft ? 'draft' : 'ideation',
            'status' => $isDraft ? 'draft' : 'active',
            'progress_percent' => $isDraft ? 10 : 25,
            'best_score' => null,
            'best_grade' => null,
            'endorsements' => 1,
            'icon' => 'bi-folder2-open',
            'tone' => $isDraft ? 'warm' : 'amber',
            'milestones' => [
                ['id' => $newId * 10 + 1, 'title' => 'Problem Discovery & Wireframes', 'description' => 'Align cross-campus requirements and initial UI/UX layout.', 'weight_points' => 30, 'status' => 'todo'],
                ['id' => $newId * 10 + 2, 'title' => 'Core Prototype Implementation', 'description' => 'Build key interactive flows and relational data models.', 'weight_points' => 40, 'status' => 'todo'],
                ['id' => $newId * 10 + 3, 'title' => 'Campus Demo & Showcase Prep', 'description' => 'Finalize documentation and publish in Student Showcase.', 'weight_points' => 30, 'status' => 'todo'],
            ],
            'comments' => [],
        ],
    ];

    setFlash('success', $isDraft
        ? 'Saved "' . $projectTitle . '" as a draft under Projects.'
        : 'Project "' . $projectTitle . '" created with starter workspace!');
    redirectTo($isDraft ? 'user.php?proj_tab=draft' : 'workspace.php?id=' . $newId);
}

$pageTitle = 'Create New Project — Campus Connect Nepal';
$activeNav = 'create';

require __DIR__ . '/includes/header.php';
?>

<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2 text-center">
            <span class="solare-micro-kicker">Project Workspace Studio</span>
            <h1 class="solare-page-title mt-1 mb-2">Create New <em class="solare-italic">Project</em></h1>
            <p class="solare-muted mx-auto mb-0" style="max-width: 580px;">Structure your inter-college team workflow, set dates, and upload starter briefs.</p>
        </div>
    </section>
</div>

<div class="container py-3 py-md-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="ccn-card p-3 p-md-5">
                <div class="d-flex align-items-start gap-3 mb-3">
                    <span class="m-circle-btn" style="border-radius: 10px; width: 38px; height: 38px;">
                        <i class="bi bi-folder-fill" style="color: var(--solare-golden-deep);"></i>
                    </span>
                    <div>
                        <h2 class="h5 fw-bold mb-0">Create New Project</h2>
                        <p class="small text-muted mb-0">Create a project to structure your team's workflow.</p>
                    </div>
                </div>

                <form method="POST" action="create.php" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="create_project">
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold" for="projName">Project name *</label>
                            <input id="projName" type="text" name="project_name" class="form-control" placeholder="Type here" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold" for="projCat">Project category *</label>
                            <select id="projCat" name="project_category" class="form-select" required>
                                <option value="">Choose category</option>
                                <option value="EdTech">EdTech</option>
                                <option value="FinTech & GovTech">FinTech &amp; GovTech</option>
                                <option value="AgriTech & Rural">AgriTech &amp; Rural</option>
                                <option value="HealthTech">HealthTech</option>
                                <option value="Smart Cities & IoT">Smart Cities &amp; IoT</option>
                                <option value="Clean Energy & Climate">Clean Energy &amp; Climate</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold" for="startDate">Start Date *</label>
                            <input id="startDate" type="date" name="start_date" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold" for="endDate">End Date *</label>
                            <input id="endDate" type="date" name="end_date" class="form-control" value="<?= date('Y-m-d', strtotime('+45 days')) ?>" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold" for="projDesc">Description</label>
                            <textarea id="projDesc" name="description" rows="3" class="form-control" placeholder="Enter the goals and scope for your project here"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-label small fw-semibold mb-0">Upload Documents</div>
                            <div class="small text-muted mb-2">Drop your project documents here to continue.</div>
                            <label class="wf-upload-zone" for="projDocFile">
                                <i class="bi bi-cloud-arrow-up-fill fs-3 d-block mb-1" style="color: var(--solare-golden-deep);"></i>
                                <div class="small fw-bold" id="uploadFileLabel">Choose a file or drag and drop it here.</div>
                                <div class="text-muted" style="font-size: 0.72rem;">ZIP or PDF file &ndash; up to 100MB</div>
                                <input id="projDocFile" type="file" name="document" accept=".pdf,.zip,.png,.jpg" class="d-none">
                            </label>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top solare-hairline">
                        <a href="index.php" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Cancel</a>
                        <div class="d-flex gap-2">
                            <button type="submit" name="save_mode" value="draft" class="btn btn-sm btn-outline-primary rounded-pill px-3">Save as Draft</button>
                            <button type="submit" name="save_mode" value="active" class="btn btn-sm btn-primary rounded-pill px-4">Save Project</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
