<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    if ($action === 'register' || $action === 'save_workspace_account') {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $collegeId = (int) ($_POST['college_id'] ?? 0);
        $workspaceName = trim((string) ($_POST['workspace_name'] ?? ''));
        $collegeCode = 'HCK';
        $collegeName = 'Herald College Kathmandu';

        if ($collegeId > 0) {
            foreach ($colleges as $col) {
                if ($col['id'] === $collegeId) {
                    $collegeCode = $col['short_code'];
                    $collegeName = $col['name'];
                    break;
                }
            }
        } elseif ($workspaceName !== '') {
            $collegeName = $workspaceName;
            foreach ($colleges as $col) {
                if (str_contains($workspaceName, $col['short_code']) || str_contains($workspaceName, $col['name'])) {
                    $collegeCode = $col['short_code'];
                    $collegeName = $col['name'];
                    break;
                }
            }
        }

        if ($fullName === '' || $email === '') {
            setFlash('warning', 'Please complete all required registration fields.');
            redirectTo('register.php');
        }

        $_SESSION['ccn_user'] = [
            'id' => 2,
            'full_name' => $fullName,
            'email' => $email,
            'role' => 'student',
            'college_code' => $collegeCode,
            'college_name' => $collegeName,
            'xp_points' => 1450,
        ];
        setFlash('success', 'Workspace ready! Welcome to Campus Connect Nepal, ' . $fullName . '.');
        redirectTo('user.php');
    }
}

$pageTitle = 'Join Platform — Campus Connect Nepal';
$activeNav = 'register';
$defaultProfile = $students[2];

require __DIR__ . '/includes/header.php';
?>

<!-- DESKTOP REGISTER (>= 768px) -->
<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2 text-center">
            <span class="solare-micro-kicker">Join 16+ Partner Campuses</span>
            <h1 class="solare-page-title mt-1 mb-2">Create Student <em class="solare-italic">Innovator</em> Profile</h1>
            <p class="solare-muted mx-auto mb-0" style="max-width: 620px;">Register your campus profile and core skills to collaborate with peers across Nepal's 7 provinces.</p>
        </div>
    </section>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="ccn-card p-4 p-md-5">
                    <form method="POST" action="register.php">
                        <input type="hidden" name="action" value="register">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Full Name *</label>
                                <input type="text" name="full_name" class="form-control" required minlength="3" placeholder="e.g. Kritika Tamang">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Academic Email *</label>
                                <input type="email" name="email" class="form-control" required placeholder="kritika@college.edu.np">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">College / Campus *</label>
                                <select name="college_id" class="form-select" required>
                                    <option value="">Select your institution...</option>
                                    <?php foreach ($colleges as $col): ?>
                                        <option value="<?= (int) $col['id'] ?>"><?= h($col['name']) ?> (<?= h($col['city']) ?> &bull; P<?= (int) $col['province'] ?>)</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label fw-semibold small">Password *</label>
                                <input type="password" name="password" id="regPassword" class="form-control" required minlength="8" placeholder="Min 8 chars, 1 uppercase, 1 digit">
                                <div class="progress mt-1" style="height: 5px;"><div id="pwStrengthBar" class="progress-bar" style="width: 0%;"></div></div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Faculty / Program</label>
                                <input type="text" name="faculty" class="form-control" value="BSc (Hons) Computer Science">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Experience Level</label>
                                <select name="experience_level" class="form-select">
                                    <option value="Beginner">Beginner</option>
                                    <option value="Intermediate" selected>Intermediate</option>
                                    <option value="Advanced">Advanced</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold small">Weekly Availability (hrs)</label>
                                <input type="number" name="availability_hours" class="form-control" min="2" max="40" value="14">
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold small d-block mb-2">Select Your Skills</label>
                                <div class="row g-2">
                                    <?php foreach ($allSkills as $idx => $skName): ?>
                                        <div class="col-6 col-md-4 col-lg-3">
                                            <div class="form-check ccn-surface-subtle p-2 ps-4">
                                                <input class="form-check-input" type="checkbox" name="skills[]" value="<?= h($skName) ?>" id="sk<?= $idx ?>">
                                                <label class="form-check-label small fw-medium" for="sk<?= $idx ?>"><?= h($skName) ?></label>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-12 pt-2">
                                <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5">Complete Registration &amp; Enter Platform</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- MOBILE WIREFRAME MATCH (< 768px) -->
<div class="mobile-view m-screen">
    <section class="ccn-card p-4">
        <div class="font-mono mb-1" style="font-size: 0.72rem; font-weight: 700; letter-spacing: 0.12em; color: var(--solare-golden-deep);">CAMPUS CONNECT</div>
        <h1 class="h4 fw-bold mb-3">Create your account</h1>
        <form method="POST" action="register.php">
            <input type="hidden" name="action" value="save_workspace_account">
            <div class="fw-bold small mb-2">Account details</div>
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mName">Full name</label>
                <input id="mName" type="text" name="full_name" class="form-control form-control-sm" value="<?= h($defaultProfile['full_name']) ?>" required>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mEmail">Academic email</label>
                <input id="mEmail" type="email" name="email" class="form-control form-control-sm" value="<?= h($defaultProfile['email']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold mb-1" for="mPass">Password</label>
                <input id="mPass" type="password" name="password" class="form-control form-control-sm" value="BridgeX@2026" required>
            </div>

            <div class="fw-bold small mb-2 pt-2 border-top solare-hairline">Workspace details</div>
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mWs">Campus / Workspace name</label>
                <select id="mWs" name="workspace_name" class="form-select form-select-sm">
                    <?php foreach ($colleges as $col): ?>
                        <option value="<?= h($col['name']) ?> (<?= h($col['short_code']) ?>)"><?= h($col['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mSize">Team size</label>
                <select id="mSize" name="team_size" class="form-select form-select-sm">
                    <option>2–3 Members</option>
                    <option selected>3–4 Members</option>
                    <option>4–6 Members</option>
                </select>
            </div>
            <div class="mb-2">
                <label class="form-label small fw-semibold mb-1" for="mGoal">Primary goal</label>
                <select id="mGoal" name="primary_goal" class="form-select form-select-sm">
                    <option>Build Inter-College Prototypes</option>
                    <option>Participate in Nepal Hackathons</option>
                    <option>Find Cross-Campus Teammates</option>
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold mb-1" for="mMode">Collaboration channels</label>
                <select id="mMode" name="collab_mode" class="form-select form-select-sm">
                    <option>Campus + Online Workspace</option>
                    <option>Weekend Build Sprints</option>
                </select>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="mTerms" checked required>
                <label class="form-check-label small text-muted" for="mTerms">I agree to the Terms and Privacy Policy</label>
            </div>
            <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold">Create workspace</button>
        </form>
        <p class="text-center small text-muted mt-3 mb-0">
            Already have an account? <a href="login.php" class="fw-bold text-decoration-none" style="color: var(--solare-golden-deep);">Sign in</a>
        </p>
    </section>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
