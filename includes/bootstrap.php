<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---------------------------------------------------------------------------
// 1. Shared Helper Functions
// ---------------------------------------------------------------------------
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function truncateText(string $text, int $limit = 70): string
{
    if (strlen($text) <= $limit) {
        return $text;
    }
    return rtrim(substr($text, 0, max(0, $limit - 3))) . '...';
}

function provinceName(int $province): string
{
    return match ($province) {
        1 => 'Koshi (P1)',
        2 => 'Madhesh (P2)',
        3 => 'Bagmati (P3)',
        4 => 'Gandaki (P4)',
        5 => 'Lumbini (P5)',
        6 => 'Karnali (P6)',
        7 => 'Sudurpashchim (P7)',
        default => 'Nepal',
    };
}

function setFlash(string $type, string $message): void
{
    $_SESSION['ccn_flashes'][] = ['type' => $type, 'message' => $message];
}

function consumeFlashes(): array
{
    $flashes = $_SESSION['ccn_flashes'] ?? [];
    unset($_SESSION['ccn_flashes']);
    return $flashes;
}

function redirectTo(string $target): never
{
    header('Location: ' . $target);
    exit;
}

function renderChallengeCard(array $ch): void
{
    $skills = array_filter(array_map('trim', explode(',', (string) ($ch['required_skills'] ?? ''))));
    ?>
    <article class="ccn-card ccn-card-hover p-4 h-100 d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="solare-tag-pill"><?= h($ch['category']) ?></span>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill font-mono"><?= h($ch['track']) ?></span>
        </div>
        <h3 class="h5 fw-bold mb-2">
            <a href="challenges.php?id=<?= (int) $ch['id'] ?>" class="text-decoration-none" style="color: var(--ccn-text);">
                <?= h($ch['title']) ?>
            </a>
        </h3>
        <div class="small text-muted mb-2">
            <i class="bi bi-building me-1"></i><?= h($ch['organization_name']) ?>
            <span class="mx-1">&bull;</span>
            <i class="bi bi-geo-alt me-1"></i><?= h($ch['province_scope']) ?>
        </div>
        <p class="small text-muted flex-grow-1 mb-3"><?= h($ch['summary']) ?></p>
        <div class="d-flex flex-wrap gap-1 mb-3">
            <?php foreach (array_slice($skills, 0, 4) as $sk): ?>
                <span class="skill-chip"><?= h($sk) ?></span>
            <?php endforeach; ?>
        </div>
        <div class="border-top pt-3 d-flex justify-content-between align-items-center small">
            <div>
                <span class="fw-semibold text-success d-block"><i class="bi bi-trophy me-1"></i><?= h($ch['prize_pool']) ?></span>
                <span class="text-muted"><i class="bi bi-calendar-event me-1"></i>Due <?= h($ch['deadline']) ?></span>
            </div>
            <a href="challenges.php?id=<?= (int) $ch['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                Explore <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </article>
    <?php
}

// ---------------------------------------------------------------------------
// 2. Shared Data Catalog
// ---------------------------------------------------------------------------
$colleges = [
    ['id' => 1,  'name' => 'Pulchowk Campus (IOE)', 'short_code' => 'PULCHOWK', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Lalitpur', 'student_count' => 14, 'total_college_xp' => 4280],
    ['id' => 2,  'name' => 'Himalaya College of Engineering', 'short_code' => 'HCOE', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Lalitpur', 'student_count' => 11, 'total_college_xp' => 3150],
    ['id' => 3,  'name' => 'Kathmandu University School of Engineering', 'short_code' => 'KUSOE', 'university' => 'Kathmandu University', 'province' => 3, 'city' => 'Dhulikhel', 'student_count' => 12, 'total_college_xp' => 3490],
    ['id' => 4,  'name' => 'Thapathali Campus (IOE)', 'short_code' => 'THAPATHALI', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 9, 'total_college_xp' => 2480],
    ['id' => 5,  'name' => 'Herald College Kathmandu', 'short_code' => 'HCK', 'university' => 'University of Wolverhampton', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 15, 'total_college_xp' => 4120],
    ['id' => 6,  'name' => 'Islington College', 'short_code' => 'ISLINGTON', 'university' => 'London Metropolitan University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 10, 'total_college_xp' => 2790],
    ['id' => 7,  'name' => 'Softwarica College of IT & E-Commerce', 'short_code' => 'SOFTWARICA', 'university' => 'Coventry University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 10, 'total_college_xp' => 2960],
    ['id' => 8,  'name' => 'The British College', 'short_code' => 'TBC', 'university' => 'Leeds Beckett / UWE Bristol', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 8, 'total_college_xp' => 2310],
    ['id' => 9,  'name' => 'Paschimanchal Campus (WRC)', 'short_code' => 'WRC', 'university' => 'Tribhuvan University', 'province' => 4, 'city' => 'Pokhara', 'student_count' => 11, 'total_college_xp' => 3240],
    ['id' => 10, 'name' => 'Pokhara University School of Engineering', 'short_code' => 'PUSE', 'university' => 'Pokhara University', 'province' => 4, 'city' => 'Pokhara', 'student_count' => 7, 'total_college_xp' => 1850],
    ['id' => 11, 'name' => 'Purwanchal Campus (ERC)', 'short_code' => 'ERC', 'university' => 'Tribhuvan University', 'province' => 1, 'city' => 'Dharan', 'student_count' => 9, 'total_college_xp' => 2420],
    ['id' => 12, 'name' => 'Itahari International College', 'short_code' => 'IIC', 'university' => 'London Metropolitan University', 'province' => 1, 'city' => 'Itahari', 'student_count' => 6, 'total_college_xp' => 1590],
    ['id' => 13, 'name' => 'Janakpur Engineering College', 'short_code' => 'JEC', 'university' => 'Tribhuvan University', 'province' => 2, 'city' => 'Janakpur', 'student_count' => 8, 'total_college_xp' => 2110],
    ['id' => 14, 'name' => 'Butwal Multiple Campus', 'short_code' => 'BMC', 'university' => 'Tribhuvan University', 'province' => 5, 'city' => 'Butwal', 'student_count' => 7, 'total_college_xp' => 1960],
    ['id' => 15, 'name' => 'Mid-West University School of Engineering', 'short_code' => 'MWU', 'university' => 'Mid-West University', 'province' => 6, 'city' => 'Surkhet', 'student_count' => 6, 'total_college_xp' => 1680],
    ['id' => 16, 'name' => 'Far-Western University Faculty of Engineering', 'short_code' => 'FWU', 'university' => 'Far-Western University', 'province' => 7, 'city' => 'Mahendranagar', 'student_count' => 5, 'total_college_xp' => 1420],
];

$allSkills = [
    'PHP', 'MySQL', 'HTML5 & CSS3', 'Bootstrap 5', 'UI/UX Design', 'Figma',
    'Frontend Engineering', 'Database Design', 'Cybersecurity', 'Cloud & Linux',
    'Git & DevOps', 'Mobile Development', 'IoT & Embedded', 'Data Visualization',
    'Business Strategy', 'Technical Writing',
];

$badgesCatalog = [
    ['code' => 'CROSS_CAMPUS_PIONEER', 'name' => 'Cross-Campus Pioneer', 'description' => 'Collaborated in a verified team spanning 2+ Nepali academic institutions.', 'tier' => 'Gold', 'xp_reward' => 150],
    ['code' => 'TEAM_BUILDER', 'name' => 'Inter-College Connector', 'description' => 'Recruited complementary teammates across faculties and provinces.', 'tier' => 'Silver', 'xp_reward' => 100],
    ['code' => 'MILESTONE_STREAK', 'name' => 'Milestone Finisher', 'description' => 'Completed 100% of assigned project milestones before deadline.', 'tier' => 'Gold', 'xp_reward' => 125],
    ['code' => 'INNOVATION_HONORS', 'name' => 'Innovation Honors (A+)', 'description' => 'Achieved top review marks on a showcased inter-college prototype.', 'tier' => 'Platinum', 'xp_reward' => 250],
    ['code' => 'FIRST_SUBMISSION', 'name' => 'Prototype Launcher', 'description' => 'Published a verified project prototype in the national showcase.', 'tier' => 'Bronze', 'xp_reward' => 75],
    ['code' => 'COMMUNITY_MENTOR', 'name' => 'Ecosystem Contributor', 'description' => 'Endorsed peer projects and contributed constructive review feedback.', 'tier' => 'Silver', 'xp_reward' => 80],
];

$students = [
    1 => [
        'id' => 1, 'full_name' => 'Prashansa Gurung', 'initials' => 'PG', 'email' => 'prashansa@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2025', 'college_name' => 'Pulchowk Campus (IOE)', 'college_code' => 'PULCHOWK',
        'province' => 3, 'faculty' => 'BE Computer Engineering', 'experience_level' => 'Advanced',
        'availability_hours' => 16, 'xp_points' => 1620, 'badge_count' => 4, 'group' => 'Developers',
        'bio' => 'Systems researcher and web builder focused on Nepali community platforms and agricultural analytics dashboards.',
        'github_url' => 'https://github.com/prashansa-np',
        'skills' => ['PHP', 'MySQL', 'Data Visualization', 'Database Design', 'Technical Writing'],
        'skill_icons' => [
            ['icon' => 'bi-filetype-php', 'label' => 'PHP & Web'],
            ['icon' => 'bi-database', 'label' => 'MySQL'],
            ['icon' => 'bi-bar-chart', 'label' => 'Analytics'],
            ['icon' => 'bi-journal-text', 'label' => 'Research'],
        ],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Co-led Bridge X Innovators across Herald, Pulchowk & KU.'],
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Top-reviewed prototype architecture for rural skill bridging.'],
        ],
    ],
    2 => [
        'id' => 2, 'full_name' => 'Aarav Shrestha', 'initials' => 'AS', 'email' => 'aarav@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2026', 'college_name' => 'Herald College Kathmandu', 'college_code' => 'HCK',
        'province' => 3, 'faculty' => 'BSc (Hons) Computer Science', 'experience_level' => 'Advanced',
        'availability_hours' => 18, 'xp_points' => 1450, 'badge_count' => 3, 'group' => 'Developers',
        'bio' => 'Full-stack PHP web developer passionate about connecting Nepali college innovators across all seven provinces.',
        'github_url' => 'https://github.com/aarav-np',
        'skills' => ['PHP', 'MySQL', 'HTML5 & CSS3', 'Bootstrap 5', 'Git & DevOps'],
        'skill_icons' => [
            ['icon' => 'bi-filetype-php', 'label' => 'PHP & Web'],
            ['icon' => 'bi-database', 'label' => 'MySQL'],
            ['icon' => 'bi-palette', 'label' => 'UI/UX'],
            ['icon' => 'bi-git', 'label' => 'Git & Team'],
        ],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Co-founded Bridge X across Herald, Pulchowk & KU.'],
            ['name' => 'Inter-College Connector', 'tier' => 'Silver', 'xp_reward' => 100, 'reason' => 'Assembled a multi-college squad for Idea Studio Nepal.'],
            ['name' => 'Prototype Launcher', 'tier' => 'Bronze', 'xp_reward' => 75, 'reason' => 'Published KaushalSetu prototype workspace.'],
        ],
    ],
    3 => [
        'id' => 3, 'full_name' => 'Kiran Basnet', 'initials' => 'KB', 'email' => 'kiran.softwarica@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2025', 'college_name' => 'Softwarica College of IT & E-Commerce', 'college_code' => 'SOFTWARICA',
        'province' => 3, 'faculty' => 'BSc Ethical Hacking & Cybersecurity', 'experience_level' => 'Advanced',
        'availability_hours' => 20, 'xp_points' => 1390, 'badge_count' => 3, 'group' => 'Developers',
        'bio' => 'Application security enthusiast auditing web portals, authentication workflows, and cloud server hardening.',
        'github_url' => 'https://github.com/kiran-sec',
        'skills' => ['Cybersecurity', 'Cloud & Linux', 'PHP', 'Git & DevOps'],
        'skill_icons' => [
            ['icon' => 'bi-shield-lock', 'label' => 'AppSec'],
            ['icon' => 'bi-hdd-network', 'label' => 'Linux'],
            ['icon' => 'bi-filetype-php', 'label' => 'PHP'],
            ['icon' => 'bi-git', 'label' => 'DevOps'],
        ],
        'badges' => [
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Scored 94.8 on NagarikVerify prototype review.'],
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Led Softwarica + Butwal + FWU squad.'],
        ],
    ],
    4 => [
        'id' => 4, 'full_name' => 'Nisha Poudel', 'initials' => 'NP', 'email' => 'nisha.wrc@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2025', 'college_name' => 'Paschimanchal Campus (WRC)', 'college_code' => 'WRC',
        'province' => 4, 'faculty' => 'BE Electronics & Communication', 'experience_level' => 'Advanced',
        'availability_hours' => 16, 'xp_points' => 1320, 'badge_count' => 3, 'group' => 'Open Teams',
        'bio' => 'Embedded IoT & LoRaWAN builder from Pokhara creating rural landslide and soil telemetry systems.',
        'github_url' => 'https://github.com/nisha-iot',
        'skills' => ['IoT & Embedded', 'Cloud & Linux', 'Data Visualization', 'PHP'],
        'skill_icons' => [
            ['icon' => 'bi-cpu', 'label' => 'IoT'],
            ['icon' => 'bi-broadcast', 'label' => 'Telemetry'],
            ['icon' => 'bi-bar-chart', 'label' => 'Charts'],
            ['icon' => 'bi-cloud', 'label' => 'Cloud'],
        ],
        'badges' => [
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Scored 96.4 on PahadGuard Telemetry showcase.'],
            ['name' => 'Milestone Finisher', 'tier' => 'Gold', 'xp_reward' => 125, 'reason' => '100% milestone completion on schedule.'],
        ],
    ],
    5 => [
        'id' => 5, 'full_name' => 'Bishal Adhikari', 'initials' => 'BA', 'email' => 'bishal@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2026', 'college_name' => 'Kathmandu University School of Engineering', 'college_code' => 'KUSOE',
        'province' => 3, 'faculty' => 'BE Geomatics & Software', 'experience_level' => 'Intermediate',
        'availability_hours' => 14, 'xp_points' => 1180, 'badge_count' => 2, 'group' => 'Designers',
        'bio' => 'Product designer and frontend craftsperson bridging spatial telemetry with clean, accessible web interfaces.',
        'github_url' => 'https://github.com/bishal-ku',
        'skills' => ['UI/UX Design', 'Figma', 'HTML5 & CSS3', 'Bootstrap 5', 'Data Visualization'],
        'skill_icons' => [
            ['icon' => 'bi-palette', 'label' => 'UI/UX'],
            ['icon' => 'bi-vector-pen', 'label' => 'Figma'],
            ['icon' => 'bi-layout-wtf', 'label' => 'CSS3'],
            ['icon' => 'bi-phone', 'label' => 'Mobile UI'],
        ],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Designed editorial UI for Bridge X Innovators.'],
            ['name' => 'Ecosystem Contributor', 'tier' => 'Silver', 'xp_reward' => 80, 'reason' => 'Reviewed accessibility across 5 campus prototypes.'],
        ],
    ],
    6 => [
        'id' => 6, 'full_name' => 'Ananya Tuladhar', 'initials' => 'AT', 'email' => 'ananya.ic@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2026', 'college_name' => 'Islington College', 'college_code' => 'ISLINGTON',
        'province' => 3, 'faculty' => 'BSc (Hons) Computing', 'experience_level' => 'Intermediate',
        'availability_hours' => 14, 'xp_points' => 1040, 'badge_count' => 2, 'group' => 'Designers',
        'bio' => 'Frontend craftsman & UX strategist focused on WCAG accessibility and clear product storytelling.',
        'github_url' => 'https://github.com/ananya-ux',
        'skills' => ['Figma', 'UI/UX Design', 'HTML5 & CSS3', 'Business Strategy'],
        'skill_icons' => [
            ['icon' => 'bi-vector-pen', 'label' => 'Figma'],
            ['icon' => 'bi-universal-access', 'label' => 'A11y UX'],
            ['icon' => 'bi-code-slash', 'label' => 'Frontend'],
            ['icon' => 'bi-easel', 'label' => 'Pitch'],
        ],
        'badges' => [
            ['name' => 'Prototype Launcher', 'tier' => 'Bronze', 'xp_reward' => 75, 'reason' => 'Shipped accessible design kit for EdTech track.'],
        ],
    ],
    7 => [
        'id' => 7, 'full_name' => 'Roshan Limbu', 'initials' => 'RL', 'email' => 'roshan.erc@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2026', 'college_name' => 'Purwanchal Campus (ERC)', 'college_code' => 'ERC',
        'province' => 1, 'faculty' => 'BE Computer Engineering', 'experience_level' => 'Intermediate',
        'availability_hours' => 15, 'xp_points' => 980, 'badge_count' => 2, 'group' => 'Developers',
        'bio' => 'Mobile & web developer from Dharan building offline-first health apps for Koshi Province.',
        'github_url' => 'https://github.com/roshan-erc',
        'skills' => ['Mobile Development', 'UI/UX Design', 'PHP', 'MySQL'],
        'skill_icons' => [
            ['icon' => 'bi-phone', 'label' => 'Mobile'],
            ['icon' => 'bi-filetype-php', 'label' => 'PHP'],
            ['icon' => 'bi-database', 'label' => 'MySQL'],
            ['icon' => 'bi-palette', 'label' => 'UI/UX'],
        ],
        'badges' => [
            ['name' => 'Ecosystem Contributor', 'tier' => 'Silver', 'xp_reward' => 80, 'reason' => 'Active contributor in Koshi Health Lab challenge.'],
        ],
    ],
    8 => [
        'id' => 8, 'full_name' => 'Kabita Bista', 'initials' => 'KB', 'email' => 'kabita.mwu@campusconnect.np',
        'role' => 'student', 'joined' => 'Joined 2026', 'college_name' => 'Mid-West University School of Engineering', 'college_code' => 'MWU',
        'province' => 6, 'faculty' => 'BE Civil & Smart Infra', 'experience_level' => 'Intermediate',
        'availability_hours' => 14, 'xp_points' => 920, 'badge_count' => 2, 'group' => 'Open Teams',
        'bio' => 'Climate resilience & product strategist connecting Karnali community challenges with engineering teams.',
        'github_url' => 'https://github.com/kabita-karnali',
        'skills' => ['Business Strategy', 'Technical Writing', 'Data Visualization', 'UI/UX Design'],
        'skill_icons' => [
            ['icon' => 'bi-compass', 'label' => 'Strategy'],
            ['icon' => 'bi-journal-text', 'label' => 'Docs'],
            ['icon' => 'bi-bar-chart', 'label' => 'Data'],
            ['icon' => 'bi-palette', 'label' => 'UX'],
        ],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Field impact lead for Annapurna AgriSense.'],
        ],
    ],
];

$demoAccounts = [
    'aarav@campusconnect.np' => [
        'id' => 2, 'full_name' => 'Aarav Shrestha', 'email' => 'aarav@campusconnect.np',
        'role' => 'student', 'college_code' => 'HCK', 'college_name' => 'Herald College Kathmandu', 'xp_points' => 1450,
    ],
    'coordinator@hcoe.edu.np' => [
        'id' => 101, 'full_name' => 'Suyog Maharjan', 'email' => 'coordinator@hcoe.edu.np',
        'role' => 'college_coordinator', 'college_code' => 'HCOE', 'college_name' => 'Himalaya College of Engineering', 'xp_points' => 900,
    ],
    'admin@campusconnect.np' => [
        'id' => 102, 'full_name' => 'Bridge X Platform Admin', 'email' => 'admin@campusconnect.np',
        'role' => 'admin', 'college_code' => 'HCK', 'college_name' => 'Campus Connect Nepal', 'xp_points' => 2000,
    ],
];

$defaultChallenges = [
    1 => [
        'id' => 1, 'title' => 'CodeYatra 2.0 — Inter-University Digital Public Infra Track', 'short_title' => 'CodeYatra 2.0',
        'organization_name' => 'Himalaya College of Engineering', 'organizer_name' => 'Suyog Maharjan',
        'category' => 'FinTech & GovTech', 'wf_filter' => 'Hackathon', 'track' => 'HACKATHON', 'difficulty' => 'Advanced',
        'province_scope' => 'All 7 Provinces',
        'summary' => 'Build an interoperable 48-hour prototype streamlining municipal service delivery, digital credentialing, or cooperative payments across Nepal.',
        'description' => "Inspired by CodeYatra 2.0 Inter-University Hackathon, student teams of 2-4 from at least two different colleges collaborate to solve municipal service bottlenecks.\n\nEvaluation Criteria:\n- Technical Implementation & Security (35%)\n- Product Innovation & Usability (25%)\n- Inter-College Collaboration (20%)\n- Real-World Nepal Impact (20%)",
        'required_skills' => 'PHP, MySQL, HTML5 & CSS3, Cybersecurity, UI/UX Design',
        'prize_pool' => 'NPR 150,000 + Cloud Credits', 'short_prize' => 'NPR 150K', 'max_team_size' => 4, 'deadline' => '2027-02-20',
        'icon' => 'bi-bank2', 'tone' => 'amber',
    ],
    2 => [
        'id' => 2, 'title' => 'Idea Studio Nepal — Academic Champions Rural Skill Bridge', 'short_title' => 'Idea Studio Nepal',
        'organization_name' => 'Idea Studio Nepal', 'organizer_name' => 'Dr. Rabin Karki',
        'category' => 'EdTech', 'wf_filter' => 'Social Impact', 'track' => 'SOCIAL_IMPACT', 'difficulty' => 'Intermediate',
        'province_scope' => 'All 7 Provinces',
        'summary' => 'Design a sustainable platform connecting rural vocational graduates with verified mentorship and digital apprenticeships.',
        'description' => "Building on national vocational outreach findings, Idea Studio Nepal invites interdisciplinary student teams across 16+ colleges to design scalable digital mentoring and skill-verification portals.\n\nDeliverables include a working web prototype, user journey flow, and impact pitch deck.",
        'required_skills' => 'PHP, MySQL, UI/UX Design, Figma, Business Strategy',
        'prize_pool' => 'NPR 200,000 Seed Grant + Demo Day', 'short_prize' => 'NPR 200K', 'max_team_size' => 4, 'deadline' => '2027-02-28',
        'icon' => 'bi-mortarboard', 'tone' => 'warm',
    ],
    3 => [
        'id' => 3, 'title' => 'Himalayan Smart AgriTech & Landslide Early Warning', 'short_title' => 'Himalayan AgriTech',
        'organization_name' => 'Paschimanchal Campus (WRC) Research Cell', 'organizer_name' => 'Suyog Maharjan',
        'category' => 'AgriTech & Rural', 'wf_filter' => 'Research', 'track' => 'RESEARCH', 'difficulty' => 'Advanced',
        'province_scope' => 'Gandaki & Karnali (P4 & P6)',
        'summary' => 'Combine low-cost IoT soil moisture telemetry with web dashboards to alert hill farmers of slope instability and irrigation needs.',
        'description' => "Mid-hill districts face recurring monsoon crop loss and road blockages. Teams integrate sensor telemetry streams with clean Nepali-language SMS and web alert dashboards for rural municipalities.",
        'required_skills' => 'IoT & Embedded, PHP, MySQL, Data Visualization, Cloud & Linux',
        'prize_pool' => 'NPR 120,000 Research Fellowship', 'short_prize' => 'NPR 120K', 'max_team_size' => 4, 'deadline' => '2027-03-10',
        'icon' => 'bi-moisture', 'tone' => 'olive',
    ],
    4 => [
        'id' => 4, 'title' => 'Province 1 Rural Tele-Health Triage Assistant', 'short_title' => 'Koshi Tele-Health',
        'organization_name' => 'Purwanchal Campus & Koshi Health Lab', 'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'HealthTech', 'wf_filter' => 'Social Impact', 'track' => 'SOCIAL_IMPACT', 'difficulty' => 'Intermediate',
        'province_scope' => 'Koshi Province (P1)',
        'summary' => 'Offline-capable mobile & web symptom intake system linking rural health posts with district doctors.',
        'description' => "Health posts in eastern hill districts struggle with specialist referral delays. Create an intuitive mobile-responsive web interface with structured triage workflows and secure patient records.",
        'required_skills' => 'Mobile Development, PHP, MySQL, UI/UX Design, Cybersecurity',
        'prize_pool' => 'NPR 100,000 + Hospital Pilot', 'short_prize' => 'NPR 100K', 'max_team_size' => 4, 'deadline' => '2027-03-05',
        'icon' => 'bi-heart-pulse', 'tone' => 'clay',
    ],
    5 => [
        'id' => 5, 'title' => 'Nepal FinTech Zero-Trust Portal & Security Shield', 'short_title' => 'FinTech Shield',
        'organization_name' => 'Softwarica Cyber Defense Society', 'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'Cybersecurity', 'wf_filter' => 'Hackathon', 'track' => 'HACKATHON', 'difficulty' => 'Advanced',
        'province_scope' => 'Bagmati Province (P3)',
        'summary' => 'Monitor suspicious QR/wallet transaction spikes and enforce hardened security middleware for student-built FinTech apps.',
        'description' => "As digital QR payments surge across Nepal, student startups need practical security posture dashboards, role-based access governance, and clear audit logging.",
        'required_skills' => 'Cybersecurity, PHP, MySQL, Cloud & Linux, Git & DevOps',
        'prize_pool' => 'NPR 90,000 + Cert Vouchers', 'short_prize' => 'NPR 90K', 'max_team_size' => 3, 'deadline' => '2027-02-25',
        'icon' => 'bi-shield-check', 'tone' => 'slate',
    ],
    6 => [
        'id' => 6, 'title' => 'Micro-Hydro Smart Grid Balancing Dashboard', 'short_title' => 'Micro-Hydro Grid',
        'organization_name' => 'Kathmandu University Clean Energy Hub', 'organizer_name' => 'Suyog Maharjan',
        'category' => 'Clean Energy & Climate', 'wf_filter' => 'Research', 'track' => 'RESEARCH', 'difficulty' => 'Intermediate',
        'province_scope' => 'Bagmati & Gandaki',
        'summary' => 'Track peak evening load across community micro-hydro grids and visualize tariff balancing with interactive dashboards.',
        'description' => "Community micro-hydro plants in rural Nepal experience voltage drops during peak cooking hours. Build an accessible monitoring portal and load-scheduling planner for local operators.",
        'required_skills' => 'Data Visualization, Bootstrap 5, HTML5 & CSS3, PHP, MySQL',
        'prize_pool' => 'NPR 110,000 + Lab Mentorship', 'short_prize' => 'NPR 110K', 'max_team_size' => 4, 'deadline' => '2027-03-18',
        'icon' => 'bi-lightning-charge', 'tone' => 'gold',
    ],
    7 => [
        'id' => 7, 'title' => 'Bilingual Maithili-Nepali STEM Learning Companion', 'short_title' => 'STEM Tutor Portal',
        'organization_name' => 'Janakpur Engineering Innovation Forum', 'organizer_name' => 'Dr. Rabin Karki',
        'category' => 'EdTech', 'wf_filter' => 'Social Impact', 'track' => 'RESEARCH', 'difficulty' => 'Beginner',
        'province_scope' => 'Madhesh Province (P2)',
        'summary' => 'Accessible bilingual study portal helping SEE & +2 students explore core science concepts in Maithili and Nepali.',
        'description' => "Bridge educational language barriers in Madhesh Province using curated study guides, clean mobile-first UX, and interactive self-assessment quizzes.",
        'required_skills' => 'HTML5 & CSS3, Bootstrap 5, UI/UX Design, PHP, Technical Writing',
        'prize_pool' => 'NPR 75,000 + Incubation', 'short_prize' => 'NPR 75K', 'max_team_size' => 4, 'deadline' => '2027-03-12',
        'icon' => 'bi-book', 'tone' => 'warm',
    ],
    8 => [
        'id' => 8, 'title' => 'Kathmandu Valley EV Transit Route Planner', 'short_title' => 'Valley EV Transit',
        'organization_name' => 'Thapathali Mobility & IoT Collective', 'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'Smart Cities & IoT', 'wf_filter' => 'Hackathon', 'track' => 'HACKATHON', 'difficulty' => 'Intermediate',
        'province_scope' => 'Bagmati Province (P3)',
        'summary' => 'Organize electric microbus charging schedules and commuter wait times with live status boards and clear route maps.',
        'description' => "Safa tempos and electric buses are transforming Valley transit. Propose a scheduling & commuter ETA dashboard backed by clean relational route planning.",
        'required_skills' => 'HTML5 & CSS3, Bootstrap 5, PHP, MySQL, Data Visualization',
        'prize_pool' => 'NPR 125,000 + Civic Award', 'short_prize' => 'NPR 125K', 'max_team_size' => 4, 'deadline' => '2027-03-22',
        'icon' => 'bi-ev-station', 'tone' => 'olive',
    ],
];

$defaultPrograms = [
    ['id' => 1, 'name' => 'Bridge X National Cohort 2026', 'description' => 'Cross-university build sprint linking 16+ partner campuses across Nepal from ideation to live showcase.', 'tag' => '16 Campuses • 7 Provinces', 'icon' => 'bi-sunrise', 'tone' => 'amber', 'link' => 'challenges.php'],
    ['id' => 2, 'name' => 'CodeYatra 2.0 Inter-University Track', 'description' => '48-hour collaborative product build hosted by HCOE for civic infrastructure and student startups.', 'tag' => 'NPR 150,000 Pool • Open', 'icon' => 'bi-trophy', 'tone' => 'slate', 'link' => 'challenges.php?id=1'],
    ['id' => 3, 'name' => 'Idea Studio Academic Champions', 'description' => 'Mentorship and seed grant pathway transforming campus projects into community-ready ventures.', 'tag' => 'Seed Grant • Mentorship', 'icon' => 'bi-stars', 'tone' => 'olive', 'link' => 'challenges.php?id=2'],
];

$defaultTeams = [
    1 => [
        'id' => 1, 'challenge_id' => 2, 'name' => 'Bridge X Innovators',
        'tagline' => 'Connecting Herald, Pulchowk & KU talent for rural skill bridging',
        'needed_skills' => 'Cybersecurity, Business Strategy, Data Visualization', 'max_members' => 4,
        'members' => [
            ['id' => 2, 'full_name' => 'Aarav Shrestha', 'college_code' => 'HCK', 'role' => 'Full-Stack Web Lead'],
            ['id' => 1, 'full_name' => 'Prashansa Gurung', 'college_code' => 'PULCHOWK', 'role' => 'Data & Research Lead'],
            ['id' => 5, 'full_name' => 'Bishal Adhikari', 'college_code' => 'KUSOE', 'role' => 'UI/UX & Frontend Lead'],
        ],
        'project' => [
            'id' => 1, 'title' => 'KaushalSetu — Rural Apprenticeship & Skill Bridge',
            'abstract' => 'A collaborative mentorship and apprenticeship bridge linking vocational graduates across all 7 provinces with college mentors and verified micro-projects.',
            'category' => 'EdTech', 'tech_stack' => 'PHP 8, MySQL, HTML5 & CSS3, Bootstrap 5, Figma',
            'stage' => 'development', 'status' => 'active', 'progress_percent' => 75,
            'best_score' => null, 'best_grade' => null, 'endorsements' => 28,
            'icon' => 'bi-mortarboard', 'tone' => 'amber',
            'milestones' => [
                ['id' => 1, 'title' => 'Normalized Schema & Auth UI', 'description' => 'Design core data structure, sign-in flow, and campus onboarding screens.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 2, 'title' => 'Challenge Directory & Filters', 'description' => 'Build category, difficulty, and search views for real-world briefs.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 3, 'title' => 'Responsive Editorial + Mobile UI', 'description' => 'Craft Solare desktop layout + wireframe mobile app navigation.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 4, 'title' => 'Mentor Review & Showcase Packaging', 'description' => 'Finalize prototype documentation and team presentation board.', 'weight_points' => 25, 'status' => 'in_progress'],
            ],
            'comments' => [
                ['full_name' => 'Dr. Rabin Karki', 'college_code' => 'PULCHOWK', 'created_at' => '2026-12-10 14:20', 'comment_text' => 'Strong alignment with rural vocational needs! Clean layout and very intuitive student onboarding.'],
            ],
        ],
    ],
    2 => [
        'id' => 2, 'challenge_id' => 1, 'name' => 'Himalayan CyberGov',
        'tagline' => 'Zero-trust municipal digital services across provinces',
        'needed_skills' => 'UI/UX Design, Frontend Engineering, Business Strategy', 'max_members' => 4,
        'members' => [
            ['id' => 3, 'full_name' => 'Kiran Basnet', 'college_code' => 'SOFTWARICA', 'role' => 'Security Lead'],
            ['id' => 7, 'full_name' => 'Roshan Limbu', 'college_code' => 'ERC', 'role' => 'PHP Web Developer'],
            ['id' => 6, 'full_name' => 'Ananya Tuladhar', 'college_code' => 'ISLINGTON', 'role' => 'UX Strategist'],
        ],
        'project' => [
            'id' => 2, 'title' => 'NagarikVerify — Inter-Municipality Credential Vault',
            'abstract' => 'Tamper-evident municipal recommendation and scholarship verification portal built with strict role-based access and clean citizen UX.',
            'category' => 'FinTech & GovTech', 'tech_stack' => 'PHP, MySQL, Bootstrap 5, Cybersecurity',
            'stage' => 'evaluated', 'status' => 'active', 'progress_percent' => 100,
            'best_score' => 94.8, 'best_grade' => 'A+', 'endorsements' => 34,
            'icon' => 'bi-shield-lock', 'tone' => 'slate',
            'milestones' => [
                ['id' => 5, 'title' => 'Role-Based Auth & Audit Logging', 'description' => 'Implement clean citizen, coordinator, and admin access panels.', 'weight_points' => 50, 'status' => 'completed'],
                ['id' => 6, 'title' => 'Credential Verification Workflow', 'description' => 'Complete printable municipal verification views and testing.', 'weight_points' => 50, 'status' => 'completed'],
            ],
            'comments' => [
                ['full_name' => 'Suyog Maharjan', 'college_code' => 'HCOE', 'created_at' => '2026-12-11 10:15', 'comment_text' => 'Outstanding cross-province collaboration between Softwarica, ERC, and Islington!'],
            ],
        ],
    ],
    3 => [
        'id' => 3, 'challenge_id' => 3, 'name' => 'Annapurna AgriSense',
        'tagline' => 'IoT slope & soil telemetry for Gandaki & Karnali farmers',
        'needed_skills' => 'PHP, UI/UX Design, Technical Writing', 'max_members' => 4,
        'members' => [
            ['id' => 4, 'full_name' => 'Nisha Poudel', 'college_code' => 'WRC', 'role' => 'IoT Hardware Lead'],
            ['id' => 8, 'full_name' => 'Kabita Bista', 'college_code' => 'MWU', 'role' => 'Field Impact Strategist'],
            ['id' => 1, 'full_name' => 'Prashansa Gurung', 'college_code' => 'PULCHOWK', 'role' => 'Dashboard Engineer'],
        ],
        'project' => [
            'id' => 3, 'title' => 'PahadGuard Telemetry — Hill Slope & Moisture Alert',
            'abstract' => 'LoRaWAN soil saturation sensor network paired with web telemetry dashboards and bilingual farmer advisories across hill districts.',
            'category' => 'AgriTech & Rural', 'tech_stack' => 'IoT & Embedded, PHP Dashboard, MySQL, Data Visualization',
            'stage' => 'showcased', 'status' => 'active', 'progress_percent' => 100,
            'best_score' => 96.4, 'best_grade' => 'A+', 'endorsements' => 41,
            'icon' => 'bi-broadcast', 'tone' => 'olive',
            'milestones' => [
                ['id' => 7, 'title' => 'Soil Moisture Telemetry Calibration', 'description' => 'Calibrate field sensor nodes across Pokhara test plots.', 'weight_points' => 50, 'status' => 'completed'],
                ['id' => 8, 'title' => 'Farmer Advisory Web Dashboard', 'description' => 'Deliver clear warning cards and district rainfall status views.', 'weight_points' => 50, 'status' => 'completed'],
            ],
            'comments' => [
                ['full_name' => 'Suyog Maharjan', 'college_code' => 'HCOE', 'created_at' => '2026-12-12 09:05', 'comment_text' => 'Impressive telemetry integration between Pokhara and Surkhet campuses.'],
            ],
        ],
    ],
    4 => [
        'id' => 4, 'challenge_id' => 8, 'name' => 'Valley Mobility Draft',
        'tagline' => 'Electric microbus charging schedule & commuter wait tracker',
        'needed_skills' => 'PHP, Bootstrap 5, Data Visualization', 'max_members' => 4,
        'members' => [
            ['id' => 2, 'full_name' => 'Aarav Shrestha', 'college_code' => 'HCK', 'role' => 'Team Lead'],
        ],
        'project' => [
            'id' => 4, 'title' => 'Valley EV Transit Route Draft',
            'abstract' => 'Draft project scope for electric microbus charging schedules and commuter ETA tracking across Kathmandu Valley.',
            'category' => 'Smart Cities & IoT', 'tech_stack' => 'PHP, MySQL, Bootstrap 5',
            'stage' => 'draft', 'status' => 'draft', 'progress_percent' => 20,
            'best_score' => null, 'best_grade' => null, 'endorsements' => 4,
            'icon' => 'bi-ev-station', 'tone' => 'warm',
            'milestones' => [
                ['id' => 9, 'title' => 'Initial Route Wireframes', 'description' => 'Sketch mobile commuter cards and depot schedule board.', 'weight_points' => 100, 'status' => 'todo'],
            ],
            'comments' => [],
        ],
    ],
];

$defaultInvitations = [
    1 => [
        'id' => 1, 'team_id' => 2, 'team_name' => 'Himalayan CyberGov',
        'challenge_title' => 'CodeYatra 2.0 — Inter-University Digital Public Infra Track',
        'sender_name' => 'Kiran Basnet', 'sender_college' => 'SOFTWARICA',
        'role_tag' => 'Cross-Campus Invite • Bagmati + Koshi',
        'message' => 'Hey Aarav! Our CodeYatra 2.0 squad is looking for a strong PHP & UI architect to round out our inter-college team.',
        'status' => 'pending',
    ],
    2 => [
        'id' => 2, 'team_id' => 3, 'team_name' => 'Annapurna AgriSense',
        'challenge_title' => 'Himalayan Smart AgriTech & Landslide Early Warning',
        'sender_name' => 'Nisha Poudel', 'sender_college' => 'WRC',
        'role_tag' => 'Cross-Campus Invite • Gandaki + Karnali',
        'message' => 'Would love your feedback and frontend polish on our farmer alert portal for Gandaki & Karnali districts!',
        'status' => 'pending',
    ],
];

$defaultNotifications = [
    ['id' => 1, 'sender' => 'Prashansa Gurung', 'initials' => 'PG', 'message' => 'Invited you to join Bridge X Innovators for Idea Studio Nepal.', 'time' => '12:47 PM', 'unread' => true, 'link' => 'teams.php'],
    ['id' => 2, 'sender' => 'Kiran Basnet', 'initials' => 'KB', 'message' => 'Commented on NagarikVerify municipal portal wireframes.', 'time' => '11:20 AM', 'unread' => true, 'link' => 'workspace.php?id=2'],
    ['id' => 3, 'sender' => 'Nisha Poudel', 'initials' => 'NP', 'message' => 'Shared field telemetry notes from WRC Pokhara.', 'time' => '09:15 AM', 'unread' => false, 'link' => 'workspace.php?id=3'],
    ['id' => 4, 'sender' => 'Suyog Maharjan', 'initials' => 'SM', 'message' => 'CodeYatra 2.0 team registration deadline is approaching.', 'time' => 'Yesterday', 'unread' => false, 'link' => 'challenges.php?id=1'],
];

if (!isset($_SESSION['ccn_h_teams'])) {
    $_SESSION['ccn_h_teams'] = $defaultTeams;
}
if (!isset($_SESSION['ccn_h_invitations'])) {
    $_SESSION['ccn_h_invitations'] = $defaultInvitations;
}
if (!isset($_SESSION['ccn_h_challenges'])) {
    $_SESSION['ccn_h_challenges'] = $defaultChallenges;
}
if (!isset($_SESSION['ccn_h_notifs'])) {
    $_SESSION['ccn_h_notifs'] = $defaultNotifications;
}
if (!isset($_SESSION['ccn_h_connected'])) {
    $_SESSION['ccn_h_connected'] = [5 => true];
}

$teamsStore = &$_SESSION['ccn_h_teams'];
$invitationsStore = &$_SESSION['ccn_h_invitations'];
$challengesStore = &$_SESSION['ccn_h_challenges'];
$notifsStore = &$_SESSION['ccn_h_notifs'];
$connectedIds = &$_SESSION['ccn_h_connected'];
$currentUser = $_SESSION['ccn_user'] ?? null;

// ---------------------------------------------------------------------------
// 3. Global Header Actions (Logout & Mark Notifications Read)
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $globalAction = (string) ($_POST['action'] ?? '');
    if ($globalAction === 'logout') {
        unset($_SESSION['ccn_user']);
        setFlash('info', 'You have signed out cleanly.');
        redirectTo('index.php');
    }
    if ($globalAction === 'mark_notifs_read') {
        foreach ($notifsStore as &$n) {
            $n['unread'] = false;
        }
        unset($n);
        redirectTo((string) ($_POST['return_to'] ?? 'index.php'));
    }
}

$stats = [
    'colleges' => count($colleges),
    'provinces' => 7,
    'challenges' => count($challengesStore),
    'projects' => count($teamsStore),
];
$unreadNotifsCount = count(array_filter($notifsStore, static fn($n) => !empty($n['unread'])));
$pendingInvitesCount = count(array_filter($invitationsStore, static fn($i) => $i['status'] === 'pending'));
