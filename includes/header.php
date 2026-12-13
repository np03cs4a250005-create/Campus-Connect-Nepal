<?php
$pageTitle = $pageTitle ?? 'Campus Connect Nepal — Inter-College Innovation Platform';
$activeNav = $activeNav ?? 'home';
$isHomePage = ($activeNav === 'home');
$flashes = consumeFlashes();
$currentUri = basename($_SERVER['PHP_SELF'] ?? 'index.php') . (!empty($_SERVER['QUERY_STRING']) ? '?' . $_SERVER['QUERY_STRING'] : '');
$navCls = static fn(string $key): string => $activeNav === $key ? 'active' : '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#f0ece0">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <title><?= h($pageTitle) ?></title>
    <meta name="description" content="Connect across 16+ Nepal colleges, discover real-world challenges, form inter-college teams, and showcase verified student prototypes.">

    <script>
      (function () {
        var saved = localStorage.getItem('ccn_theme') || 'light';
        document.documentElement.setAttribute('data-theme', saved);
        document.documentElement.classList.add('solare-js');
      })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,SOFT,WONK,wght@0,9..144,0..100,0..1,200..900;1,9..144,0..100,0..1,200..900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="ccn-solare <?= $isHomePage ? 'ccn-solare-home' : 'ccn-solare-inner' ?>">
<a class="skip-link" href="#main-content">Skip to main content</a>

<!-- DESKTOP TOP NAVIGATION BAR (>= 768px) -->
<nav class="navbar navbar-expand-md sticky-top ccn-navbar py-2 desktop-only-nav" aria-label="Primary Navigation">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="index.php">
            <span class="brand-mark"><i class="bi bi-diagram-3-fill"></i></span>
            <div>
                <span class="brand-title fw-bold d-block lh-1" style="color: var(--ccn-text); font-size: 1.05rem;">Campus Connect</span>
                <small class="text-primary fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.08em;">NEPAL &bull; BRIDGE X</small>
            </div>
        </a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto ms-3 gap-1">
                <li class="nav-item"><a class="nav-link <?= $navCls('home') ?>" href="index.php"><i class="bi bi-house me-1"></i>Home</a></li>
                <li class="nav-item"><a class="nav-link <?= $navCls('challenges') ?>" href="challenges.php"><i class="bi bi-lightning-charge me-1"></i>Challenges</a></li>
                <li class="nav-item"><a class="nav-link <?= $navCls('teams') ?>" href="teams.php"><i class="bi bi-people me-1"></i>Teams</a></li>
                <li class="nav-item"><a class="nav-link <?= $navCls('showcase') ?>" href="showcase.php"><i class="bi bi-stars me-1"></i>Showcase</a></li>
                <li class="nav-item"><a class="nav-link <?= $navCls('leaderboard') ?>" href="leaderboard.php"><i class="bi bi-trophy me-1"></i>Leaderboard</a></li>
                <li class="nav-item"><a class="nav-link <?= $navCls('create') ?>" href="create.php"><i class="bi bi-plus-circle me-1"></i>Create</a></li>
            </ul>

            <div class="d-flex align-items-center gap-2 position-relative">
                <button type="button" class="m-circle-btn js-notif-toggle" aria-label="Notifications" title="Notifications">
                    <i class="bi bi-bell"></i>
                    <?php if ($unreadNotifsCount > 0): ?><span class="m-notif-dot"></span><?php endif; ?>
                </button>

                <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3 js-theme-toggle" aria-label="Toggle color theme" title="Switch Light / Dark Mode">
                    <i class="bi bi-moon-stars js-theme-icon"></i>
                </button>

                <?php if ($currentUser !== null): ?>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-primary rounded-pill px-3 dropdown-toggle d-flex align-items-center gap-2" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle"></i>
                            <span><?= h(explode(' ', $currentUser['full_name'])[0]) ?></span>
                            <span class="badge bg-light text-primary"><?= (int) $currentUser['xp_points'] ?> XP</span>
                            <?php if ($pendingInvitesCount > 0): ?>
                                <span class="badge bg-warning text-dark"><?= $pendingInvitesCount ?></span>
                            <?php endif; ?>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold small"><?= h($currentUser['full_name']) ?></div>
                                <div class="text-muted" style="font-size: 0.75rem;"><?= h($currentUser['college_code']) ?> &bull; <?= h(strtoupper($currentUser['role'])) ?></div>
                            </li>
                            <li><a class="dropdown-item py-2" href="user.php"><i class="bi bi-person-badge me-2"></i>My Portfolio &amp; Badges</a></li>
                            <li><a class="dropdown-item py-2" href="teams.php"><i class="bi bi-kanban me-2"></i>Teams &amp; Invitations</a></li>
                            <li><a class="dropdown-item py-2" href="create.php"><i class="bi bi-folder-plus me-2"></i>Create New Project</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="index.php" class="px-2">
                                    <input type="hidden" name="action" value="logout">
                                    <button type="submit" class="dropdown-item text-danger rounded-2"><i class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                <?php else: ?>
                    <a href="login.php" class="btn btn-sm btn-outline-primary rounded-pill px-3">Sign In</a>
                    <a href="register.php" class="btn btn-sm btn-primary rounded-pill px-3">Join Platform</a>
                <?php endif; ?>

                <!-- Desktop Notification Popover -->
                <div class="notif-popover js-notif-popover" role="dialog" aria-label="Notifications">
                    <div class="notif-pop-head">
                        <span>Notifications (<?= $unreadNotifsCount ?>)</span>
                        <?php if ($unreadNotifsCount > 0): ?>
                            <form method="POST" action="<?= h($currentUri) ?>" class="m-0">
                                <input type="hidden" name="action" value="mark_notifs_read">
                                <input type="hidden" name="return_to" value="<?= h($currentUri) ?>">
                                <button type="submit" class="btn btn-link p-0 text-decoration-none" style="font-size: 0.7rem; color: var(--solare-golden-deep);">Mark read</button>
                            </form>
                        <?php endif; ?>
                    </div>
                    <?php foreach ($notifsStore as $n): ?>
                        <a href="<?= h($n['link']) ?>" class="notif-item-row">
                            <span class="notif-av"><?= h($n['initials']) ?></span>
                            <div class="flex-grow-1 min-w-0">
                                <div class="d-flex justify-content-between align-items-center gap-2">
                                    <span style="font-size: 0.8rem; font-weight: 700;">
                                        <?= h($n['sender']) ?>
                                        <?php if (!empty($n['unread'])): ?><span class="pulse-dot ms-1" style="width:6px;height:6px;animation:none;"></span><?php endif; ?>
                                    </span>
                                    <span style="font-size: 0.66rem; color: var(--solare-taupe);"><?= h($n['time']) ?></span>
                                </div>
                                <div style="font-size: 0.74rem; color: var(--solare-taupe);"><?= h($n['message']) ?></div>
                            </div>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- MOBILE APP TOP BAR (< 768px — Wireframe: Brand Pill + 3 Circular Icons) -->
<header class="mobile-topbar">
    <a href="index.php" class="m-brand-pill" aria-label="Campus Connect Home">
        <span class="m-brand-mark"><i class="bi bi-diagram-3-fill"></i></span>
        <span class="m-brand-name">Campus Connect</span>
    </a>

    <div class="d-flex align-items-center gap-2 position-relative">
        <button type="button" class="m-circle-btn js-notif-toggle" aria-label="Notifications">
            <i class="bi bi-bell"></i>
            <?php if ($unreadNotifsCount > 0): ?><span class="m-notif-dot"></span><?php endif; ?>
        </button>

        <button type="button" class="m-circle-btn js-theme-toggle" aria-label="Toggle color theme">
            <i class="bi bi-moon-stars js-theme-icon"></i>
        </button>

        <a href="user.php" class="m-circle-btn <?= $activeNav === 'user' ? 'is-active' : '' ?>" aria-label="User Profile">
            <i class="bi bi-person"></i>
        </a>

        <div class="notif-popover js-notif-popover" role="dialog" aria-label="Notifications">
            <div class="notif-pop-head">
                <span>Notifications (<?= $unreadNotifsCount ?>)</span>
                <?php if ($unreadNotifsCount > 0): ?>
                    <form method="POST" action="<?= h($currentUri) ?>" class="m-0">
                        <input type="hidden" name="action" value="mark_notifs_read">
                        <input type="hidden" name="return_to" value="<?= h($currentUri) ?>">
                        <button type="submit" class="btn btn-link p-0 text-decoration-none" style="font-size: 0.7rem; color: var(--solare-golden-deep);">Mark read</button>
                    </form>
                <?php endif; ?>
            </div>
            <?php foreach ($notifsStore as $n): ?>
                <a href="<?= h($n['link']) ?>" class="notif-item-row">
                    <span class="notif-av"><?= h($n['initials']) ?></span>
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <span style="font-size: 0.8rem; font-weight: 700;">
                                <?= h($n['sender']) ?>
                                <?php if (!empty($n['unread'])): ?><span class="pulse-dot ms-1" style="width:6px;height:6px;animation:none;"></span><?php endif; ?>
                            </span>
                            <span style="font-size: 0.66rem; color: var(--solare-taupe);"><?= h($n['time']) ?></span>
                        </div>
                        <div style="font-size: 0.74rem; color: var(--solare-taupe);"><?= h($n['message']) ?></div>
                    </div>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
</header>

<main id="main-content" class="flex-grow-1">
    <?php if (!empty($flashes)): ?>
        <div class="container pt-3">
            <?php foreach ($flashes as $f): ?>
                <div class="alert alert-<?= h($f['type']) ?> alert-dismissible fade show shadow-sm border-0 rounded-3" role="alert">
                    <?= h($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
