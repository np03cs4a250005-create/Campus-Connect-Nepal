<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'demo_login') {
        $email = (string) ($_POST['demo_email'] ?? '');
        if (isset($demoAccounts[$email])) {
            $_SESSION['ccn_user'] = $demoAccounts[$email];
            setFlash('success', 'Signed in as ' . $demoAccounts[$email]['full_name'] . ' (' . $demoAccounts[$email]['college_code'] . ').');
            redirectTo('index.php');
        }
        setFlash('danger', 'Demo account not found.');
        redirectTo('login.php');
    }

    if ($action === 'login') {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($email === '' || $password === '') {
            setFlash('warning', 'Please enter both your academic email and password.');
            redirectTo('login.php');
        }
        if (isset($demoAccounts[$email])) {
            $_SESSION['ccn_user'] = $demoAccounts[$email];
        } else {
            $namePart = ucfirst(explode('@', $email)[0] ?: 'Student');
            $_SESSION['ccn_user'] = [
                'id' => 2,
                'full_name' => $namePart . ' (Campus Member)',
                'email' => $email,
                'role' => 'student',
                'college_code' => 'HCK',
                'college_name' => 'Herald College Kathmandu',
                'xp_points' => 500,
            ];
        }
        setFlash('success', 'Welcome back to Campus Connect Nepal!');
        redirectTo('index.php');
    }
}

$pageTitle = 'Sign In — Campus Connect Nepal';
$activeNav = 'login';

require __DIR__ . '/includes/header.php';
?>

<div class="desktop-view">
    <section class="solare-page-head">
        <div class="container position-relative z-2 text-center">
            <span class="solare-micro-kicker">Secure Academic Access</span>
            <h1 class="solare-page-title mt-1 mb-2">Welcome Back to <em class="solare-italic">Campus Connect</em></h1>
            <p class="solare-muted mx-auto mb-0" style="max-width: 580px;">Sign in with your institutional account or preview any role with 1-click access.</p>
        </div>
    </section>
</div>

<div class="container py-3 py-md-5">
    <div class="row justify-content-center g-4">
        <div class="col-lg-5">
            <div class="ccn-card p-4 p-md-5 h-100">
                <div class="font-mono small fw-bold mb-1" style="color: var(--solare-golden-deep); letter-spacing: 0.1em;">CAMPUS CONNECT</div>
                <h2 class="h4 fw-bold mb-1">Sign In</h2>
                <p class="text-muted small mb-4">Enter your verified academic credentials below.</p>
                <form method="POST" action="login.php">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small" for="loginEmail">Email Address</label>
                        <input id="loginEmail" name="email" type="email" class="form-control" placeholder="you@college.edu.np" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold small" for="loginPassword">Password</label>
                        <input id="loginPassword" name="password" type="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">Sign In <i class="bi bi-box-arrow-in-right ms-1"></i></button>
                </form>
                <p class="text-center small text-muted mt-4 mb-0">
                    New student innovator? <a href="register.php" class="fw-semibold text-decoration-none">Create your campus workspace</a>
                </p>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="ccn-card p-4 p-md-5 h-100">
                <span class="solare-tag-pill mb-2">Instant Preview Access</span>
                <h2 class="h4 fw-bold mb-2">Role-Based Navigation Demo</h2>
                <p class="small text-muted mb-3">Select any campus role below to explore the signed-in navigation bar, team invitations, and portfolio view.</p>
                <div class="d-grid gap-2">
                    <form method="POST" action="login.php">
                        <input type="hidden" name="action" value="demo_login">
                        <input type="hidden" name="demo_email" value="aarav@campusconnect.np">
                        <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                            <div class="fw-bold"><i class="bi bi-mortarboard me-2 text-primary"></i>Student &mdash; Aarav Shrestha (HCK)</div>
                            <div class="small text-muted">Challenges, Team Invitations &amp; Portfolio</div>
                        </button>
                    </form>
                    <form method="POST" action="login.php">
                        <input type="hidden" name="action" value="demo_login">
                        <input type="hidden" name="demo_email" value="coordinator@hcoe.edu.np">
                        <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                            <div class="fw-bold"><i class="bi bi-building-check me-2 text-success"></i>Coordinator &mdash; Suyog Maharjan (HCOE)</div>
                            <div class="small text-muted">Challenge Coordination &amp; Campus Overview</div>
                        </button>
                    </form>
                    <form method="POST" action="login.php">
                        <input type="hidden" name="action" value="demo_login">
                        <input type="hidden" name="demo_email" value="admin@campusconnect.np">
                        <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                            <div class="fw-bold"><i class="bi bi-shield-lock me-2"></i>Admin &mdash; Bridge X Governance</div>
                            <div class="small text-muted">Full Platform Navigation &amp; Oversight</div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
