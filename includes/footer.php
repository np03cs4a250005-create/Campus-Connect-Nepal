</main>

<!-- DESKTOP DEEP SLATE FOOTER (>= 768px) -->
<footer class="solare-footer pt-5 pb-4 mt-auto desktop-only-footer">
    <div class="container py-lg-4">
        <div class="solare-footer-wordmark mb-5">Campus Connect</div>
        <div class="row gy-4 pb-4">
            <div class="col-md-4">
                <div class="solare-footer-heading"><span>Platform</span><i class="bi bi-arrow-up-right"></i></div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 mt-3">
                    <li><a href="index.php" class="solare-footer-link">Home</a></li>
                    <li><a href="challenges.php" class="solare-footer-link">Challenges</a></li>
                    <li><a href="teams.php" class="solare-footer-link">Inter-College Teams</a></li>
                    <li><a href="showcase.php" class="solare-footer-link">Project Showcase</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <div class="solare-footer-heading"><span>Community</span><i class="bi bi-arrow-up-right"></i></div>
                <ul class="list-unstyled d-flex flex-column gap-2 mb-0 mt-3">
                    <li><a href="leaderboard.php" class="solare-footer-link">XP Leaderboard</a></li>
                    <li><a href="create.php" class="solare-footer-link">Create New Project</a></li>
                    <li><a href="user.php" class="solare-footer-link">Student Portfolios</a></li>
                    <li><a href="register.php" class="solare-footer-link">Join Platform</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <div class="solare-footer-heading"><span>Bridge X 2026</span><i class="bi bi-sun"></i></div>
                <p class="small text-white-50 mt-3 mb-3">
                    Connect &bull; Team Up &bull; Challenge &bull; Create &mdash; Bridging Nepal's 7 provinces through inter-college student innovation.
                </p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="login.php" class="solare-footer-pill">Sign In</a>
                    <a href="register.php" class="solare-footer-pill solare-footer-pill-gold">Join Platform</a>
                </div>
            </div>
        </div>
        <div class="border-top border-white border-opacity-10 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50">
            <span>Campus Connect Nepal &mdash; Bridge X (2026)</span>
            <span>Responsive Web + Mobile App UI</span>
        </div>
    </div>
</footer>

<!-- MOBILE APP BOTTOM NAVIGATION BAR (< 768px — Wireframe: 5 Circular Tabs) -->
<nav class="mobile-bottom-nav" aria-label="Mobile App Navigation">
    <a href="index.php" class="m-nav-item <?= $navCls('home') ?>">
        <span class="m-nav-circle"><i class="bi bi-house-door"></i></span>
        <span>Home</span>
    </a>
    <a href="challenges.php" class="m-nav-item <?= $navCls('challenges') ?>">
        <span class="m-nav-circle"><i class="bi bi-lightning-charge"></i></span>
        <span>Challenge</span>
    </a>
    <a href="teams.php" class="m-nav-item <?= $navCls('teams') ?>">
        <span class="m-nav-circle"><i class="bi bi-people"></i></span>
        <span>Collab</span>
    </a>
    <a href="register.php" class="m-nav-item <?= $activeNav === 'register' || $activeNav === 'login' ? 'active' : '' ?>">
        <span class="m-nav-circle"><i class="bi bi-person-check"></i></span>
        <span>Match</span>
    </a>
    <a href="create.php" class="m-nav-item <?= $navCls('create') ?>">
        <span class="m-nav-circle"><i class="bi bi-plus-lg"></i></span>
        <span>Create</span>
    </a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/app.js"></script>
</body>
</html>
