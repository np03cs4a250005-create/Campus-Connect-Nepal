<?php
declare(strict_types=1);


session_start();
function h(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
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

function redirectTo(string $query): never
{
    header('Location: ' . $query);
    exit;
}

// ---------------------------------------------------------------------------
// 2. Initial Platform Catalog & Sample Data (Nepal Campuses, Challenges, Teams)
// ---------------------------------------------------------------------------
$colleges = [
    ['id' => 1, 'name' => 'Pulchowk Campus (IOE)', 'short_code' => 'PULCHOWK', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Lalitpur', 'student_count' => 14, 'total_college_xp' => 4280],
    ['id' => 2, 'name' => 'Himalaya College of Engineering', 'short_code' => 'HCOE', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Lalitpur', 'student_count' => 11, 'total_college_xp' => 3150],
    ['id' => 3, 'name' => 'Kathmandu University School of Engineering', 'short_code' => 'KUSOE', 'university' => 'Kathmandu University', 'province' => 3, 'city' => 'Dhulikhel', 'student_count' => 12, 'total_college_xp' => 3490],
    ['id' => 4, 'name' => 'Thapathali Campus (IOE)', 'short_code' => 'THAPATHALI', 'university' => 'Tribhuvan University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 9, 'total_college_xp' => 2480],
    ['id' => 5, 'name' => 'Herald College Kathmandu', 'short_code' => 'HCK', 'university' => 'University of Wolverhampton', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 15, 'total_college_xp' => 4120],
    ['id' => 6, 'name' => 'Islington College', 'short_code' => 'ISLINGTON', 'university' => 'London Metropolitan University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 10, 'total_college_xp' => 2790],
    ['id' => 7, 'name' => 'Softwarica College of IT & E-Commerce', 'short_code' => 'SOFTWARICA', 'university' => 'Coventry University', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 10, 'total_college_xp' => 2960],
    ['id' => 8, 'name' => 'The British College', 'short_code' => 'TBC', 'university' => 'Leeds Beckett / UWE Bristol', 'province' => 3, 'city' => 'Kathmandu', 'student_count' => 8, 'total_college_xp' => 2310],
    ['id' => 9, 'name' => 'Paschimanchal Campus (WRC)', 'short_code' => 'WRC', 'university' => 'Tribhuvan University', 'province' => 4, 'city' => 'Pokhara', 'student_count' => 11, 'total_college_xp' => 3240],
    ['id' => 10, 'name' => 'Pokhara University School of Engineering', 'short_code' => 'PUSE', 'university' => 'Pokhara University', 'province' => 4, 'city' => 'Pokhara', 'student_count' => 7, 'total_college_xp' => 1850],
    ['id' => 11, 'name' => 'Purwanchal Campus (ERC)', 'short_code' => 'ERC', 'university' => 'Tribhuvan University', 'province' => 1, 'city' => 'Dharan', 'student_count' => 9, 'total_college_xp' => 2420],
    ['id' => 12, 'name' => 'Itahari International College', 'short_code' => 'IIC', 'university' => 'London Metropolitan University', 'province' => 1, 'city' => 'Itahari', 'student_count' => 6, 'total_college_xp' => 1590],
    ['id' => 13, 'name' => 'Janakpur Engineering College', 'short_code' => 'JEC', 'university' => 'Tribhuvan University', 'province' => 2, 'city' => 'Janakpur', 'student_count' => 8, 'total_college_xp' => 2110],
    ['id' => 14, 'name' => 'Butwal Multiple Campus', 'short_code' => 'BMC', 'university' => 'Tribhuvan University', 'province' => 5, 'city' => 'Butwal', 'student_count' => 7, 'total_college_xp' => 1960],
    ['id' => 15, 'name' => 'Mid-West University School of Engineering', 'short_code' => 'MWU', 'university' => 'Mid-West University', 'province' => 6, 'city' => 'Surkhet', 'student_count' => 6, 'total_college_xp' => 1680],
    ['id' => 16, 'name' => 'Far-Western University Faculty of Engineering', 'short_code' => 'FWU', 'university' => 'Far-Western University', 'province' => 7, 'city' => 'Mahendranagar', 'student_count' => 5, 'total_college_xp' => 1420],
];

$allSkills = [
    'PHP',
    'MySQL',
    'HTML5 & CSS3',
    'Bootstrap 5',
    'UI/UX Design',
    'Figma',
    'Frontend Engineering',
    'Database Design',
    'Cybersecurity',
    'Cloud & Linux',
    'Git & DevOps',
    'Mobile Development',
    'IoT & Embedded',
    'Data Visualization',
    'Business Strategy',
    'Technical Writing',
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
        'id' => 1,
        'full_name' => 'Prashansa Gurung',
        'email' => 'prashansa@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Pulchowk Campus (IOE)',
        'college_code' => 'PULCHOWK',
        'province' => 3,
        'faculty' => 'BE Computer Engineering',
        'experience_level' => 'Advanced',
        'availability_hours' => 16,
        'xp_points' => 1620,
        'badge_count' => 4,
        'bio' => 'Systems researcher and web builder focused on Nepali community platforms and agricultural analytics dashboards.',
        'interests' => 'AgriTech & Rural, Civic Tech, Smart Cities',
        'github_url' => 'https://github.com/prashansa-np',
        'skills' => ['PHP', 'MySQL', 'Data Visualization', 'Database Design', 'Technical Writing'],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Co-led Bridge X Innovators across Herald, Pulchowk & KU.'],
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Top-reviewed prototype architecture for rural skill bridging.'],
        ],
    ],
    2 => [
        'id' => 2,
        'full_name' => 'Aarav Shrestha',
        'email' => 'aarav@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Herald College Kathmandu',
        'college_code' => 'HCK',
        'province' => 3,
        'faculty' => 'BSc (Hons) Computer Science',
        'experience_level' => 'Advanced',
        'availability_hours' => 18,
        'xp_points' => 1450,
        'badge_count' => 3,
        'bio' => 'Full-stack PHP web developer passionate about connecting Nepali college innovators across all seven provinces.',
        'interests' => 'FinTech, GovTech, Web Architecture, Product Design',
        'github_url' => 'https://github.com/aarav-np',
        'skills' => ['PHP', 'MySQL', 'HTML5 & CSS3', 'Bootstrap 5', 'Git & DevOps'],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Co-founded Bridge X across Herald, Pulchowk & KU.'],
            ['name' => 'Inter-College Connector', 'tier' => 'Silver', 'xp_reward' => 100, 'reason' => 'Assembled a multi-college squad for Idea Studio Nepal.'],
            ['name' => 'Prototype Launcher', 'tier' => 'Bronze', 'xp_reward' => 75, 'reason' => 'Published KaushalSetu prototype workspace.'],
        ],
    ],
    3 => [
        'id' => 3,
        'full_name' => 'Kiran Basnet',
        'email' => 'kiran.softwarica@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Softwarica College of IT & E-Commerce',
        'college_code' => 'SOFTWARICA',
        'province' => 3,
        'faculty' => 'BSc Ethical Hacking & Cybersecurity',
        'experience_level' => 'Advanced',
        'availability_hours' => 20,
        'xp_points' => 1390,
        'badge_count' => 3,
        'bio' => 'Application security enthusiast auditing web portals, authentication workflows, and cloud server hardening.',
        'interests' => 'Cybersecurity, FinTech & GovTech, Secure Web Apps',
        'github_url' => 'https://github.com/kiran-sec',
        'skills' => ['Cybersecurity', 'Cloud & Linux', 'PHP', 'Git & DevOps'],
        'badges' => [
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Scored 94.8 on NagarikVerify prototype review.'],
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Led Softwarica + Butwal + FWU squad.'],
        ],
    ],
    4 => [
        'id' => 4,
        'full_name' => 'Nisha Poudel',
        'email' => 'nisha.wrc@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Paschimanchal Campus (WRC)',
        'college_code' => 'WRC',
        'province' => 4,
        'faculty' => 'BE Electronics & Communication',
        'experience_level' => 'Advanced',
        'availability_hours' => 16,
        'xp_points' => 1320,
        'badge_count' => 3,
        'bio' => 'Embedded IoT & LoRaWAN builder from Pokhara creating rural landslide and soil telemetry systems.',
        'interests' => 'AgriTech & Rural, Clean Energy & Climate, Smart Cities & IoT',
        'github_url' => 'https://github.com/nisha-iot',
        'skills' => ['IoT & Embedded', 'Cloud & Linux', 'Data Visualization', 'PHP'],
        'badges' => [
            ['name' => 'Innovation Honors (A+)', 'tier' => 'Platinum', 'xp_reward' => 250, 'reason' => 'Scored 96.4 on PahadGuard Telemetry showcase.'],
            ['name' => 'Milestone Finisher', 'tier' => 'Gold', 'xp_reward' => 125, 'reason' => '100% milestone completion on schedule.'],
        ],
    ],
    5 => [
        'id' => 5,
        'full_name' => 'Bishal Adhikari',
        'email' => 'bishal@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Kathmandu University School of Engineering',
        'college_code' => 'KUSOE',
        'province' => 3,
        'faculty' => 'BE Geomatics & Software',
        'experience_level' => 'Intermediate',
        'availability_hours' => 14,
        'xp_points' => 1180,
        'badge_count' => 2,
        'bio' => 'Product designer and frontend craftsperson bridging spatial telemetry with clean, accessible web interfaces.',
        'interests' => 'Clean Energy & Climate, UI/UX Accessibility, Design Systems',
        'github_url' => 'https://github.com/bishal-ku',
        'skills' => ['UI/UX Design', 'Figma', 'HTML5 & CSS3', 'Bootstrap 5', 'Data Visualization'],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Designed editorial UI for Bridge X Innovators.'],
            ['name' => 'Ecosystem Contributor', 'tier' => 'Silver', 'xp_reward' => 80, 'reason' => 'Reviewed accessibility across 5 campus prototypes.'],
        ],
    ],
    6 => [
        'id' => 6,
        'full_name' => 'Ananya Tuladhar',
        'email' => 'ananya.ic@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Islington College',
        'college_code' => 'ISLINGTON',
        'province' => 3,
        'faculty' => 'BSc (Hons) Computing',
        'experience_level' => 'Intermediate',
        'availability_hours' => 14,
        'xp_points' => 1040,
        'badge_count' => 2,
        'bio' => 'Frontend craftsman & UX strategist focused on WCAG accessibility and clear product storytelling.',
        'interests' => 'EdTech, FinTech & GovTech, Design Systems',
        'github_url' => 'https://github.com/ananya-ux',
        'skills' => ['Figma', 'UI/UX Design', 'HTML5 & CSS3', 'Business Strategy'],
        'badges' => [
            ['name' => 'Prototype Launcher', 'tier' => 'Bronze', 'xp_reward' => 75, 'reason' => 'Shipped accessible design kit for EdTech track.'],
        ],
    ],
    7 => [
        'id' => 7,
        'full_name' => 'Roshan Limbu',
        'email' => 'roshan.erc@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Purwanchal Campus (ERC)',
        'college_code' => 'ERC',
        'province' => 1,
        'faculty' => 'BE Computer Engineering',
        'experience_level' => 'Intermediate',
        'availability_hours' => 15,
        'xp_points' => 980,
        'badge_count' => 2,
        'bio' => 'Mobile & web developer from Dharan building offline-first health apps for Koshi Province.',
        'interests' => 'HealthTech, EdTech, Offline-first Mobile Solutions',
        'github_url' => 'https://github.com/roshan-erc',
        'skills' => ['Mobile Development', 'UI/UX Design', 'PHP', 'MySQL'],
        'badges' => [
            ['name' => 'Ecosystem Contributor', 'tier' => 'Silver', 'xp_reward' => 80, 'reason' => 'Active contributor in Koshi Health Lab challenge.'],
        ],
    ],
    8 => [
        'id' => 8,
        'full_name' => 'Kabita Bista',
        'email' => 'kabita.mwu@campusconnect.np',
        'role' => 'student',
        'college_name' => 'Mid-West University School of Engineering',
        'college_code' => 'MWU',
        'province' => 6,
        'faculty' => 'BE Civil & Smart Infra',
        'experience_level' => 'Intermediate',
        'availability_hours' => 14,
        'xp_points' => 920,
        'badge_count' => 2,
        'bio' => 'Climate resilience & product strategist connecting Karnali community challenges with engineering teams.',
        'interests' => 'Clean Energy & Climate, HealthTech, Social Entrepreneurship',
        'github_url' => 'https://github.com/kabita-karnali',
        'skills' => ['Business Strategy', 'Technical Writing', 'Data Visualization', 'UI/UX Design'],
        'badges' => [
            ['name' => 'Cross-Campus Pioneer', 'tier' => 'Gold', 'xp_reward' => 150, 'reason' => 'Field impact lead for Annapurna AgriSense.'],
        ],
    ],
];

$demoAccounts = [
    'aarav@campusconnect.np' => [
        'id' => 2,
        'full_name' => 'Aarav Shrestha',
        'email' => 'aarav@campusconnect.np',
        'role' => 'student',
        'college_code' => 'HCK',
        'xp_points' => 1450,
    ],
    'coordinator@hcoe.edu.np' => [
        'id' => 101,
        'full_name' => 'Suyog Maharjan',
        'email' => 'coordinator@hcoe.edu.np',
        'role' => 'college_coordinator',
        'college_code' => 'HCOE',
        'xp_points' => 900,
    ],
    'admin@campusconnect.np' => [
        'id' => 102,
        'full_name' => 'Bridge X Platform Admin',
        'email' => 'admin@campusconnect.np',
        'role' => 'admin',
        'college_code' => 'HCK',
        'xp_points' => 2000,
    ],
];

$defaultChallenges = [
    1 => [
        'id' => 1,
        'title' => 'CodeYatra 2.0 — Inter-University Digital Public Infra Track',
        'organization_name' => 'Himalaya College of Engineering',
        'organizer_name' => 'Suyog Maharjan',
        'category' => 'FinTech & GovTech',
        'track' => 'HACKATHON',
        'difficulty' => 'Advanced',
        'province_scope' => 'All 7 Provinces',
        'summary' => 'Build an interoperable 48-hour prototype streamlining municipal service delivery, digital credentialing, or cooperative payments across Nepal.',
        'description' => "Inspired by CodeYatra 2.0 Inter-University Hackathon, student teams of 2-4 from at least two different colleges collaborate to solve municipal service bottlenecks.\n\nEvaluation Criteria:\n- Technical Implementation & Security (35%)\n- Product Innovation & Usability (25%)\n- Inter-College Collaboration (20%)\n- Real-World Nepal Impact (20%)",
        'required_skills' => 'PHP, MySQL, HTML5 & CSS3, Cybersecurity, UI/UX Design',
        'prize_pool' => 'NPR 150,000 + Cloud Credits',
        'max_team_size' => 4,
        'deadline' => '2027-02-20',
    ],
    2 => [
        'id' => 2,
        'title' => 'Idea Studio Nepal — Academic Champions Rural Skill Bridge',
        'organization_name' => 'Idea Studio Nepal',
        'organizer_name' => 'Dr. Rabin Karki',
        'category' => 'EdTech',
        'track' => 'SOCIAL_IMPACT',
        'difficulty' => 'Intermediate',
        'province_scope' => 'All 7 Provinces',
        'summary' => 'Design a sustainable platform connecting rural vocational graduates with verified mentorship and digital apprenticeships.',
        'description' => "Building on national vocational outreach findings, Idea Studio Nepal invites interdisciplinary student teams across 16+ colleges to design scalable digital mentoring and skill-verification portals.\n\nDeliverables include a working web prototype, user journey flow, and impact pitch deck.",
        'required_skills' => 'PHP, MySQL, UI/UX Design, Figma, Business Strategy',
        'prize_pool' => 'NPR 200,000 Seed Grant + Demo Day',
        'max_team_size' => 4,
        'deadline' => '2027-02-28',
    ],
    3 => [
        'id' => 3,
        'title' => 'Himalayan Smart AgriTech & Landslide Early Warning',
        'organization_name' => 'Paschimanchal Campus (WRC) Research Cell',
        'organizer_name' => 'Suyog Maharjan',
        'category' => 'AgriTech & Rural',
        'track' => 'RESEARCH',
        'difficulty' => 'Advanced',
        'province_scope' => 'Gandaki & Karnali (P4 & P6)',
        'summary' => 'Combine low-cost IoT soil moisture telemetry with web dashboards to alert hill farmers of slope instability and irrigation needs.',
        'description' => "Mid-hill districts face recurring monsoon crop loss and road blockages. Teams integrate sensor telemetry streams with clean Nepali-language SMS and web alert dashboards for rural municipalities.",
        'required_skills' => 'IoT & Embedded, PHP, MySQL, Data Visualization, Cloud & Linux',
        'prize_pool' => 'NPR 120,000 Research Fellowship',
        'max_team_size' => 4,
        'deadline' => '2027-03-10',
    ],
    4 => [
        'id' => 4,
        'title' => 'Province 1 Rural Tele-Health Triage Assistant',
        'organization_name' => 'Purwanchal Campus & Koshi Health Lab',
        'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'HealthTech',
        'track' => 'SOCIAL_IMPACT',
        'difficulty' => 'Intermediate',
        'province_scope' => 'Koshi Province (P1)',
        'summary' => 'Offline-capable mobile & web symptom intake system linking rural health posts with district doctors.',
        'description' => "Health posts in eastern hill districts struggle with specialist referral delays. Create an intuitive mobile-responsive web interface with structured triage workflows and secure patient records.",
        'required_skills' => 'Mobile Development, PHP, MySQL, UI/UX Design, Cybersecurity',
        'prize_pool' => 'NPR 100,000 + Hospital Pilot',
        'max_team_size' => 4,
        'deadline' => '2027-03-05',
    ],
    5 => [
        'id' => 5,
        'title' => 'Nepal FinTech Zero-Trust Portal & Security Shield',
        'organization_name' => 'Softwarica Cyber Defense Society',
        'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'Cybersecurity',
        'track' => 'HACKATHON',
        'difficulty' => 'Advanced',
        'province_scope' => 'Bagmati Province (P3)',
        'summary' => 'Monitor suspicious QR/wallet transaction spikes and enforce hardened security middleware for student-built FinTech apps.',
        'description' => "As digital QR payments surge across Nepal, student startups need practical security posture dashboards, role-based access governance, and clear audit logging.",
        'required_skills' => 'Cybersecurity, PHP, MySQL, Cloud & Linux, Git & DevOps',
        'prize_pool' => 'NPR 90,000 + Security Cert Vouchers',
        'max_team_size' => 3,
        'deadline' => '2027-02-25',
    ],
    6 => [
        'id' => 6,
        'title' => 'Micro-Hydro Smart Grid Balancing Dashboard',
        'organization_name' => 'Kathmandu University Clean Energy Hub',
        'organizer_name' => 'Suyog Maharjan',
        'category' => 'Clean Energy & Climate',
        'track' => 'RESEARCH',
        'difficulty' => 'Intermediate',
        'province_scope' => 'Bagmati & Gandaki',
        'summary' => 'Track peak evening load across community micro-hydro grids and visualize tariff balancing with interactive dashboards.',
        'description' => "Community micro-hydro plants in rural Nepal experience voltage drops during peak cooking hours. Build an accessible monitoring portal and load-scheduling planner for local operators.",
        'required_skills' => 'Data Visualization, Bootstrap 5, HTML5 & CSS3, PHP, MySQL',
        'prize_pool' => 'NPR 110,000 + Lab Mentorship',
        'max_team_size' => 4,
        'deadline' => '2027-03-18',
    ],
    7 => [
        'id' => 7,
        'title' => 'Bilingual Maithili-Nepali STEM Learning Companion',
        'organization_name' => 'Janakpur Engineering Innovation Forum',
        'organizer_name' => 'Dr. Rabin Karki',
        'category' => 'EdTech',
        'track' => 'RESEARCH',
        'difficulty' => 'Beginner',
        'province_scope' => 'Madhesh Province (P2)',
        'summary' => 'Accessible bilingual study portal helping SEE & +2 students explore core science concepts in Maithili and Nepali.',
        'description' => "Bridge educational language barriers in Madhesh Province using curated study guides, clean mobile-first UX, and interactive self-assessment quizzes.",
        'required_skills' => 'HTML5 & CSS3, Bootstrap 5, UI/UX Design, PHP, Technical Writing',
        'prize_pool' => 'NPR 75,000 + EdTech Incubation',
        'max_team_size' => 4,
        'deadline' => '2027-03-12',
    ],
    8 => [
        'id' => 8,
        'title' => 'Kathmandu Valley EV Transit Route Planner',
        'organization_name' => 'Thapathali Mobility & IoT Collective',
        'organizer_name' => 'Bridge X Platform Admin',
        'category' => 'Smart Cities & IoT',
        'track' => 'HACKATHON',
        'difficulty' => 'Intermediate',
        'province_scope' => 'Bagmati Province (P3)',
        'summary' => 'Organize electric microbus charging schedules and commuter wait times with live status boards and clear route maps.',
        'description' => "Safa tempos and electric buses are transforming Valley transit. Propose a scheduling & commuter ETA dashboard backed by clean relational route planning.",
        'required_skills' => 'HTML5 & CSS3, Bootstrap 5, PHP, MySQL, Data Visualization',
        'prize_pool' => 'NPR 125,000 + Civic Tech Award',
        'max_team_size' => 4,
        'deadline' => '2027-03-22',
    ],
];

$defaultTeams = [
    1 => [
        'id' => 1,
        'challenge_id' => 2,
        'name' => 'Bridge X Innovators',
        'tagline' => 'Connecting Herald, Pulchowk & KU talent for rural skill bridging',
        'needed_skills' => 'Cybersecurity, Business Strategy, Data Visualization',
        'max_members' => 4,
        'members' => [
            ['id' => 2, 'full_name' => 'Aarav Shrestha', 'college_code' => 'HCK', 'role' => 'Full-Stack Web Lead'],
            ['id' => 1, 'full_name' => 'Prashansa Gurung', 'college_code' => 'PULCHOWK', 'role' => 'Data & Research Lead'],
            ['id' => 5, 'full_name' => 'Bishal Adhikari', 'college_code' => 'KUSOE', 'role' => 'UI/UX & Frontend Lead'],
        ],
        'project' => [
            'id' => 1,
            'title' => 'KaushalSetu — Rural Apprenticeship & Skill Bridge',
            'abstract' => 'A collaborative mentorship and apprenticeship bridge linking vocational graduates across all 7 provinces with college mentors and verified micro-projects.',
            'category' => 'EdTech',
            'tech_stack' => 'PHP 8, MySQL, HTML5 & CSS3, Bootstrap 5, Figma',
            'stage' => 'development',
            'progress_percent' => 75,
            'best_score' => null,
            'best_grade' => null,
            'endorsements' => 28,
            'milestones' => [
                ['id' => 1, 'title' => 'Normalized Schema & Auth UI', 'description' => 'Design core data structure, sign-in flow, and campus onboarding screens.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 2, 'title' => 'Challenge Directory & Filters', 'description' => 'Build category, difficulty, and search views for real-world briefs.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 3, 'title' => 'Responsive Editorial UI System', 'description' => 'Craft WCAG-accessible Solare layout, dark mode, and mobile navigation.', 'weight_points' => 25, 'status' => 'completed'],
                ['id' => 4, 'title' => 'Mentor Review & Showcase Packaging', 'description' => 'Finalize prototype documentation and team presentation board.', 'weight_points' => 25, 'status' => 'in_progress'],
            ],
            'comments' => [
                ['full_name' => 'Dr. Rabin Karki', 'college_code' => 'PULCHOWK', 'created_at' => '2026-12-10 14:20', 'comment_text' => 'Strong alignment with rural vocational needs! Clean layout and very intuitive student onboarding.'],
            ],
        ],
    ],
    2 => [
        'id' => 2,
        'challenge_id' => 1,
        'name' => 'Himalayan CyberGov',
        'tagline' => 'Zero-trust municipal digital services across provinces',
        'needed_skills' => 'UI/UX Design, Frontend Engineering, Business Strategy',
        'max_members' => 4,
        'members' => [
            ['id' => 3, 'full_name' => 'Kiran Basnet', 'college_code' => 'SOFTWARICA', 'role' => 'Security Lead'],
            ['id' => 7, 'full_name' => 'Roshan Limbu', 'college_code' => 'ERC', 'role' => 'PHP Web Developer'],
            ['id' => 6, 'full_name' => 'Ananya Tuladhar', 'college_code' => 'ISLINGTON', 'role' => 'UX Strategist'],
        ],
        'project' => [
            'id' => 2,
            'title' => 'NagarikVerify — Inter-Municipality Credential Vault',
            'abstract' => 'Tamper-evident municipal recommendation and scholarship verification portal built with strict role-based access and clean citizen UX.',
            'category' => 'FinTech & GovTech',
            'tech_stack' => 'PHP, MySQL, Bootstrap 5, Cybersecurity',
            'stage' => 'evaluated',
            'progress_percent' => 100,
            'best_score' => 94.8,
            'best_grade' => 'A+',
            'endorsements' => 34,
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
        'id' => 3,
        'challenge_id' => 3,
        'name' => 'Annapurna AgriSense',
        'tagline' => 'IoT slope & soil telemetry for Gandaki & Karnali farmers',
        'needed_skills' => 'PHP, UI/UX Design, Technical Writing',
        'max_members' => 4,
        'members' => [
            ['id' => 4, 'full_name' => 'Nisha Poudel', 'college_code' => 'WRC', 'role' => 'IoT Hardware Lead'],
            ['id' => 8, 'full_name' => 'Kabita Bista', 'college_code' => 'MWU', 'role' => 'Field Impact Strategist'],
            ['id' => 1, 'full_name' => 'Prashansa Gurung', 'college_code' => 'PULCHOWK', 'role' => 'Dashboard Engineer'],
        ],
        'project' => [
            'id' => 3,
            'title' => 'PahadGuard Telemetry — Hill Slope & Moisture Alert',
            'abstract' => 'LoRaWAN soil saturation sensor network paired with web telemetry dashboards and bilingual farmer advisories across hill districts.',
            'category' => 'AgriTech & Rural',
            'tech_stack' => 'IoT & Embedded, PHP Dashboard, MySQL, Data Visualization',
            'stage' => 'showcased',
            'progress_percent' => 100,
            'best_score' => 96.4,
            'best_grade' => 'A+',
            'endorsements' => 41,
            'milestones' => [
                ['id' => 7, 'title' => 'Soil Moisture Telemetry Calibration', 'description' => 'Calibrate field sensor nodes across Pokhara test plots.', 'weight_points' => 50, 'status' => 'completed'],
                ['id' => 8, 'title' => 'Farmer Advisory Web Dashboard', 'description' => 'Deliver clear warning cards and district rainfall status views.', 'weight_points' => 50, 'status' => 'completed'],
            ],
            'comments' => [
                ['full_name' => 'Suyog Maharjan', 'college_code' => 'HCOE', 'created_at' => '2026-12-12 09:05', 'comment_text' => 'Impressive telemetry integration between Pokhara and Surkhet campuses.'],
            ],
        ],
    ],
];

$defaultInvitations = [
    1 => [
        'id' => 1,
        'team_id' => 2,
        'team_name' => 'Himalayan CyberGov',
        'challenge_title' => 'CodeYatra 2.0 — Inter-University Digital Public Infra Track',
        'sender_name' => 'Kiran Basnet',
        'sender_college' => 'SOFTWARICA',
        'role_tag' => 'Cross-Campus Invite • Bagmati + Koshi',
        'message' => 'Hey Aarav! Our CodeYatra 2.0 squad is looking for a strong PHP & UI architect to round out our inter-college team.',
        'status' => 'pending',
    ],
    2 => [
        'id' => 2,
        'team_id' => 3,
        'team_name' => 'Annapurna AgriSense',
        'challenge_title' => 'Himalayan Smart AgriTech & Landslide Early Warning',
        'sender_name' => 'Nisha Poudel',
        'sender_college' => 'WRC',
        'role_tag' => 'Cross-Campus Invite • Gandaki + Karnali',
        'message' => 'Would love your feedback and frontend polish on our farmer alert portal for Gandaki & Karnali districts!',
        'status' => 'pending',
    ],
];

// Initialize session-backed interactive state for smooth UI/UX navigation
if (!isset($_SESSION['ccn_teams'])) {
    $_SESSION['ccn_teams'] = $defaultTeams;
}
if (!isset($_SESSION['ccn_invitations'])) {
    $_SESSION['ccn_invitations'] = $defaultInvitations;
}
if (!isset($_SESSION['ccn_challenges'])) {
    $_SESSION['ccn_challenges'] = $defaultChallenges;
}

$teamsStore = &$_SESSION['ccn_teams'];
$invitationsStore = &$_SESSION['ccn_invitations'];
$challengesStore = &$_SESSION['ccn_challenges'];
$currentUser = $_SESSION['ccn_user'] ?? null;

// ---------------------------------------------------------------------------
// 3. Handle Basic PHP POST Interactions (Auth, Teams, Endorsements, Kanban)
// ---------------------------------------------------------------------------
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'demo_login') {
        $email = (string) ($_POST['demo_email'] ?? '');
        if (isset($demoAccounts[$email])) {
            $_SESSION['ccn_user'] = $demoAccounts[$email];
            setFlash('success', 'Signed in as ' . $demoAccounts[$email]['full_name'] . ' (' . $demoAccounts[$email]['college_code'] . ').');
            redirectTo('?page=home');
        }
        setFlash('danger', 'Demo account not found.');
        redirectTo('?page=login');
    }

    if ($action === 'login') {
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        if ($email === '' || $password === '') {
            setFlash('warning', 'Please enter both your academic email and password.');
            redirectTo('?page=login');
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
                'xp_points' => 500,
            ];
        }
        setFlash('success', 'Welcome back to Campus Connect Nepal!');
        redirectTo('?page=home');
    }

    if ($action === 'register') {
        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $collegeId = (int) ($_POST['college_id'] ?? 0);
        $collegeCode = 'HCK';
        foreach ($colleges as $col) {
            if ($col['id'] === $collegeId) {
                $collegeCode = $col['short_code'];
                break;
            }
        }
        if ($fullName === '' || $email === '') {
            setFlash('warning', 'Please complete all required registration fields.');
            redirectTo('?page=register');
        }
        $_SESSION['ccn_user'] = [
            'id' => 2,
            'full_name' => $fullName,
            'email' => $email,
            'role' => 'student',
            'college_code' => $collegeCode,
            'xp_points' => 100,
        ];
        setFlash('success', 'Account created! Welcome to Campus Connect Nepal, ' . $fullName . ' (+100 Starter XP).');
        redirectTo('?page=home');
    }

    if ($action === 'logout') {
        unset($_SESSION['ccn_user']);
        setFlash('info', 'You have signed out cleanly.');
        redirectTo('?page=home');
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
        redirectTo('?page=teams');
    }

    if ($action === 'create_team') {
        $challengeId = (int) ($_POST['challenge_id'] ?? 1);
        $teamName = trim((string) ($_POST['name'] ?? ''));
        $projectTitle = trim((string) ($_POST['project_title'] ?? ''));
        $projectAbstract = trim((string) ($_POST['project_abstract'] ?? ''));
        $neededSkills = trim((string) ($_POST['needed_skills'] ?? 'PHP, UI/UX Design'));
        $maxMembers = max(2, min(6, (int) ($_POST['max_members'] ?? 4)));

        if ($teamName !== '' && $projectTitle !== '') {
            $newId = max(array_keys($teamsStore)) + 1;
            $leaderName = $currentUser['full_name'] ?? 'Aarav Shrestha';
            $leaderCollege = $currentUser['college_code'] ?? 'HCK';
            $chCat = $challengesStore[$challengeId]['category'] ?? 'EdTech';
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
                    'abstract' => $projectAbstract !== '' ? $projectAbstract : 'Inter-college prototype workspace initialized for ' . $teamName . '.',
                    'category' => $chCat,
                    'tech_stack' => $neededSkills !== '' ? $neededSkills : 'PHP, Bootstrap 5, MySQL',
                    'stage' => 'ideation',
                    'progress_percent' => 0,
                    'best_score' => null,
                    'best_grade' => null,
                    'endorsements' => 1,
                    'milestones' => [
                        ['id' => $newId * 10 + 1, 'title' => 'Problem Discovery & Wireframes', 'description' => 'Align cross-campus requirements and initial UI/UX layout.', 'weight_points' => 30, 'status' => 'todo'],
                        ['id' => $newId * 10 + 2, 'title' => 'Core Prototype Implementation', 'description' => 'Build key interactive flows and relational data models.', 'weight_points' => 40, 'status' => 'todo'],
                        ['id' => $newId * 10 + 3, 'title' => 'Campus Demo & Showcase Prep', 'description' => 'Finalize documentation and publish in Student Showcase.', 'weight_points' => 30, 'status' => 'todo'],
                    ],
                    'comments' => [],
                ],
            ];
            setFlash('success', 'Team "' . $teamName . '" created with starter workspace and 3 milestones!');
            redirectTo('?page=workspace&id=' . $newId);
        }
        setFlash('warning', 'Please enter a team name and prototype title.');
        redirectTo('?page=teams');
    }

    if ($action === 'endorse_project') {
        $teamId = (int) ($_POST['team_id'] ?? 0);
        $returnTo = (string) ($_POST['return_to'] ?? '?page=showcase');
        if (isset($teamsStore[$teamId])) {
            $teamsStore[$teamId]['project']['endorsements']++;
            setFlash('success', 'Endorsed "' . $teamsStore[$teamId]['project']['title'] . '"!');
        }
        redirectTo($returnTo);
    }

    if ($action === 'move_milestone') {
        $teamId = (int) ($_POST['team_id'] ?? 0);
        $msId = (int) ($_POST['milestone_id'] ?? 0);
        $newStatus = (string) ($_POST['status'] ?? 'todo');
        if (isset($teamsStore[$teamId]) && in_array($newStatus, ['todo', 'in_progress', 'completed'], true)) {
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
        redirectTo('?page=workspace&id=' . $teamId);
    }

    if ($action === 'add_milestone') {
        $teamId = (int) ($_POST['team_id'] ?? 0);
        $title = trim((string) ($_POST['title'] ?? ''));
        $weight = max(5, min(100, (int) ($_POST['weight_points'] ?? 20)));
        if (isset($teamsStore[$teamId]) && $title !== '') {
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
        redirectTo('?page=workspace&id=' . $teamId);
    }

    if ($action === 'add_comment') {
        $teamId = (int) ($_POST['team_id'] ?? 0);
        $commentText = trim((string) ($_POST['comment_text'] ?? ''));
        if (isset($teamsStore[$teamId]) && $commentText !== '') {
            $teamsStore[$teamId]['project']['comments'][] = [
                'full_name' => $currentUser['full_name'] ?? 'Guest Reviewer',
                'college_code' => $currentUser['college_code'] ?? 'NEPAL',
                'created_at' => date('Y-m-d H:i'),
                'comment_text' => $commentText,
            ];
            setFlash('success', 'Review comment posted.');
        }
        redirectTo('?page=workspace&id=' . $teamId);
    }
}

// ---------------------------------------------------------------------------
// 4. Routing & View Preparation (Pure PHP)
// ---------------------------------------------------------------------------
$allowedPages = ['home', 'challenges', 'challenge', 'teams', 'workspace', 'showcase', 'leaderboard', 'portfolio', 'login', 'register'];
$page = (string) ($_GET['page'] ?? 'home');
if (!in_array($page, $allowedPages, true)) {
    $page = 'home';
}

$isHomePage = ($page === 'home');
$flashes = consumeFlashes();

$pendingInvitesCount = count(array_filter($invitationsStore, static fn($i) => $i['status'] === 'pending'));

$stats = [
    'colleges' => count($colleges),
    'provinces' => 7,
    'challenges' => count($challengesStore),
    'projects' => count($teamsStore),
];

$pageTitles = [
    'home' => 'Campus Connect Nepal — Inter-College Innovation Platform',
    'challenges' => 'Innovation Challenges — Campus Connect Nepal',
    'challenge' => 'Challenge Details — Campus Connect Nepal',
    'teams' => 'Inter-College Teams & Invitations — Campus Connect Nepal',
    'workspace' => 'Team Workspace — Campus Connect Nepal',
    'showcase' => 'Student Project Showcase — Campus Connect Nepal',
    'leaderboard' => 'Nepal Inter-College Leaderboard — Campus Connect Nepal',
    'portfolio' => 'Student Portfolio & Badges — Campus Connect Nepal',
    'login' => 'Sign In — Campus Connect Nepal',
    'register' => 'Join Campus Connect Nepal',
];
$pageTitle = $pageTitles[$page] ?? $pageTitles['home'];

$navActive = static function (string $target) use ($page): string {
    if ($target === 'challenges' && ($page === 'challenges' || $page === 'challenge')) {
        return 'active';
    }
    if ($target === 'teams' && ($page === 'teams' || $page === 'workspace')) {
        return 'active';
    }
    if ($target === 'leaderboard' && ($page === 'leaderboard' || $page === 'portfolio')) {
        return 'active';
    }
    return $page === $target ? 'active' : '';
};

// Helper to render a Challenge Card using exact original markup
function renderChallengeCard(array $ch): void
{
    $skills = array_filter(array_map('trim', explode(',', (string) ($ch['required_skills'] ?? ''))));
    ?>
    <article class="ccn-card ccn-card-hover p-4 h-100 d-flex flex-column">
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
            <span class="solare-tag-pill">
                <?= h($ch['category']) ?>
            </span>
            <span class="badge bg-secondary-subtle text-secondary rounded-pill font-mono">
                <?= h($ch['track']) ?>
            </span>
        </div>

        <h3 class="h5 fw-bold mb-2">
            <a href="?page=challenge&amp;id=<?= (int) $ch['id'] ?>" class="text-decoration-none"
                style="color: var(--ccn-text);">
                <?= h($ch['title']) ?>
            </a>
        </h3>

        <div class="small text-muted mb-2">
            <i class="bi bi-building me-1"></i><?= h($ch['organization_name']) ?>
            <span class="mx-1">&bull;</span>
            <i class="bi bi-geo-alt me-1"></i><?= h($ch['province_scope']) ?>
        </div>

        <p class="small text-muted flex-grow-1 mb-3">
            <?= h($ch['summary']) ?>
        </p>

        <div class="d-flex flex-wrap gap-1 mb-3">
            <?php foreach (array_slice($skills, 0, 4) as $sk): ?>
                <span class="skill-chip"><?= h($sk) ?></span>
            <?php endforeach; ?>
        </div>

        <div class="border-top pt-3 d-flex justify-content-between align-items-center small">
            <div>
                <span class="fw-semibold text-success d-block"><i
                        class="bi bi-trophy me-1"></i><?= h($ch['prize_pool']) ?></span>
                <span class="text-muted"><i class="bi bi-calendar-event me-1"></i>Due <?= h($ch['deadline']) ?></span>
            </div>
            <a href="?page=challenge&amp;id=<?= (int) $ch['id'] ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                Explore <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </article>
    <?php
}
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= h($pageTitle) ?></title>
    <meta name="description"
        content="Connect across 16+ Nepal colleges, discover real-world innovation challenges, form inter-college teams, and showcase verified student prototypes.">

    <script>
        (function () {
            var saved = localStorage.getItem('ccn_theme') || 'light';
            document.documentElement.setAttribute('data-theme', saved);
            document.documentElement.classList.add('solare-js');
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,SOFT,WONK,wght@0,9..144,0..100,0..1,200..900;1,9..144,0..100,0..1,200..900&family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@500;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        /* ============================================================================
   Campus Connect Nepal — Bridge X Design System (Bootstrap 5 Enhanced)
   ============================================================================ */

        :root {
            --ccn-primary: #1d63dc;
            --ccn-primary-dark: #1449a8;
            --ccn-teal: #0d9488;
            --ccn-amber: #f59e0b;
            --ccn-indigo: #4f46e5;
            --ccn-bg: #f6f8fc;
            --ccn-surface: #ffffff;
            --ccn-surface-2: #f1f5f9;
            --ccn-border: #e2e8f0;
            --ccn-text: #0f172a;
            --ccn-muted: #475569;
            --ccn-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.08);
            --ccn-shadow-hover: 0 18px 40px -12px rgba(29, 99, 220, 0.18);
            --ccn-radius: 16px;
        }

        [data-theme="dark"] {
            --ccn-bg: #0b1120;
            --ccn-surface: #111a2e;
            --ccn-surface-2: #19243d;
            --ccn-border: #253352;
            --ccn-text: #f1f5f9;
            --ccn-muted: #94a3b8;
            --ccn-shadow: 0 12px 32px -12px rgba(0, 0, 0, 0.55);
            --ccn-shadow-hover: 0 20px 42px -12px rgba(29, 99, 220, 0.32);
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--ccn-bg);
            color: var(--ccn-text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: background-color 0.25s ease, color 0.25s ease;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        .brand-title {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            letter-spacing: -0.02em;
        }

        .font-mono {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
        }

        .skip-link {
            position: absolute;
            left: -9999px;
            top: 0;
            background: var(--ccn-primary);
            color: #fff;
            padding: 0.6rem 1rem;
            z-index: 2000;
            border-radius: 0 0 8px 0;
        }

        .skip-link:focus {
            left: 0.5rem;
            top: 0.5rem;
        }

        /* Navbar */
        .ccn-navbar {
            background: rgba(255, 255, 255, 0.88);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--ccn-border);
            transition: background-color 0.25s ease;
        }

        [data-theme="dark"] .ccn-navbar {
            background: rgba(11, 17, 32, 0.88);
        }

        .ccn-navbar .nav-link {
            color: var(--ccn-muted);
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.42rem 0.65rem;
            border-radius: 10px;
            white-space: nowrap;
            transition: all 0.2s ease;
        }

        @media (min-width: 992px) and (max-width: 1399.98px) {
            .ccn-navbar .nav-link {
                font-size: 0.84rem;
                padding: 0.38rem 0.48rem;
            }
        }

        .ccn-navbar .btn,
        .ccn-navbar .navbar-brand {
            white-space: nowrap;
        }

        .ccn-navbar .nav-link:hover,
        .ccn-navbar .nav-link.active {
            color: var(--ccn-primary);
            background: rgba(29, 99, 220, 0.08);
        }

        .brand-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, var(--ccn-primary), var(--ccn-teal));
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            box-shadow: 0 6px 18px rgba(29, 99, 220, 0.35);
        }

        /* Surface Cards */
        .ccn-card {
            background: var(--ccn-surface);
            border: 1px solid var(--ccn-border);
            border-radius: var(--ccn-radius);
            box-shadow: var(--ccn-shadow);
            transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.24s ease, border-color 0.24s ease;
        }

        .ccn-card-hover:hover {
            transform: translateY(-4px);
            box-shadow: var(--ccn-shadow-hover);
            border-color: rgba(29, 99, 220, 0.38);
        }

        .ccn-surface-subtle {
            background: var(--ccn-surface-2);
            border: 1px solid var(--ccn-border);
            border-radius: 12px;
        }

        [data-theme="dark"] .form-control,
        [data-theme="dark"] .form-select {
            background-color: #162139;
            border-color: var(--ccn-border);
            color: var(--ccn-text);
        }

        [data-theme="dark"] .table {
            color: var(--ccn-text);
            --bs-table-bg: transparent;
            --bs-table-striped-bg: rgba(255, 255, 255, 0.03);
            --bs-table-border-color: var(--ccn-border);
        }

        [data-theme="dark"] .text-muted {
            color: var(--ccn-muted) !important;
        }

        /* Skill Badges & Tags */
        .skill-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.28rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            background: rgba(29, 99, 220, 0.1);
            color: var(--ccn-primary);
            border: 1px solid rgba(29, 99, 220, 0.16);
        }

        [data-theme="dark"] .skill-chip {
            color: #93c5fd;
            background: rgba(29, 99, 220, 0.2);
        }

        .skill-chip-teal {
            background: rgba(13, 148, 136, 0.12);
            color: #0f766e;
            border-color: rgba(13, 148, 136, 0.24);
        }

        [data-theme="dark"] .skill-chip-teal {
            color: #5eead4;
        }

        .skill-chip-amber {
            background: rgba(245, 158, 11, 0.14);
            color: #b45309;
            border-color: rgba(245, 158, 11, 0.28);
        }

        [data-theme="dark"] .skill-chip-amber {
            color: #fcd34d;
        }

        .stat-kpi {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1.1;
            background: linear-gradient(135deg, var(--ccn-primary), var(--ccn-teal));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Score Pill */
        .match-score-pill {
            font-family: 'JetBrains Mono', monospace;
            font-size: 1.05rem;
            font-weight: 700;
            padding: 0.45rem 0.85rem;
            border-radius: 12px;
            background: linear-gradient(135deg, rgba(13, 148, 136, 0.15), rgba(29, 99, 220, 0.15));
            color: var(--ccn-teal);
            border: 1px solid rgba(13, 148, 136, 0.3);
        }

        [data-theme="dark"] .match-score-pill {
            color: #5eead4;
        }

        /* Kanban Columns */
        .kanban-col {
            background: var(--ccn-surface-2);
            border: 1px solid var(--ccn-border);
            border-radius: 14px;
            padding: 1rem;
            min-height: 260px;
        }

        .milestone-card {
            background: var(--ccn-surface);
            border: 1px solid var(--ccn-border);
            border-radius: 12px;
            padding: 0.9rem;
            margin-bottom: 0.75rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .milestone-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--ccn-shadow);
        }

        /* Status Pulse Dot */
        .pulse-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            display: inline-block;
            background: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7);
            animation: pulseRing 2s infinite;
        }

        @keyframes pulseRing {
            0% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.6);
            }

            70% {
                box-shadow: 0 0 0 8px rgba(16, 185, 129, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(16, 185, 129, 0);
            }
        }

        @media (prefers-reduced-motion: reduce) {
            * {
                animation-duration: 0.01ms !important;
                transition-duration: 0.01ms !important;
            }
        }

        /* ============================================================================
   Solare — Nikolas Type Inspired Global Editorial Design System (.ccn-solare)
   ============================================================================ */

        .ccn-solare {
            --solare-beige: #ece4d5;
            --solare-beige-light: #f3ebda;
            --solare-parchment: #f0ece0;
            --solare-golden: #ffaf37;
            --solare-golden-deep: #b86c08;
            --solare-ink: #563e3b;
            --solare-ink-soft: #5c5752;
            --solare-taupe: #7a6d67;
            --solare-foot: #414648;
            --solare-hairline: rgba(86, 62, 59, 0.16);
            --solare-card-bg: rgba(249, 244, 234, 0.88);
            --solare-pill-bg: rgba(191, 148, 85, 0.22);

            --ccn-primary: #b86c08;
            --ccn-primary-dark: #8e5002;
            --ccn-teal: #7c5832;
            --ccn-bg: var(--solare-beige);
            --ccn-surface: var(--solare-beige-light);
            --ccn-surface-2: #eae0cd;
            --ccn-border: rgba(86, 62, 59, 0.15);
            --ccn-text: var(--solare-ink);
            --ccn-muted: var(--solare-taupe);
            --ccn-shadow: 0 18px 42px -18px rgba(86, 62, 59, 0.14);
            --ccn-shadow-hover: 0 26px 56px -18px rgba(184, 108, 8, 0.24);
            background-color: var(--solare-beige);
            color: var(--solare-ink);
        }

        [data-theme="dark"] .ccn-solare {
            --solare-beige: #181411;
            --solare-beige-light: #221c18;
            --solare-parchment: #1d1814;
            --solare-golden: #ffaf37;
            --solare-golden-deep: #ffbe5c;
            --solare-ink: #f5ede0;
            --solare-ink-soft: #dcd0c0;
            --solare-taupe: #b3a496;
            --solare-foot: #111314;
            --solare-hairline: rgba(255, 224, 178, 0.14);
            --solare-card-bg: rgba(34, 28, 24, 0.92);
            --solare-pill-bg: rgba(255, 175, 55, 0.16);

            --ccn-primary: #ffaf37;
            --ccn-primary-dark: #e6951d;
            --ccn-bg: var(--solare-beige);
            --ccn-surface: var(--solare-beige-light);
            --ccn-surface-2: #2b231e;
            --ccn-border: rgba(255, 224, 178, 0.14);
            --ccn-text: var(--solare-ink);
            --ccn-muted: var(--solare-taupe);
        }

        .ccn-solare h1,
        .ccn-solare h2,
        .ccn-solare h3,
        .ccn-solare .brand-title {
            font-family: 'Fraunces', Georgia, serif;
            color: var(--solare-ink);
        }

        .ccn-solare .stat-kpi {
            font-family: 'Fraunces', Georgia, serif;
            font-variation-settings: "wght" 560, "SOFT" 55, "opsz" 72;
            background: linear-gradient(135deg, var(--solare-ink), var(--solare-golden-deep));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        [data-theme="dark"] .ccn-solare .stat-kpi {
            background: linear-gradient(135deg, #fff4df, var(--solare-golden));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Navbar on Solare Theme */
        .ccn-solare .ccn-navbar {
            background: rgba(240, 236, 224, 0.86);
            border-bottom: 1px solid var(--solare-hairline);
        }

        [data-theme="dark"] .ccn-solare .ccn-navbar {
            background: rgba(24, 20, 17, 0.88);
        }

        .ccn-solare .brand-title {
            font-variation-settings: "wght" 520, "SOFT" 45, "opsz" 32;
        }

        .ccn-solare .brand-mark {
            background: linear-gradient(135deg, #ffaf37, #b86c08);
            box-shadow: 0 8px 20px -6px rgba(255, 175, 55, 0.55);
        }

        .ccn-solare .navbar-brand small {
            color: var(--solare-golden-deep) !important;
        }

        .ccn-solare .ccn-navbar .nav-link {
            color: var(--solare-ink-soft);
        }

        .ccn-solare .ccn-navbar .nav-link:hover,
        .ccn-solare .ccn-navbar .nav-link.active {
            color: var(--solare-ink);
            background: var(--solare-pill-bg);
        }

        .ccn-solare .dropdown-menu {
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline) !important;
            color: var(--solare-ink);
        }

        .ccn-solare .dropdown-item {
            color: var(--solare-ink);
        }

        .ccn-solare .dropdown-item:hover {
            background: var(--solare-pill-bg);
        }

        /* Global Solare Buttons, Utility Accents & Forms */
        .ccn-solare .text-primary {
            color: var(--solare-golden-deep) !important;
        }

        .ccn-solare .bg-primary-subtle {
            background-color: var(--solare-pill-bg) !important;
            color: var(--solare-golden-deep) !important;
        }

        .ccn-solare .btn-primary {
            background-color: var(--solare-ink);
            border-color: var(--solare-ink);
            color: #fffaf0;
        }

        .ccn-solare .btn-primary:hover,
        .ccn-solare .btn-primary:focus {
            background-color: var(--solare-golden-deep);
            border-color: var(--solare-golden-deep);
            color: #fff;
        }

        [data-theme="dark"] .ccn-solare .btn-primary {
            background-color: var(--solare-golden);
            border-color: var(--solare-golden);
            color: #1f1712;
        }

        [data-theme="dark"] .ccn-solare .btn-primary:hover {
            background-color: #ffc15e;
            border-color: #ffc15e;
            color: #1f1712;
        }

        .ccn-solare .btn-outline-primary {
            color: var(--solare-ink);
            border-color: var(--solare-hairline);
        }

        .ccn-solare .btn-outline-primary:hover {
            background-color: var(--solare-pill-bg);
            border-color: var(--solare-golden);
            color: var(--solare-ink);
        }

        .ccn-solare .btn-outline-secondary {
            color: var(--solare-ink-soft);
            border-color: var(--solare-hairline);
        }

        .ccn-solare .btn-outline-secondary:hover {
            background-color: var(--solare-pill-bg);
            border-color: var(--solare-ink-soft);
            color: var(--solare-ink);
        }

        .ccn-solare .form-control,
        .ccn-solare .form-select,
        .ccn-solare .input-group-text {
            background-color: rgba(255, 251, 244, 0.78);
            border-color: var(--solare-hairline);
            color: var(--solare-ink);
            border-radius: 12px;
        }

        .ccn-solare .input-group>.form-control {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
        }

        .ccn-solare .input-group>.input-group-text {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .ccn-solare .form-control:focus,
        .ccn-solare .form-select:focus {
            border-color: var(--solare-golden);
            box-shadow: 0 0 0 0.2rem rgba(255, 175, 55, 0.24);
            background-color: #fffdf8;
        }

        [data-theme="dark"] .ccn-solare .form-control,
        [data-theme="dark"] .ccn-solare .form-select,
        [data-theme="dark"] .ccn-solare .input-group-text {
            background-color: rgba(29, 24, 20, 0.9);
            border-color: var(--solare-hairline);
            color: var(--solare-ink);
        }

        .ccn-solare .form-range::-webkit-slider-thumb {
            background: var(--solare-golden-deep);
        }

        .ccn-solare .form-range::-moz-range-thumb {
            background: var(--solare-golden-deep);
        }

        .ccn-solare .form-check-input:checked {
            background-color: var(--solare-golden-deep);
            border-color: var(--solare-golden-deep);
        }

        .ccn-solare .table {
            --bs-table-bg: transparent;
            --bs-table-hover-bg: rgba(255, 175, 55, 0.08);
            --bs-table-border-color: var(--solare-hairline);
            color: var(--solare-ink);
        }

        .ccn-solare .table thead th {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--solare-taupe);
            border-bottom-width: 1px;
        }

        .ccn-solare .pagination {
            gap: 0.35rem;
        }

        .ccn-solare .pagination .page-link {
            border-radius: 999px !important;
            border: 1px solid var(--solare-hairline);
            background: var(--solare-card-bg);
            color: var(--solare-ink);
            min-width: 38px;
            text-align: center;
            font-weight: 600;
        }

        .ccn-solare .pagination .page-item.active .page-link {
            background: var(--solare-golden);
            border-color: var(--solare-golden);
            color: #1f1712;
        }

        .ccn-solare .breadcrumb-item a {
            color: var(--solare-golden-deep);
            text-decoration: none;
            font-weight: 600;
        }

        .ccn-solare .kanban-col {
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline);
            border-radius: 1.35rem;
        }

        .ccn-solare .milestone-card {
            background: var(--solare-card-bg);
            border: 1px solid var(--solare-hairline);
            border-radius: 1rem;
        }

        /* Inner Page Sunrise Editorial Header Banner */
        .solare-page-head {
            position: relative;
            overflow: hidden;
            background: linear-gradient(180deg, #f0ece0 0%, #fae2b8 55%, rgba(255, 175, 55, 0.58) 100%);
            border-bottom: 1px solid var(--solare-hairline);
            padding: 2.75rem 0 2.5rem;
        }

        [data-theme="dark"] .solare-page-head {
            background: linear-gradient(180deg, #181411 0%, #312111 60%, rgba(143, 86, 16, 0.55) 100%);
        }

        .solare-page-head::after {
            content: "";
            position: absolute;
            right: -120px;
            top: -140px;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 236, 198, 0.72) 0%, rgba(255, 175, 55, 0.16) 55%, transparent 72%);
            pointer-events: none;
        }

        [data-theme="dark"] .solare-page-head::after {
            background: radial-gradient(circle, rgba(255, 175, 55, 0.22) 0%, transparent 70%);
        }

        .solare-page-title {
            font-size: clamp(1.9rem, 3.8vw, 3rem);
            font-variation-settings: "wght" 360, "SOFT" 45, "opsz" 120;
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .solare-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.48rem 1rem;
            border-radius: 999px;
            background: rgba(255, 250, 240, 0.72);
            border: 1px solid var(--solare-hairline);
            backdrop-filter: blur(8px);
            font-size: 0.82rem;
            font-weight: 600;
            color: var(--solare-ink);
        }

        [data-theme="dark"] .solare-live-pill {
            background: rgba(34, 28, 24, 0.78);
        }

        .solare-glow-panel {
            background: linear-gradient(155deg, rgba(255, 175, 55, 0.2), var(--solare-beige-light) 70%);
            border: 1px solid rgba(255, 175, 55, 0.45);
            border-radius: 1.5rem;
        }

        .solare-role-btn {
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline);
            color: var(--solare-ink);
            transition: transform 0.3s cubic-bezier(0.19, 1, 0.22, 1), border-color 0.25s ease, background-color 0.25s ease;
        }

        .solare-role-btn:hover {
            transform: translateX(6px);
            border-color: var(--solare-golden);
            background: rgba(255, 175, 55, 0.14);
            color: var(--solare-ink);
        }

        /* Expressive Editorial Serif Typography */
        .solare-hero-title,
        .solare-section-title,
        .solare-closing-title,
        .solare-specimen-title,
        .solare-engine-name,
        .solare-leader-name,
        .solare-tester-preview {
            font-family: 'Fraunces', Georgia, serif;
            color: var(--solare-ink);
        }

        .solare-italic {
            font-style: italic;
            font-variation-settings: "wght" 420, "SOFT" 80, "opsz" 144;
        }

        .solare-morph {
            font-variation-settings: "wght" 340, "SOFT" 35, "opsz" 144;
            transition: font-variation-settings 0.75s cubic-bezier(0.19, 1, 0.22, 1), color 0.35s ease;
        }

        .solare-morph:hover,
        .solare-specimen-row:hover .solare-morph,
        .solare-leader-row:hover .solare-morph {
            font-variation-settings: "wght" 720, "SOFT" 100, "opsz" 144;
        }

        /* 1. Sunrise Hero */
        .solare-hero {
            background: linear-gradient(180deg, #f0ece0 2%, #f8dcb2 52%, #ffaf37 100%);
            color: var(--solare-ink);
            padding-top: 2.5rem;
            padding-bottom: 2.25rem;
            border-bottom: 1px solid var(--solare-hairline);
            --mx: 50%;
            --my: 38%;
        }

        [data-theme="dark"] .solare-hero {
            background: linear-gradient(180deg, #181411 0%, #3a2713 58%, #8f5610 100%);
        }

        .solare-cursor-glow {
            position: absolute;
            inset: 0;
            pointer-events: none;
            background: radial-gradient(640px circle at var(--mx) var(--my), rgba(255, 255, 255, 0.42), transparent 60%);
            opacity: 0.7;
            transition: opacity 0.4s ease;
        }

        [data-theme="dark"] .solare-cursor-glow {
            background: radial-gradient(640px circle at var(--mx) var(--my), rgba(255, 175, 55, 0.22), transparent 60%);
        }

        .solare-sun-orbit {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -44%);
            width: min(760px, 95vw);
            height: min(760px, 95vw);
            pointer-events: none;
            z-index: 1;
        }

        .solare-sun-core {
            position: absolute;
            inset: 22%;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(255, 239, 206, 0.78) 0%, rgba(255, 175, 55, 0.32) 55%, transparent 74%);
            filter: blur(10px);
        }

        [data-theme="dark"] .solare-sun-core {
            background: radial-gradient(circle, rgba(255, 175, 55, 0.34) 0%, rgba(255, 140, 20, 0.12) 58%, transparent 75%);
        }

        .solare-sun-ring {
            position: absolute;
            border-radius: 50%;
            border: 1px solid rgba(86, 62, 59, 0.14);
        }

        [data-theme="dark"] .solare-sun-ring {
            border-color: rgba(255, 195, 105, 0.16);
        }

        .solare-sun-ring-1 {
            inset: 8%;
            animation: solareSpinSlow 55s linear infinite;
            border-style: dashed;
        }

        .solare-sun-ring-2 {
            inset: 19%;
            animation: solareSpinSlow 38s linear infinite reverse;
        }

        @keyframes solareSpinSlow {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        .solare-eyebrow-pill {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.45rem 1.05rem;
            border-radius: 999px;
            background: rgba(255, 250, 240, 0.65);
            border: 1px solid rgba(86, 62, 59, 0.16);
            backdrop-filter: blur(8px);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--solare-ink);
        }

        [data-theme="dark"] .solare-eyebrow-pill {
            background: rgba(30, 24, 19, 0.72);
            border-color: rgba(255, 195, 105, 0.22);
        }

        .solare-hero-title {
            font-size: clamp(2.55rem, 6.2vw, 5.2rem);
            font-variation-settings: "wght" 320, "SOFT" 40, "opsz" 144;
            line-height: 1.03;
            letter-spacing: -0.025em;
        }

        .solare-hero-lead {
            max-width: 680px;
            font-size: 1.08rem;
            line-height: 1.65;
            color: var(--solare-ink);
            opacity: 0.9;
        }

        /* Signature Solare Circle-Arrow Buttons */
        .solare-btn {
            position: relative;
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            text-decoration: none;
            padding: 0.35rem 0.35rem 0.35rem 1.45rem;
            gap: 0.9rem;
            font-size: 0.92rem;
            font-weight: 700;
            letter-spacing: -0.01em;
            transition: transform 0.5s cubic-bezier(0.19, 1, 0.22, 1), background-color 0.35s ease, box-shadow 0.35s ease;
        }

        .solare-btn-sm {
            padding: 0.28rem 0.28rem 0.28rem 1.15rem;
            font-size: 0.84rem;
        }

        .solare-btn-primary {
            background: var(--solare-ink);
            color: #fffaf0;
            box-shadow: 0 12px 26px -10px rgba(86, 62, 59, 0.45);
        }

        .solare-btn-primary:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        [data-theme="dark"] .solare-btn-primary {
            background: var(--solare-golden);
            color: #1f1712;
        }

        .solare-btn-dark {
            background: var(--solare-ink);
            color: #fffaf0;
        }

        .solare-btn-dark:hover {
            color: #fff;
            transform: translateY(-2px);
        }

        [data-theme="dark"] .solare-btn-dark {
            background: #f5ede0;
            color: #1c1510;
        }

        .solare-btn-ghost {
            background: rgba(255, 250, 240, 0.62);
            color: var(--solare-ink);
            border: 1px solid var(--solare-hairline);
            backdrop-filter: blur(8px);
        }

        .solare-btn-ghost:hover {
            background: rgba(255, 250, 240, 0.92);
            color: var(--solare-ink);
            transform: translateY(-2px);
        }

        [data-theme="dark"] .solare-btn-ghost {
            background: rgba(34, 28, 24, 0.72);
            color: var(--solare-ink);
        }

        .solare-btn-circle {
            position: relative;
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 50%;
            background: var(--solare-golden);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            transition: transform 0.65s cubic-bezier(0.19, 1, 0.22, 1), background-color 0.35s ease;
        }

        .solare-btn-sm .solare-btn-circle {
            width: 2rem;
            height: 2rem;
        }

        .solare-btn-primary .solare-btn-circle {
            background: var(--solare-golden);
            color: var(--solare-ink);
        }

        [data-theme="dark"] .solare-btn-primary .solare-btn-circle {
            background: #1f1712;
            color: var(--solare-golden);
        }

        .solare-btn-ghost .solare-btn-circle {
            background: var(--solare-ink);
            color: #fffaf0;
        }

        [data-theme="dark"] .solare-btn-ghost .solare-btn-circle {
            background: var(--solare-golden);
            color: #1f1712;
        }

        .solare-arrow-out,
        .solare-arrow-in {
            position: absolute;
            transition: transform 0.65s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .solare-arrow-in {
            transform: translateX(-160%);
        }

        .solare-btn:hover .solare-btn-circle {
            transform: scale(0.92);
        }

        .solare-btn:hover .solare-arrow-out {
            transform: translateX(160%);
        }

        .solare-btn:hover .solare-arrow-in {
            transform: translateX(0);
        }

        .solare-text-link {
            color: var(--solare-ink);
            text-decoration: none;
            font-weight: 600;
            border-bottom: 1px solid transparent;
            transition: border-color 0.25s ease, opacity 0.25s ease;
        }

        .solare-text-link:hover {
            color: var(--solare-ink);
            border-bottom-color: currentColor;
        }

        /* KPI Strip */
        .solare-kpi-strip {
            border-top: 1px solid var(--solare-hairline);
        }

        .solare-kpi-label {
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            font-weight: 700;
            color: var(--solare-ink);
            opacity: 0.72;
        }

        .solare-kpi-value {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(1.65rem, 3vw, 2.25rem);
            font-variation-settings: "wght" 550, "SOFT" 60, "opsz" 72;
            color: var(--solare-ink);
        }

        .solare-scroll-cue {
            display: inline-flex;
            align-items: center;
            color: var(--solare-ink);
        }

        .solare-scroll-dot {
            width: 2rem;
            height: 2rem;
            border-radius: 50%;
            border: 1px solid var(--solare-hairline);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            animation: solareFloatCue 2.2s ease-in-out infinite;
        }

        @keyframes solareFloatCue {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(4px);
            }
        }

        /* Sections Base */
        .solare-section-beige {
            background: var(--solare-beige);
        }

        .solare-hairline {
            border-color: var(--solare-hairline) !important;
        }

        .solare-micro-kicker {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--solare-golden-deep);
        }

        .solare-section-title {
            font-size: clamp(1.9rem, 3.6vw, 3rem);
            font-variation-settings: "wght" 360, "SOFT" 45, "opsz" 120;
            line-height: 1.12;
        }

        .solare-muted {
            color: var(--solare-taupe);
        }

        /* 2. Arched Sanctuary Portal */
        .solare-arch-portal {
            max-width: 1080px;
            background: linear-gradient(180deg, rgba(255, 175, 55, 0.22) 0%, var(--solare-beige-light) 65%);
            border: 1px solid var(--solare-hairline);
            border-radius: 26rem 26rem 2.5rem 2.5rem;
            padding: 5.5rem 2rem 3rem;
            box-shadow: var(--ccn-shadow);
        }

        @media (max-width: 767.98px) {
            .solare-arch-portal {
                border-radius: 12rem 12rem 2rem 2rem;
                padding: 4rem 1.25rem 2rem;
            }
        }

        .solare-engine-list {
            max-width: 900px;
        }

        .solare-engine-row {
            display: grid;
            grid-template-columns: 1.15fr 1.5fr auto;
            align-items: center;
            gap: 1.25rem;
            padding: 1.35rem 0.5rem;
            border-top: 1px solid var(--solare-hairline);
            transition: transform 0.45s cubic-bezier(0.19, 1, 0.22, 1), background-color 0.3s ease;
        }

        .solare-engine-row:last-child {
            border-bottom: 1px solid var(--solare-hairline);
        }

        .solare-engine-row:hover {
            transform: translateX(8px);
        }

        @media (max-width: 991.98px) {
            .solare-engine-row {
                grid-template-columns: 1fr;
                gap: 0.65rem;
            }
        }

        .solare-engine-badge {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--solare-ink);
            color: #fffaf0;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .solare-badge-amber {
            background: var(--solare-golden);
            color: #2b1d0c;
        }

        .solare-badge-dark {
            background: #414648;
            color: #ffaf37;
        }

        .solare-engine-kicker {
            font-size: 0.72rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: var(--solare-taupe);
            font-weight: 700;
        }

        .solare-engine-name {
            font-size: 1.12rem;
            font-variation-settings: "wght" 540, "SOFT" 40, "opsz" 48;
        }

        .solare-engine-desc {
            font-size: 0.88rem;
            color: var(--solare-taupe);
        }

        .solare-status-tag {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.35rem 0.85rem;
            border-radius: 999px;
            background: var(--solare-pill-bg);
            color: var(--solare-ink);
            font-size: 0.78rem;
            font-weight: 700;
            white-space: nowrap;
        }

        /* 3. Rounded Capsule Workflow */
        .solare-capsule {
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline);
            border-radius: 3rem;
            box-shadow: var(--ccn-shadow);
        }

        @media (max-width: 767.98px) {
            .solare-capsule {
                border-radius: 2rem;
            }
        }

        .solare-dot-sep {
            color: var(--solare-golden-deep);
            margin: 0 0.15rem;
        }

        .solare-specimen-row {
            display: grid;
            grid-template-columns: 52px minmax(220px, 1.1fr) 1.5fr 40px;
            align-items: center;
            gap: 1rem;
            padding: 1.35rem 0.5rem;
            border-bottom: 1px solid var(--solare-hairline);
            color: var(--solare-ink);
            transition: transform 0.6s cubic-bezier(0.19, 1, 0.22, 1), border-color 0.3s ease;
        }

        .solare-specimen-row:last-child {
            border-bottom: 0;
        }

        .solare-specimen-row:hover {
            transform: translateX(10px);
            color: var(--solare-ink);
        }

        @media (max-width: 991.98px) {
            .solare-specimen-row {
                grid-template-columns: 42px 1fr 32px;
            }

            .solare-specimen-meta {
                grid-column: 2 / 4;
            }
        }

        .solare-specimen-index {
            font-size: 0.85rem;
            color: var(--solare-golden-deep);
            font-weight: 700;
        }

        .solare-specimen-title {
            font-size: clamp(1.25rem, 2.2vw, 1.75rem);
            line-height: 1.15;
        }

        .solare-specimen-meta {
            font-size: 0.88rem;
            color: var(--solare-taupe);
        }

        .solare-specimen-arrow {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: 1px solid var(--solare-hairline);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.35s ease, transform 0.5s cubic-bezier(0.19, 1, 0.22, 1), color 0.35s ease;
        }

        .solare-specimen-row:hover .solare-specimen-arrow {
            background: var(--solare-golden);
            border-color: var(--solare-golden);
            color: #1f1712;
            transform: rotate(-35deg);
        }

        /* 4. Interactive Specimen Tester */
        .solare-tester-card {
            background: var(--solare-card-bg);
            border: 1px solid var(--solare-hairline);
            border-radius: 2.25rem;
            box-shadow: var(--ccn-shadow);
        }

        .solare-slider-label {
            display: flex;
            justify-content: space-between;
            font-size: 0.74rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
            color: var(--solare-taupe);
            margin-bottom: 0.2rem;
        }

        .solare-range::-webkit-slider-thumb {
            background: var(--solare-golden-deep);
        }

        .solare-range::-moz-range-thumb {
            background: var(--solare-golden-deep);
        }

        .solare-tester-preview {
            font-size: 2.75rem;
            line-height: 1.15;
            font-variation-settings: "wght" 360, "SOFT" 55, "opsz" 144;
            outline: none;
            border-radius: 1rem;
            padding-inline: 1rem;
            transition: font-variation-settings 0.25s ease, font-size 0.2s ease, background-color 0.3s ease;
        }

        .solare-tester-preview:focus {
            background: rgba(255, 175, 55, 0.08);
        }

        .solare-chip-btn {
            border: 1px solid var(--solare-hairline);
            background: transparent;
            color: var(--solare-ink);
            padding: 0.35rem 0.9rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .solare-chip-btn:hover,
        .solare-chip-btn.active {
            background: var(--solare-golden);
            border-color: var(--solare-golden);
            color: #1f1712;
        }

        /* 5 & 6. Warm Editorial Cards, Leaderboard & Campus Tiles */
        .ccn-solare .ccn-card {
            background: var(--solare-card-bg);
            border: 1px solid var(--solare-hairline);
            border-radius: 1.5rem;
        }

        .ccn-solare .ccn-surface-subtle {
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline);
            border-radius: 1rem;
        }

        .ccn-solare .ccn-card-hover:hover {
            border-color: rgba(255, 175, 55, 0.65);
        }

        .ccn-solare .skill-chip {
            background: var(--solare-pill-bg);
            color: var(--solare-ink);
            border-color: var(--solare-hairline);
        }

        .ccn-solare .skill-chip-teal {
            background: rgba(13, 148, 136, 0.14);
            color: #0f766e;
            border-color: rgba(13, 148, 136, 0.28);
        }

        [data-theme="dark"] .ccn-solare .skill-chip-teal {
            color: #5eead4;
        }

        .ccn-solare .skill-chip-amber {
            background: rgba(255, 175, 55, 0.24);
            color: #8e5002;
            border-color: rgba(255, 175, 55, 0.45);
        }

        [data-theme="dark"] .ccn-solare .skill-chip-amber {
            color: #fcd34d;
        }

        .ccn-solare .match-score-pill {
            background: linear-gradient(135deg, rgba(255, 175, 55, 0.28), rgba(184, 108, 8, 0.18));
            color: var(--solare-ink);
            border-color: rgba(255, 175, 55, 0.55);
        }

        .solare-tag-pill {
            display: inline-block;
            padding: 0.22rem 0.7rem;
            border-radius: 999px;
            background: var(--solare-pill-bg);
            color: var(--solare-golden-deep);
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
        }

        .solare-leader-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.85rem 0.5rem;
            border-bottom: 1px solid var(--solare-hairline);
            color: var(--solare-ink);
            transition: transform 0.45s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .solare-leader-row:last-child {
            border-bottom: 0;
        }

        .solare-leader-row:hover {
            transform: translateX(6px);
            color: var(--solare-ink);
        }

        .solare-leader-rank {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--solare-golden-deep);
            min-width: 28px;
        }

        .solare-leader-name {
            font-size: 1.05rem;
        }

        .solare-xp-pill {
            padding: 0.28rem 0.7rem;
            border-radius: 999px;
            background: var(--solare-pill-bg);
            color: var(--solare-ink);
            font-size: 0.78rem;
            font-weight: 700;
        }

        .solare-campus-tile {
            padding: 0.85rem 1rem;
            border-radius: 1rem;
            background: var(--solare-beige-light);
            border: 1px solid var(--solare-hairline);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .solare-campus-tile:hover {
            transform: translateY(-3px);
            border-color: var(--solare-golden);
        }

        /* 7. Closing Sunrise CTA & Deep Slate Footer */
        .solare-closing-cta {
            background: linear-gradient(180deg, var(--solare-beige) 5%, #ffaf37 100%);
            border-top: 1px solid var(--solare-hairline);
        }

        [data-theme="dark"] .solare-closing-cta {
            background: linear-gradient(180deg, var(--solare-beige) 5%, #7e4b0e 100%);
        }

        .solare-closing-title {
            font-size: clamp(2.1rem, 4.8vw, 3.9rem);
            font-variation-settings: "wght" 340, "SOFT" 45, "opsz" 144;
            line-height: 1.08;
        }

        .solare-footer {
            background: var(--solare-foot);
            color: #ffffff;
        }

        .solare-footer-wordmark {
            font-family: 'Fraunces', Georgia, serif;
            font-size: clamp(2.6rem, 8.5vw, 6.4rem);
            font-variation-settings: "wght" 300, "SOFT" 60, "opsz" 144;
            line-height: 0.95;
            letter-spacing: -0.03em;
            color: rgba(255, 255, 255, 0.92);
        }

        .solare-footer-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-bottom: 0.65rem;
            border-bottom: 1px solid var(--solare-golden);
            color: var(--solare-golden);
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            font-weight: 700;
        }

        .solare-footer-link {
            color: rgba(255, 255, 255, 0.86);
            text-decoration: none;
            font-size: 0.92rem;
            transition: color 0.2s ease, padding-left 0.25s ease;
        }

        .solare-footer-link:hover {
            color: var(--solare-golden);
            padding-left: 5px;
        }

        .solare-footer-pill {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 1rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.25);
            color: #fff;
            text-decoration: none;
            font-size: 0.82rem;
            font-weight: 600;
            transition: all 0.25s ease;
        }

        .solare-footer-pill:hover {
            background: rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .solare-footer-pill-gold {
            background: var(--solare-golden);
            border-color: var(--solare-golden);
            color: #1f1712;
        }

        .solare-footer-pill-gold:hover {
            background: #ffc15e;
            color: #1f1712;
        }

        /* Smooth Scroll Reveal */
        .solare-js .solare-reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.7s cubic-bezier(0.19, 1, 0.22, 1), transform 0.7s cubic-bezier(0.19, 1, 0.22, 1);
        }

        .solare-js .solare-reveal.is-visible,
        .solare-hero .solare-reveal {
            opacity: 1;
            transform: translateY(0);
        }

        @media (prefers-reduced-motion: reduce) {
            .solare-js .solare-reveal {
                opacity: 1;
                transform: none;
            }
        }

        /* Golden-Hour Radiance & Luminous Hover Glows (.ccn-solare) */
        @keyframes solareGlowPulse {

            0%,
            100% {
                box-shadow: 0 0 28px rgba(255, 175, 55, 0.26), 0 0 68px rgba(255, 175, 55, 0.14);
                transform: scale(1);
            }

            50% {
                box-shadow: 0 0 46px rgba(255, 175, 55, 0.45), 0 0 96px rgba(255, 175, 55, 0.24);
                transform: scale(1.03);
            }
        }

        @keyframes solareHaloBreathe {

            0%,
            100% {
                box-shadow: 0 0 18px rgba(255, 175, 55, 0.22), 0 10px 26px -12px rgba(184, 108, 8, 0.22);
            }

            50% {
                box-shadow: 0 0 30px rgba(255, 175, 55, 0.42), 0 12px 30px -10px rgba(184, 108, 8, 0.34);
            }
        }

        .solare-sun-core {
            animation: solareGlowPulse 6s ease-in-out infinite;
        }

        .ccn-solare .brand-mark {
            box-shadow: 0 0 22px rgba(255, 175, 55, 0.5), 0 8px 20px -6px rgba(184, 108, 8, 0.45);
        }

        .solare-eyebrow-pill,
        .solare-live-pill {
            animation: solareHaloBreathe 4.5s ease-in-out infinite;
        }

        .solare-hero-title .solare-italic,
        .solare-section-title .solare-italic,
        .solare-page-title .solare-italic,
        .solare-closing-title .solare-italic {
            text-shadow: 0 0 28px rgba(255, 175, 55, 0.36);
        }

        [data-theme="dark"] .solare-hero-title .solare-italic,
        [data-theme="dark"] .solare-section-title .solare-italic,
        [data-theme="dark"] .solare-page-title .solare-italic,
        [data-theme="dark"] .solare-closing-title .solare-italic {
            color: #ffd38a;
            text-shadow: 0 0 32px rgba(255, 175, 55, 0.55);
        }

        .solare-arch-portal,
        .solare-capsule,
        .solare-tester-card {
            box-shadow:
                0 0 0 1px rgba(255, 175, 55, 0.16),
                0 0 44px -10px rgba(255, 175, 55, 0.22),
                var(--ccn-shadow);
        }

        .ccn-solare .ccn-card {
            box-shadow:
                0 0 0 1px rgba(255, 175, 55, 0.12),
                0 0 32px -12px rgba(255, 175, 55, 0.18),
                var(--ccn-shadow);
            transition: transform 0.35s cubic-bezier(0.19, 1, 0.22, 1),
                box-shadow 0.35s ease,
                border-color 0.35s ease;
        }

        .ccn-solare .ccn-card-hover:hover,
        .ccn-solare .milestone-card:hover {
            border-color: rgba(255, 175, 55, 0.72);
            box-shadow:
                0 0 32px rgba(255, 175, 55, 0.34),
                0 22px 46px -16px rgba(184, 108, 8, 0.28);
        }

        .solare-glow-panel {
            box-shadow:
                0 0 36px rgba(255, 175, 55, 0.28),
                inset 0 1px 0 rgba(255, 255, 255, 0.45);
            transition: box-shadow 0.35s ease;
        }

        .solare-glow-panel:hover {
            box-shadow:
                0 0 48px rgba(255, 175, 55, 0.42),
                inset 0 1px 0 rgba(255, 255, 255, 0.55);
        }

        [data-theme="dark"] .solare-glow-panel {
            box-shadow:
                0 0 38px rgba(255, 175, 55, 0.24),
                inset 0 1px 0 rgba(255, 215, 140, 0.18);
        }

        .solare-btn-primary,
        .ccn-solare .btn-primary,
        .solare-footer-pill-gold {
            box-shadow: 0 0 22px rgba(255, 175, 55, 0.34), 0 10px 24px -10px rgba(86, 62, 59, 0.45);
        }

        .solare-btn-primary:hover,
        .ccn-solare .btn-primary:hover,
        .solare-footer-pill-gold:hover {
            box-shadow: 0 0 34px rgba(255, 175, 55, 0.62), 0 14px 28px -10px rgba(184, 108, 8, 0.5);
        }

        .solare-btn-ghost:hover {
            box-shadow: 0 0 26px rgba(255, 175, 55, 0.35);
        }

        .solare-btn:hover .solare-btn-circle,
        .solare-specimen-row:hover .solare-specimen-arrow {
            box-shadow: 0 0 22px rgba(255, 175, 55, 0.65);
        }

        .solare-badge-amber {
            box-shadow: 0 0 22px rgba(255, 175, 55, 0.45);
        }

        .ccn-solare .match-score-pill,
        .solare-xp-pill,
        .solare-tag-pill {
            box-shadow: 0 0 16px rgba(255, 175, 55, 0.22);
        }

        .solare-campus-tile:hover,
        .solare-role-btn:hover,
        .solare-chip-btn.active,
        .solare-chip-btn:hover {
            box-shadow: 0 0 24px rgba(255, 175, 55, 0.34);
        }

        .solare-specimen-row:hover,
        .solare-engine-row:hover,
        .solare-leader-row:hover {
            background: linear-gradient(90deg, rgba(255, 175, 55, 0.12), transparent 85%);
            border-radius: 14px;
        }

        .ccn-solare .stat-kpi {
            filter: drop-shadow(0 0 14px rgba(255, 175, 55, 0.28));
        }

        @media (prefers-reduced-motion: reduce) {

            .solare-sun-core,
            .solare-eyebrow-pill,
            .solare-live-pill {
                animation: none !important;
            }
        }
    </style>
</head>

<body class="ccn-solare <?= $isHomePage ? 'ccn-solare-home' : 'ccn-solare-inner' ?>">
    <a class="skip-link" href="#main-content">Skip to main content</a>

    <!-- Primary Navigation Bar -->
    <nav class="navbar navbar-expand-lg sticky-top ccn-navbar py-2" aria-label="Primary Navigation">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 text-decoration-none" href="?page=home">
                <span class="brand-mark"><i class="bi bi-diagram-3-fill"></i></span>
                <div>
                    <span class="brand-title fw-bold d-block lh-1"
                        style="color: var(--ccn-text); font-size: 1.05rem;">Campus Connect</span>
                    <small class="text-primary fw-semibold" style="font-size: 0.7rem; letter-spacing: 0.08em;">NEPAL
                        &bull; BRIDGE X</small>
                </div>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#ccnNavMenu"
                aria-controls="ccnNavMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="ccnNavMenu">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-3 gap-1">
                    <li class="nav-item"><a class="nav-link <?= $navActive('home') ?>" href="?page=home"><i
                                class="bi bi-house me-1"></i>Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $navActive('challenges') ?>" href="?page=challenges"><i
                                class="bi bi-lightning-charge me-1"></i>Challenges</a></li>
                    <li class="nav-item"><a class="nav-link <?= $navActive('teams') ?>" href="?page=teams"><i
                                class="bi bi-people me-1"></i>Teams</a></li>
                    <li class="nav-item"><a class="nav-link <?= $navActive('showcase') ?>" href="?page=showcase"><i
                                class="bi bi-stars me-1"></i>Showcase</a></li>
                    <li class="nav-item"><a class="nav-link <?= $navActive('leaderboard') ?>"
                            href="?page=leaderboard"><i class="bi bi-trophy me-1"></i>Leaderboard</a></li>
                </ul>

                <div class="d-flex align-items-center gap-2">
                    <button id="themeToggleBtn" type="button" class="btn btn-sm btn-outline-secondary rounded-pill px-3"
                        aria-label="Toggle color theme" title="Switch Light / Dark Mode">
                        <i class="bi bi-moon-stars" id="themeToggleIcon"></i>
                    </button>

                    <?php if ($currentUser !== null): ?>
                        <div class="dropdown">
                            <button
                                class="btn btn-sm btn-primary rounded-pill px-3 dropdown-toggle d-flex align-items-center gap-2"
                                type="button" data-bs-toggle="dropdown" aria-expanded="false">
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
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        <?= h($currentUser['college_code']) ?> &bull;
                                        <?= h(strtoupper($currentUser['role'])) ?></div>
                                </li>
                                <li><a class="dropdown-item py-2"
                                        href="?page=portfolio&amp;id=<?= isset($students[$currentUser['id']]) ? (int) $currentUser['id'] : 2 ?>"><i
                                            class="bi bi-person-badge me-2"></i>My Portfolio &amp; Badges</a></li>
                                <li><a class="dropdown-item py-2" href="?page=teams"><i class="bi bi-kanban me-2"></i>Teams
                                        &amp; Invitations</a></li>
                                <li>
                                    <hr class="dropdown-divider">
                                </li>
                                <li>
                                    <form method="POST" action="?page=home" class="px-2">
                                        <input type="hidden" name="action" value="logout">
                                        <button type="submit" class="dropdown-item text-danger rounded-2"><i
                                                class="bi bi-box-arrow-right me-2"></i>Sign Out</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="?page=login" class="btn btn-sm btn-outline-primary rounded-pill px-3">Sign In</a>
                        <a href="?page=register" class="btn btn-sm btn-primary rounded-pill px-3">Join Platform</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <main id="main-content" class="flex-grow-1">
        <?php if (!empty($flashes)): ?>
            <div class="container pt-3">
                <?php foreach ($flashes as $f): ?>
                    <div class="alert alert-<?= h($f['type']) ?> alert-dismissible fade show shadow-sm border-0 rounded-3"
                        role="alert">
                        <?= h($f['message']) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($page === 'home'): ?>
            <?php
            $featuredChallenges = array_slice($challengesStore, 0, 3);
            $showcaseTeams = array_slice($teamsStore, 0, 3);
            $topLeaderboard = array_slice($students, 0, 5);
            $featuredColleges = array_slice($colleges, 0, 6);
            ?>

            <!-- 1. Solare-Inspired Cosmic Sunrise Hero -->
            <section id="intro" class="solare-hero position-relative overflow-hidden">
                <div class="solare-cursor-glow" aria-hidden="true"></div>
                <div class="solare-sun-orbit" aria-hidden="true">
                    <div class="solare-sun-core"></div>
                    <div class="solare-sun-ring solare-sun-ring-1"></div>
                    <div class="solare-sun-ring solare-sun-ring-2"></div>
                </div>

                <div class="container position-relative z-2 py-5 py-lg-6">
                    <div class="row justify-content-center text-center">
                        <div class="col-xl-10">
                            <div class="solare-eyebrow-pill mb-4 solare-reveal">
                                <span class="pulse-dot"></span>
                                <span>Live Across <?= (int) $stats['colleges'] ?> Colleges &amp;
                                    <?= (int) $stats['provinces'] ?> Provinces of Nepal</span>
                            </div>

                            <h1 class="solare-hero-title mb-4 solare-reveal">
                                Turn Individual <em class="solare-italic solare-morph">Talent</em><br
                                    class="d-none d-md-inline">
                                into Inter-College <em class="solare-italic solare-morph">Innovation</em>
                            </h1>

                            <p class="solare-hero-lead mx-auto mb-5 solare-reveal">
                                Campus Connect Nepal bridges the skills-to-opportunity gap across Nepal's universities.
                                Discover real-world challenges, form complementary <strong>inter-college teams</strong>,
                                build in structured workspaces, and showcase verified student prototypes.
                            </p>

                            <div
                                class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-5 solare-reveal">
                                <a href="?page=challenges" class="solare-btn solare-btn-primary">
                                    <span class="solare-btn-label">Explore Challenges</span>
                                    <span class="solare-btn-circle" aria-hidden="true">
                                        <i class="bi bi-arrow-right solare-arrow-out"></i>
                                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                                    </span>
                                </a>
                                <a href="?page=teams" class="solare-btn solare-btn-ghost">
                                    <span class="solare-btn-label">Browse Teams</span>
                                    <span class="solare-btn-circle" aria-hidden="true">
                                        <i class="bi bi-people solare-arrow-out"></i>
                                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                                    </span>
                                </a>
                                <a href="?page=showcase" class="solare-text-link px-3 py-2">
                                    <span>Project Showcase</span>
                                    <i class="bi bi-arrow-up-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Architectural Hairline KPI Strip -->
                    <div class="solare-kpi-strip mt-3 pt-4 solare-reveal">
                        <div class="row g-4 align-items-center text-center text-md-start">
                            <div class="col-6 col-md-3">
                                <div class="solare-kpi-label">Partner Campuses</div>
                                <div class="solare-kpi-value"><?= (int) $stats['colleges'] ?>+</div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="solare-kpi-label">Open Challenges</div>
                                <div class="solare-kpi-value"><?= (int) $stats['challenges'] ?></div>
                            </div>
                            <div class="col-6 col-md-3">
                                <div class="solare-kpi-label">National Reach</div>
                                <div class="solare-kpi-value"><?= (int) $stats['provinces'] ?> Provinces</div>
                            </div>
                            <div class="col-6 col-md-3 text-md-end">
                                <a href="#architecture" class="solare-scroll-cue text-decoration-none">
                                    <span class="small text-uppercase fw-semibold">Scroll to discover</span>
                                    <span class="solare-scroll-dot ms-2"><i class="bi bi-arrow-down"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 2. Arched Sanctuary Portal — Core Platform Pillars -->
            <section id="architecture" class="solare-section-beige pt-5 pb-4">
                <div class="container">
                    <div class="solare-arch-portal mx-auto solare-reveal">
                        <div class="text-center mb-5 px-3">
                            <span class="solare-micro-kicker">Casa di Innovation &bull; Core Platform Pillars</span>
                            <h2 class="solare-section-title mt-2 mb-3">
                                A collaborative sanctuary<br class="d-none d-md-inline">
                                built for <em class="solare-italic">inter-college teams</em>
                            </h2>
                            <p class="solare-muted mx-auto mb-0" style="max-width: 600px;">
                                Every interaction flows seamlessly across challenge discovery, cross-campus teamwork, and
                                verified student project showcases.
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
                                <p class="solare-engine-desc mb-0">
                                    Browse curated industry and university problem statements across FinTech, EdTech,
                                    AgriTech, and HealthTech with category filters.
                                </p>
                                <a href="?page=challenges" class="solare-status-tag text-decoration-none"><span
                                        class="pulse-dot"></span> Explore</a>
                            </div>

                            <div class="solare-engine-row">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="solare-engine-badge solare-badge-amber"><i class="bi bi-people"></i></span>
                                    <div>
                                        <div class="solare-engine-kicker">02 &bull; Collaboration Layer</div>
                                        <h3 class="solare-engine-name mb-0">Cross-Campus Teams &amp; Workspaces</h3>
                                    </div>
                                </div>
                                <p class="solare-engine-desc mb-0">
                                    Form squads across Nepal's 7 provinces, manage incoming team invitations, and organize
                                    deliverables on a shared milestone Kanban board.
                                </p>
                                <a href="?page=teams" class="solare-status-tag text-decoration-none">Open Teams <i
                                        class="bi bi-arrow-up-right"></i></a>
                            </div>

                            <div class="solare-engine-row">
                                <div class="d-flex align-items-center gap-3">
                                    <span class="solare-engine-badge solare-badge-dark"><i class="bi bi-trophy"></i></span>
                                    <div>
                                        <div class="solare-engine-kicker">03 &bull; Recognition Layer</div>
                                        <h3 class="solare-engine-name mb-0">Showcase, Portfolios &amp; XP Merit</h3>
                                    </div>
                                </div>
                                <p class="solare-engine-desc mb-0">
                                    Present student prototypes publicly, receive peer endorsements, collect achievement
                                    badges, and climb the national leaderboard.
                                </p>
                                <a href="?page=leaderboard" class="solare-status-tag text-decoration-none">Leaderboard <i
                                        class="bi bi-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. Solare Rounded Capsule — Connect • Collaborate • Challenge • Create -->
            <section id="workflow" class="solare-section-beige py-5">
                <div class="container">
                    <div class="solare-capsule p-4 p-md-5 solare-reveal">
                        <div class="row align-items-end mb-4 pb-3 border-bottom solare-hairline">
                            <div class="col-lg-7">
                                <span class="solare-micro-kicker">Main Application Workflow</span>
                                <h2 class="solare-section-title mt-1 mb-0">
                                    Connect <span class="solare-dot-sep">&bull;</span> Team Up <span
                                        class="solare-dot-sep">&bull;</span> Challenge <span
                                        class="solare-dot-sep">&bull;</span> <em class="solare-italic">Create</em>
                                </h2>
                            </div>
                            <div class="col-lg-5 text-lg-end mt-2 mt-lg-0">
                                <span class="solare-muted small">Hover each phase to explore how teams move from campus
                                    profile to verified prototype</span>
                            </div>
                        </div>

                        <div class="solare-specimen-list">
                            <a href="?page=register" class="solare-specimen-row text-decoration-none">
                                <div class="solare-specimen-index font-mono">01</div>
                                <div class="solare-specimen-title solare-morph">Connect Across Colleges</div>
                                <div class="solare-specimen-meta">Students across Tribhuvan, Kathmandu, Pokhara, Purbanchal
                                    &amp; British-affiliated campuses register verified skills.</div>
                                <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                            </a>

                            <a href="?page=teams" class="solare-specimen-row text-decoration-none">
                                <div class="solare-specimen-index font-mono">02</div>
                                <div class="solare-specimen-title solare-morph">Form Inter-College Teams</div>
                                <div class="solare-specimen-meta">Invite peers from different faculties and institutions to
                                    combine development, design, and domain expertise.</div>
                                <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                            </a>

                            <a href="?page=challenges" class="solare-specimen-row text-decoration-none">
                                <div class="solare-specimen-index font-mono">03</div>
                                <div class="solare-specimen-title solare-morph">Solve Real Challenges</div>
                                <div class="solare-specimen-meta">Tackle Idea Studio, CodeYatra 2.0, AgriTech &amp; FinTech
                                    briefs with live Kanban milestones and workspace tracking.</div>
                                <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                            </a>

                            <a href="?page=showcase" class="solare-specimen-row text-decoration-none">
                                <div class="solare-specimen-index font-mono">04</div>
                                <div class="solare-specimen-title solare-morph">Showcase &amp; Earn Merit</div>
                                <div class="solare-specimen-meta">Publish prototypes to the public gallery, earn campus
                                    achievement badges, and grow your verified student portfolio.</div>
                                <div class="solare-specimen-arrow"><i class="bi bi-arrow-right"></i></div>
                            </a>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. Interactive Solare-Style Campus Vision & Typography Tester -->
            <section id="specimen" class="solare-section-beige py-4">
                <div class="container">
                    <div class="solare-tester-card p-4 p-lg-5 solare-reveal">
                        <div class="row g-4 align-items-center mb-4 pb-3 border-bottom solare-hairline">
                            <div class="col-lg-4">
                                <span class="solare-micro-kicker">Interactive Manifesto Studio</span>
                                <h2 class="h4 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Test Your
                                    Innovation Motto</h2>
                            </div>
                            <div class="col-lg-8">
                                <div class="row g-3 align-items-center">
                                    <div class="col-sm-4">
                                        <label for="solareSizeRange" class="solare-slider-label">
                                            <span>Scale</span>
                                            <span id="solareSizeVal" class="font-mono">2.8rem</span>
                                        </label>
                                        <input type="range" class="form-range solare-range" id="solareSizeRange" min="18"
                                            max="58" value="44">
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="solareWeightRange" class="solare-slider-label">
                                            <span>Weight</span>
                                            <span id="solareWeightVal" class="font-mono">360</span>
                                        </label>
                                        <input type="range" class="form-range solare-range" id="solareWeightRange" min="200"
                                            max="850" value="360">
                                    </div>
                                    <div class="col-sm-4">
                                        <label for="solareSoftRange" class="solare-slider-label">
                                            <span>Intensity</span>
                                            <span id="solareSoftVal" class="font-mono">55</span>
                                        </label>
                                        <input type="range" class="form-range solare-range" id="solareSoftRange" min="0"
                                            max="100" value="55">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="solareSpecimenPreview" class="solare-tester-preview py-4 text-center"
                            contenteditable="true" spellcheck="false" aria-label="Editable innovation manifesto preview">
                            Bridging <?= (int) $stats['colleges'] ?> Nepal campuses &mdash; build what solo talent cannot.
                        </div>

                        <div
                            class="d-flex flex-wrap justify-content-between align-items-center gap-3 pt-3 border-top solare-hairline">
                            <div class="d-flex flex-wrap gap-2">
                                <button type="button" class="solare-chip-btn active"
                                    data-solare-preset="Bridging <?= (int) $stats['colleges'] ?> Nepal campuses — build what solo talent cannot."
                                    data-weight="360" data-soft="55">Editorial</button>
                                <button type="button" class="solare-chip-btn"
                                    data-solare-preset="Idea Studio • CodeYatra 2.0 • AgriTech • FinTech Nepal"
                                    data-weight="680" data-soft="100">Intense Showcase</button>
                                <button type="button" class="solare-chip-btn"
                                    data-solare-preset="Connect • Team Up • Challenge • Create Across 7 Provinces"
                                    data-weight="260" data-soft="10">Fine Technical</button>
                            </div>
                            <span class="small solare-muted"><i class="bi bi-pencil me-1"></i>Click the text above to type
                                your own team pitch</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 5. Active Innovation Challenges -->
            <section id="challenges" class="solare-section-beige py-5">
                <div class="container">
                    <div
                        class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4 pb-3 border-bottom solare-hairline solare-reveal">
                        <div>
                            <span class="solare-micro-kicker">Real-World Problem Statements</span>
                            <h2 class="solare-section-title mt-1 mb-0">Active Innovation <em
                                    class="solare-italic">Challenges</em></h2>
                        </div>
                        <a href="?page=challenges" class="solare-btn solare-btn-ghost solare-btn-sm">
                            <span class="solare-btn-label">View All Challenges</span>
                            <span class="solare-btn-circle" aria-hidden="true">
                                <i class="bi bi-arrow-right solare-arrow-out"></i>
                                <i class="bi bi-arrow-right solare-arrow-in"></i>
                            </span>
                        </a>
                    </div>

                    <div class="row g-4">
                        <?php foreach ($featuredChallenges as $ch): ?>
                            <div class="col-md-6 col-lg-4 solare-reveal">
                                <?php renderChallengeCard($ch); ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>

            <!-- 6. Featured Prototypes, Top Innovators & Partner Campuses -->
            <section id="showcase" class="solare-section-beige py-5">
                <div class="container">
                    <div class="row g-4">
                        <div class="col-lg-7 solare-reveal">
                            <div
                                class="d-flex justify-content-between align-items-end mb-3 pb-2 border-bottom solare-hairline">
                                <div>
                                    <span class="solare-micro-kicker">Verified Deliverables</span>
                                    <h2 class="h3 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Featured
                                        Student Prototypes</h2>
                                </div>
                                <a href="?page=showcase" class="solare-text-link small fw-semibold">Explore Showcase <i
                                        class="bi bi-arrow-right"></i></a>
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
                                                    <a href="?page=workspace&amp;id=<?= (int) $tm['id'] ?>"
                                                        class="text-decoration-none" style="color: var(--solare-ink);">
                                                        <?= h($proj['title']) ?>
                                                    </a>
                                                </h3>
                                                <p class="small text-muted mb-2"><?= h($proj['abstract']) ?></p>
                                                <div class="small text-muted">
                                                    <strong><?= h($tm['name']) ?></strong> &bull; <?= $campusCount ?> partner
                                                    campuses
                                                </div>
                                            </div>
                                            <div class="text-end flex-shrink-0">
                                                <?php if (!empty($proj['best_score'])): ?>
                                                    <div class="match-score-pill">
                                                        <?= number_format((float) $proj['best_score'], 1) ?></div>
                                                    <small class="fw-bold d-block mt-1"
                                                        style="color: var(--solare-golden-deep);">Grade
                                                        <?= h($proj['best_grade']) ?></small>
                                                <?php else: ?>
                                                    <span class="solare-tag-pill"><?= (int) $proj['progress_percent'] ?>%
                                                        Built</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="col-lg-5 solare-reveal">
                            <div
                                class="d-flex justify-content-between align-items-end mb-3 pb-2 border-bottom solare-hairline">
                                <div>
                                    <span class="solare-micro-kicker">Gamified Merit</span>
                                    <h2 class="h3 fw-bold mb-0 mt-1" style="font-family: 'Fraunces', serif;">Top Innovators
                                        (XP)</h2>
                                </div>
                                <a href="?page=leaderboard" class="solare-text-link small fw-semibold">Full Leaderboard <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>

                            <div class="ccn-card p-3 p-md-4">
                                <div class="solare-leader-list">
                                    <?php $rank = 1;
                                    foreach ($topLeaderboard as $leader): ?>
                                        <a href="?page=portfolio&amp;id=<?= (int) $leader['id'] ?>"
                                            class="solare-leader-row text-decoration-none">
                                            <div class="d-flex align-items-center gap-3">
                                                <span class="solare-leader-rank font-mono">#<?= $rank++ ?></span>
                                                <div>
                                                    <div class="solare-leader-name solare-morph"><?= h($leader['full_name']) ?>
                                                    </div>
                                                    <div class="text-muted" style="font-size: 0.78rem;">
                                                        <?= h($leader['college_code']) ?> &bull;
                                                        <?= (int) $leader['badge_count'] ?> badges</div>
                                                </div>
                                            </div>
                                            <span class="solare-xp-pill font-mono"><?= (int) $leader['xp_points'] ?> XP</span>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="solare-campus-strip mt-5 pt-4 border-top solare-hairline solare-reveal">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <span class="solare-micro-kicker mb-0">Featured Partner Campuses</span>
                            <span class="small solare-muted">Inter-college collaboration across Nepal</span>
                        </div>
                        <div class="row g-3">
                            <?php foreach ($featuredColleges as $col): ?>
                                <div class="col-6 col-md-4 col-lg-2">
                                    <div class="solare-campus-tile h-100">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="fw-bold font-mono small"
                                                style="color: var(--solare-golden-deep);"><?= h($col['short_code']) ?></span>
                                            <span class="small text-muted">P<?= (int) $col['province'] ?></span>
                                        </div>
                                        <div class="small fw-semibold text-truncate" title="<?= h($col['name']) ?>">
                                            <?= h($col['name']) ?></div>
                                        <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                            <?= (int) $col['student_count'] ?> builders &bull;
                                            <?= (int) $col['total_college_xp'] ?> XP</div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 7. Warm Sunrise Closing Banner -->
            <section class="solare-closing-cta py-5">
                <div class="container py-lg-5 text-center solare-reveal">
                    <span class="solare-micro-kicker">Start Creating With Bridge X</span>
                    <h2 class="solare-closing-title mt-2 mb-4">
                        Build together across <em class="solare-italic">every campus</em>
                    </h2>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        <a href="<?= $currentUser !== null ? '?page=teams' : '?page=register' ?>"
                            class="solare-btn solare-btn-dark">
                            <span
                                class="solare-btn-label"><?= $currentUser !== null ? 'Go to My Teams' : 'Join Campus Connect' ?></span>
                            <span class="solare-btn-circle" aria-hidden="true">
                                <i class="bi bi-arrow-right solare-arrow-out"></i>
                                <i class="bi bi-arrow-right solare-arrow-in"></i>
                            </span>
                        </a>
                        <a href="?page=showcase" class="solare-btn solare-btn-ghost">
                            <span class="solare-btn-label">View Prototypes</span>
                            <span class="solare-btn-circle" aria-hidden="true">
                                <i class="bi bi-stars solare-arrow-out"></i>
                                <i class="bi bi-arrow-right solare-arrow-in"></i>
                            </span>
                        </a>
                    </div>
                </div>
            </section>

        <?php elseif ($page === 'challenges'): ?>
            <?php
            $q = trim((string) ($_GET['q'] ?? ''));
            $cat = (string) ($_GET['category'] ?? '');
            $diff = (string) ($_GET['difficulty'] ?? '');
            $track = (string) ($_GET['track'] ?? '');

            $categories = array_values(array_unique(array_column($challengesStore, 'category')));
            sort($categories);

            $filtered = array_values(array_filter($challengesStore, static function (array $ch) use ($q, $cat, $diff, $track): bool {
                if ($cat !== '' && $ch['category'] !== $cat) {
                    return false;
                }
                if ($diff !== '' && $ch['difficulty'] !== $diff) {
                    return false;
                }
                if ($track !== '' && $ch['track'] !== $track) {
                    return false;
                }
                if ($q !== '') {
                    $haystack = strtolower($ch['title'] . ' ' . $ch['organization_name'] . ' ' . $ch['required_skills'] . ' ' . $ch['summary']);
                    if (!str_contains($haystack, strtolower($q))) {
                        return false;
                    }
                }
                return true;
            }));

            $perPage = 6;
            $totalItems = count($filtered);
            $totalPages = max(1, (int) ceil($totalItems / $perPage));
            $curPage = max(1, min($totalPages, (int) ($_GET['p'] ?? 1)));
            $pagedItems = array_slice($filtered, ($curPage - 1) * $perPage, $perPage);
            ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                        <div>
                            <span class="solare-micro-kicker">Connect &amp; Solve &bull; Real-World Briefs</span>
                            <h1 class="solare-page-title mt-1 mb-2">Real-World Innovation <em
                                    class="solare-italic">Challenges</em></h1>
                            <p class="solare-muted mb-0" style="max-width: 640px;">Search, filter &amp; explore active
                                innovation problem statements across Nepal's colleges and industry partners.</p>
                        </div>
                        <a href="?page=teams" class="solare-btn solare-btn-primary">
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
                    <form class="row g-3 align-items-end" method="GET" action="">
                        <input type="hidden" name="page" value="challenges">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold" for="filterQ">Search Challenges</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                                <input id="filterQ" name="q" type="search" class="form-control" value="<?= h($q) ?>"
                                    placeholder="Skill, title, organization...">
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
                                <option value="SOCIAL_IMPACT" <?= $track === 'SOCIAL_IMPACT' ? 'selected' : '' ?>>SOCIAL_IMPACT
                                </option>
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
                        <div class="col-12">
                            <div class="ccn-card p-5 text-center text-muted">
                                No challenges matched your filter criteria. <a href="?page=challenges" class="fw-semibold">Reset
                                    filters</a>.
                            </div>
                        </div>
                    <?php else: ?>
                        <?php foreach ($pagedItems as $ch): ?>
                            <div class="col-md-6 col-lg-4">
                                <?php renderChallengeCard($ch); ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>

                <?php if ($totalPages > 1): ?>
                    <nav class="mt-4 d-flex justify-content-center" aria-label="Challenges pagination">
                        <ul class="pagination">
                            <?php for ($p = 1; $p <= $totalPages; $p++): ?>
                                <li class="page-item <?= $p === $curPage ? 'active' : '' ?>">
                                    <a class="page-link"
                                        href="?page=challenges&amp;p=<?= $p ?>&amp;q=<?= urlencode($q) ?>&amp;category=<?= urlencode($cat) ?>&amp;difficulty=<?= urlencode($diff) ?>&amp;track=<?= urlencode($track) ?>"><?= $p ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            </div>

        <?php elseif ($page === 'challenge'): ?>
            <?php
            $chId = (int) ($_GET['id'] ?? 1);
            $challenge = $challengesStore[$chId] ?? reset($challengesStore);
            $reqSkills = array_filter(array_map('trim', explode(',', (string) $challenge['required_skills'])));
            $participatingTeams = array_values(array_filter($teamsStore, static fn($t) => (int) $t['challenge_id'] === (int) $challenge['id']));
            ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <nav aria-label="breadcrumb" class="mb-2">
                        <ol class="breadcrumb small mb-0">
                            <li class="breadcrumb-item"><a href="?page=challenges">Challenges</a></li>
                            <li class="breadcrumb-item active"><?= h($challenge['title']) ?></li>
                        </ol>
                    </nav>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <span class="solare-tag-pill"><?= h($challenge['category']) ?></span>
                        <span class="solare-live-pill py-1 px-3 font-mono"
                            style="font-size: 0.74rem;"><?= h($challenge['track']) ?> TRACK</span>
                        <span class="solare-live-pill py-1 px-3"
                            style="font-size: 0.74rem;"><?= h($challenge['difficulty']) ?></span>
                    </div>
                    <h1 class="solare-page-title mb-2"><?= h($challenge['title']) ?></h1>
                    <p class="solare-muted mb-0">
                        Hosted by <strong><?= h($challenge['organization_name']) ?></strong> &bull; Scope:
                        <?= h($challenge['province_scope']) ?> &bull; Deadline:
                        <strong><?= h($challenge['deadline']) ?></strong>
                    </p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="ccn-card p-4 p-md-5">
                            <div class="solare-glow-panel p-3 p-md-4 mb-4">
                                <div class="solare-micro-kicker mb-2">Recommended Complementary Skills</div>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php foreach ($reqSkills as $sk): ?>
                                        <span class="skill-chip"><?= h($sk) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>

                            <h2 class="h4 fw-bold mb-3">Problem Statement &amp; Expectations</h2>
                            <div class="text-muted mb-4" style="white-space: pre-line; line-height: 1.7;">
                                <?= h($challenge['description']) ?></div>

                            <div class="d-flex flex-wrap align-items-center gap-2 pt-3 border-top solare-hairline">
                                <a href="?page=teams" class="solare-btn solare-btn-primary">
                                    <span class="solare-btn-label">Form a Team for This Challenge</span>
                                    <span class="solare-btn-circle" aria-hidden="true">
                                        <i class="bi bi-people solare-arrow-out"></i>
                                        <i class="bi bi-arrow-right solare-arrow-in"></i>
                                    </span>
                                </a>
                                <a href="?page=challenges" class="btn btn-outline-secondary rounded-pill px-3">
                                    <i class="bi bi-arrow-left me-1"></i>All Challenges
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ccn-card p-4 mb-4">
                            <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Challenge Summary</h2>
                            <ul class="list-unstyled small mb-0 d-flex flex-column gap-2">
                                <li class="d-flex justify-content-between"><span>Prize / Grant:</span><strong
                                        class="text-success"><?= h($challenge['prize_pool']) ?></strong></li>
                                <li class="d-flex justify-content-between"><span>Max Team
                                        Size:</span><strong><?= (int) $challenge['max_team_size'] ?> students</strong></li>
                                <li class="d-flex justify-content-between">
                                    <span>Organizer:</span><strong><?= h($challenge['organizer_name']) ?></strong></li>
                                <li class="d-flex justify-content-between"><span>Active
                                        Teams:</span><strong><?= count($participatingTeams) ?></strong></li>
                            </ul>
                        </div>

                        <div class="ccn-card p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="h6 fw-bold mb-0">Participating Teams</h2>
                                <a href="?page=teams" class="small text-decoration-none fw-semibold">+ Form Team</a>
                            </div>
                            <?php if (empty($participatingTeams)): ?>
                                <p class="small text-muted mb-0">No teams yet &mdash; be the first inter-college team to
                                    register!</p>
                            <?php else: ?>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($participatingTeams as $t):
                                        $distinctColleges = count(array_unique(array_column($t['members'], 'college_code')));
                                        ?>
                                        <div class="ccn-surface-subtle p-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong class="small"><?= h($t['name']) ?></strong>
                                                <span
                                                    class="badge bg-primary-subtle text-primary rounded-pill"><?= count($t['members']) ?>/<?= (int) $t['max_members'] ?></span>
                                            </div>
                                            <div class="text-muted mt-1" style="font-size: 0.78rem;">
                                                Lead: <?= h($t['members'][0]['full_name']) ?>
                                                (<?= h($t['members'][0]['college_code']) ?>) &bull; <?= $distinctColleges ?>
                                                colleges
                                            </div>
                                            <a href="?page=workspace&amp;id=<?= (int) $t['id'] ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill mt-2 w-100">Open Workspace</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'teams'): ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <span class="solare-micro-kicker">Inter-College Collaboration</span>
                    <h1 class="solare-page-title mt-1 mb-2">My Teams &amp; <em class="solare-italic">Invitations</em></h1>
                    <p class="solare-muted mb-0" style="max-width: 640px;">Form cross-campus squads, respond to peer
                        invitations, and enter your shared project workspace.</p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-7">
                        <!-- Incoming Invitations -->
                        <div class="ccn-card p-4 mb-4">
                            <h2 class="h5 fw-bold mb-3"><i class="bi bi-envelope-paper me-2 text-primary"></i>Team
                                Invitations Inbox</h2>
                            <div class="d-flex flex-column gap-3">
                                <?php foreach ($invitationsStore as $inv): ?>
                                    <div class="ccn-surface-subtle p-3">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <div>
                                                <span
                                                    class="badge bg-primary-subtle text-primary rounded-pill mb-1"><?= h($inv['challenge_title']) ?></span>
                                                <h3 class="h6 fw-bold mb-1"><?= h($inv['team_name']) ?></h3>
                                                <div class="small text-muted mb-1">
                                                    Invited by <strong><?= h($inv['sender_name']) ?></strong>
                                                    (<?= h($inv['sender_college']) ?>)
                                                </div>
                                            </div>
                                            <span class="solare-tag-pill"><?= h($inv['role_tag']) ?></span>
                                        </div>
                                        <p class="small text-muted mb-2"><?= h($inv['message']) ?></p>

                                        <div class="d-flex flex-wrap gap-2">
                                            <?php if ($inv['status'] === 'pending'): ?>
                                                <form method="POST" action="?page=teams">
                                                    <input type="hidden" name="action" value="respond_invite">
                                                    <input type="hidden" name="invitation_id" value="<?= (int) $inv['id'] ?>">
                                                    <input type="hidden" name="decision" value="accepted">
                                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                        <i class="bi bi-check-lg me-1"></i>Accept &amp; Join (+40 XP)
                                                    </button>
                                                </form>
                                                <form method="POST" action="?page=teams">
                                                    <input type="hidden" name="action" value="respond_invite">
                                                    <input type="hidden" name="invitation_id" value="<?= (int) $inv['id'] ?>">
                                                    <input type="hidden" name="decision" value="declined">
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-secondary rounded-pill px-3">Decline</button>
                                                </form>
                                            <?php else: ?>
                                                <span
                                                    class="badge bg-<?= $inv['status'] === 'accepted' ? 'success' : 'secondary' ?>-subtle text-<?= $inv['status'] === 'accepted' ? 'success' : 'secondary' ?> rounded-pill">
                                                    <?= strtoupper(h($inv['status'])) ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Active Teams -->
                        <div class="ccn-card p-4">
                            <h2 class="h5 fw-bold mb-3"><i class="bi bi-people-fill me-2 text-primary"></i>Active
                                Inter-College Teams</h2>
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
                                                    <span
                                                        class="skill-chip"><?= count($t['members']) ?>/<?= (int) $t['max_members'] ?>
                                                        Members</span>
                                                    <span class="skill-chip skill-chip-teal"><?= $distinctColleges ?>
                                                        Colleges</span>
                                                    <span
                                                        class="skill-chip skill-chip-amber"><?= (int) $t['project']['progress_percent'] ?>%
                                                        Milestones</span>
                                                </div>
                                            </div>
                                            <div class="d-flex flex-column gap-2">
                                                <a href="?page=workspace&amp;id=<?= (int) $t['id'] ?>"
                                                    class="btn btn-sm btn-primary rounded-pill px-3">Open Workspace</a>
                                                <a href="?page=challenge&amp;id=<?= (int) $t['challenge_id'] ?>"
                                                    class="btn btn-sm btn-outline-primary rounded-pill px-3">View Challenge</a>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Create Team Form -->
                    <div class="col-lg-5">
                        <div class="ccn-card p-4">
                            <h2 class="h5 fw-bold mb-1"><i class="bi bi-plus-circle me-2 text-primary"></i>Form a New
                                Inter-College Team</h2>
                            <p class="small text-muted mb-3">Automatically provisions a collaborative workspace, project
                                tracker, and 3 starter milestones.</p>

                            <form method="POST" action="?page=teams">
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
                                    <input type="text" name="name" class="form-control" required
                                        placeholder="e.g. Everest CodeCrafters">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Project Prototype Title *</label>
                                    <input type="text" name="project_title" class="form-control" required
                                        placeholder="e.g. Smart Rural Tele-Clinic">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label small fw-semibold">Project Abstract</label>
                                    <textarea name="project_abstract" rows="2" class="form-control"
                                        placeholder="Brief summary of the solution you are building..."></textarea>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-8">
                                        <label class="form-label small fw-semibold">Skills Needed</label>
                                        <input type="text" name="needed_skills" class="form-control"
                                            placeholder="PHP, UI/UX Design, MySQL">
                                    </div>
                                    <div class="col-4">
                                        <label class="form-label small fw-semibold">Max Members</label>
                                        <input type="number" name="max_members" class="form-control" min="2" max="6"
                                            value="4">
                                    </div>
                                </div>
                                <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">Create
                                    Team &amp; Launch Workspace</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'workspace'): ?>
            <?php
            $teamId = (int) ($_GET['id'] ?? 1);
            $team = $teamsStore[$teamId] ?? reset($teamsStore);
            $project = $team['project'];
            $chInfo = $challengesStore[$team['challenge_id']] ?? reset($challengesStore);
            $collegesDistinct = count(array_unique(array_column($team['members'], 'college_code')));
            $milestonesByStatus = ['todo' => [], 'in_progress' => [], 'completed' => []];
            foreach ($project['milestones'] as $m) {
                $milestonesByStatus[$m['status']][] = $m;
            }
            ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <div class="d-flex flex-wrap gap-2 mb-2">
                                <span class="solare-tag-pill"><?= h($chInfo['title']) ?></span>
                                <span class="solare-live-pill py-1 px-3"
                                    style="font-size: 0.74rem;"><?= $collegesDistinct ?> Partner Colleges</span>
                                <span class="solare-live-pill py-1 px-3 font-mono"
                                    style="font-size: 0.74rem;"><?= h($chInfo['track']) ?></span>
                            </div>
                            <h1 class="solare-page-title mb-2"><?= h($project['title']) ?></h1>
                            <p class="solare-muted mb-3"><?= h($project['abstract']) ?></p>
                            <div class="d-flex flex-wrap gap-2">
                                <?php foreach ($team['members'] as $m): ?>
                                    <a href="?page=portfolio&amp;id=<?= isset($students[$m['id']]) ? (int) $m['id'] : 2 ?>"
                                        class="skill-chip text-decoration-none">
                                        <i class="bi bi-person-fill"></i>
                                        <?= h($m['full_name']) ?> (<?= h($m['college_code']) ?>)
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="ccn-card p-4 text-lg-end">
                                <div class="mb-2">
                                    <span class="solare-micro-kicker d-block">Milestone Progress</span>
                                    <span class="stat-kpi"
                                        style="font-size: 2.5rem;"><?= (int) $project['progress_percent'] ?>%</span>
                                </div>
                                <div class="progress mb-3" style="height: 10px; background: var(--solare-pill-bg);">
                                    <div class="progress-bar"
                                        style="width: <?= (int) $project['progress_percent'] ?>%; background: linear-gradient(90deg, var(--solare-golden-deep), var(--solare-golden));">
                                    </div>
                                </div>
                                <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                                    <a href="?page=teams" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        <i class="bi bi-arrow-left me-1"></i>All Teams
                                    </a>
                                    <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>">
                                        <input type="hidden" name="action" value="endorse_project">
                                        <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                        <input type="hidden" name="return_to"
                                            value="?page=workspace&id=<?= (int) $team['id'] ?>">
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">
                                            <i class="bi bi-hand-thumbs-up me-1"></i>Endorse
                                            (<?= (int) $project['endorsements'] ?>)
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <div class="container py-5">
                <!-- Milestone Kanban -->
                <div class="ccn-card p-4 mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <div>
                            <h2 class="h5 fw-bold mb-0"><i class="bi bi-kanban me-2 text-primary"></i>Milestone &amp;
                                Contribution Kanban</h2>
                            <small class="text-muted">Track team progress across To Do, In Progress, and Completed
                                phases.</small>
                        </div>
                        <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>"
                            class="d-flex flex-wrap gap-2">
                            <input type="hidden" name="action" value="add_milestone">
                            <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                            <input type="text" name="title" class="form-control form-control-sm"
                                placeholder="New milestone title..." required style="width: 220px;">
                            <input type="number" name="weight_points" class="form-control form-control-sm" value="20"
                                min="5" max="100" style="width: 80px;" title="Weight Points">
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3">+ Add</button>
                        </form>
                    </div>

                    <div class="row g-3">
                        <?php
                        $colMeta = [
                            'todo' => ['label' => 'To Do', 'color' => 'secondary'],
                            'in_progress' => ['label' => 'In Progress', 'color' => 'primary'],
                            'completed' => ['label' => 'Completed', 'color' => 'success'],
                        ];
                        foreach ($colMeta as $statusKey => $meta): ?>
                            <div class="col-md-4">
                                <div class="kanban-col">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span
                                            class="badge bg-<?= $meta['color'] ?>-subtle text-<?= $meta['color'] ?> rounded-pill px-3"><?= $meta['label'] ?></span>
                                        <span
                                            class="small font-mono text-muted"><?= count($milestonesByStatus[$statusKey]) ?></span>
                                    </div>
                                    <?php foreach ($milestonesByStatus[$statusKey] as $ms): ?>
                                        <div class="milestone-card">
                                            <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                                <strong class="small"><?= h($ms['title']) ?></strong>
                                                <span
                                                    class="badge bg-light text-dark border font-mono"><?= (int) $ms['weight_points'] ?>w</span>
                                            </div>
                                            <p class="text-muted mb-2" style="font-size: 0.78rem;"><?= h($ms['description']) ?></p>
                                            <div class="d-flex gap-1 flex-wrap">
                                                <?php if ($statusKey !== 'todo'): ?>
                                                    <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="action" value="move_milestone">
                                                        <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="milestone_id" value="<?= (int) $ms['id'] ?>">
                                                        <input type="hidden" name="status" value="todo">
                                                        <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                                            style="font-size: 0.72rem;">To Do</button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if ($statusKey !== 'in_progress'): ?>
                                                    <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="action" value="move_milestone">
                                                        <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="milestone_id" value="<?= (int) $ms['id'] ?>">
                                                        <input type="hidden" name="status" value="in_progress">
                                                        <button type="submit" class="btn btn-outline-primary btn-sm py-0 px-2"
                                                            style="font-size: 0.72rem;">Active</button>
                                                    </form>
                                                <?php endif; ?>
                                                <?php if ($statusKey !== 'completed'): ?>
                                                    <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="action" value="move_milestone">
                                                        <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                                        <input type="hidden" name="milestone_id" value="<?= (int) $ms['id'] ?>">
                                                        <input type="hidden" name="status" value="completed">
                                                        <button type="submit" class="btn btn-outline-success btn-sm py-0 px-2"
                                                            style="font-size: 0.72rem;">Complete</button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="ccn-card p-4 h-100">
                            <h2 class="h5 fw-bold mb-2"><i class="bi bi-stack me-2 text-primary"></i>Project Overview &amp;
                                Tech Stack</h2>
                            <p class="small text-muted mb-3"><?= h($team['tagline']) ?></p>
                            <div class="d-flex flex-wrap gap-1 mb-4">
                                <?php foreach (array_filter(array_map('trim', explode(',', (string) $project['tech_stack']))) as $tech): ?>
                                    <span class="skill-chip"><?= h($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <div class="ccn-surface-subtle p-3">
                                <div class="small fw-semibold mb-1">Open Roles / Skills Needed</div>
                                <div class="small text-muted"><?= h($team['needed_skills']) ?></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="ccn-card p-4 h-100">
                            <h2 class="h5 fw-bold mb-3"><i class="bi bi-chat-square-text me-2 text-primary"></i>Mentor &amp;
                                Peer Review Feed</h2>
                            <form method="POST" action="?page=workspace&amp;id=<?= (int) $team['id'] ?>" class="mb-3">
                                <input type="hidden" name="action" value="add_comment">
                                <input type="hidden" name="team_id" value="<?= (int) $team['id'] ?>">
                                <div class="input-group">
                                    <input type="text" name="comment_text" class="form-control" required
                                        placeholder="Post mentor guidance or review feedback...">
                                    <button type="submit" class="btn btn-outline-primary">Post</button>
                                </div>
                            </form>
                            <div class="d-flex flex-column gap-2">
                                <?php if (empty($project['comments'])): ?>
                                    <p class="small text-muted mb-0">No comments yet. Start the discussion above.</p>
                                <?php else: ?>
                                    <?php foreach ($project['comments'] as $c): ?>
                                        <div class="ccn-surface-subtle p-3">
                                            <div class="d-flex justify-content-between small mb-1">
                                                <strong><?= h($c['full_name']) ?> (<?= h($c['college_code']) ?>)</strong>
                                                <span class="text-muted"><?= h($c['created_at']) ?></span>
                                            </div>
                                            <div class="small text-muted"><?= h($c['comment_text']) ?></div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'showcase'): ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <span class="solare-micro-kicker">Public Innovation Outcomes</span>
                    <h1 class="solare-page-title mt-1 mb-2">Student Project <em class="solare-italic">Showcase</em></h1>
                    <p class="solare-muted mb-0" style="max-width: 640px;">Verified cross-campus student prototypes, team
                        deliverables, and peer-endorsed solutions built across Nepal.</p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row g-4">
                    <?php foreach ($teamsStore as $tm):
                        $proj = $tm['project'];
                        $campusCount = count(array_unique(array_column($tm['members'], 'college_code')));
                        ?>
                        <div class="col-md-6 col-lg-4">
                            <article class="ccn-card ccn-card-hover p-4 h-100 d-flex flex-column">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span
                                        class="badge bg-primary-subtle text-primary rounded-pill"><?= h($proj['category']) ?></span>
                                    <?php if (!empty($proj['best_score'])): ?>
                                        <span
                                            class="badge bg-success text-white rounded-pill font-mono"><?= number_format((float) $proj['best_score'], 1) ?>
                                            &bull; <?= h($proj['best_grade']) ?></span>
                                    <?php else: ?>
                                        <span
                                            class="badge bg-info-subtle text-info rounded-pill"><?= strtoupper(h($proj['stage'])) ?></span>
                                    <?php endif; ?>
                                </div>

                                <h2 class="h5 fw-bold mb-1"><?= h($proj['title']) ?></h2>
                                <div class="small text-muted mb-2"><?= h($tm['name']) ?> &bull; <?= $campusCount ?> partner
                                    campuses</div>
                                <p class="small text-muted flex-grow-1 mb-3"><?= h($proj['abstract']) ?></p>

                                <div class="d-flex flex-wrap gap-1 mb-3">
                                    <?php foreach (array_slice(array_filter(array_map('trim', explode(',', (string) $proj['tech_stack']))), 0, 4) as $tech): ?>
                                        <span class="skill-chip"><?= h($tech) ?></span>
                                    <?php endforeach; ?>
                                </div>

                                <div class="border-top pt-3 d-flex justify-content-between align-items-center">
                                    <form method="POST" action="?page=showcase">
                                        <input type="hidden" name="action" value="endorse_project">
                                        <input type="hidden" name="team_id" value="<?= (int) $tm['id'] ?>">
                                        <input type="hidden" name="return_to" value="?page=showcase">
                                        <button type="submit" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                            <i
                                                class="bi bi-hand-thumbs-up-fill text-warning me-1"></i><?= (int) $proj['endorsements'] ?>
                                            Endorse
                                        </button>
                                    </form>
                                    <a href="?page=workspace&amp;id=<?= (int) $tm['id'] ?>"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">Inspect</a>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        <?php elseif ($page === 'leaderboard'): ?>
            <?php
            $sortedColleges = $colleges;
            usort($sortedColleges, static fn($a, $b) => $b['total_college_xp'] <=> $a['total_college_xp']);
            ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <span class="solare-micro-kicker">Gamified Innovation Progress</span>
                    <h1 class="solare-page-title mt-1 mb-2">Nepal Inter-College <em class="solare-italic">Leaderboard</em>
                    </h1>
                    <p class="solare-muted mb-0" style="max-width: 660px;">National student innovator rankings, partner
                        campus collaboration standings, and community achievement badges.</p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="ccn-card p-4">
                            <h2 class="h5 fw-bold mb-3">Top Student Innovators</h2>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Rank</th>
                                            <th>Student</th>
                                            <th>Institution</th>
                                            <th>Province</th>
                                            <th>Badges</th>
                                            <th>XP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $r = 1;
                                        foreach ($students as $l): ?>
                                            <tr>
                                                <td class="font-mono fw-bold">#<?= $r++ ?></td>
                                                <td>
                                                    <a href="?page=portfolio&amp;id=<?= (int) $l['id'] ?>"
                                                        class="fw-semibold text-decoration-none"
                                                        style="color: var(--ccn-text);">
                                                        <?= h($l['full_name']) ?>
                                                    </a>
                                                    <div class="text-muted" style="font-size: 0.76rem;"><?= h($l['faculty']) ?>
                                                    </div>
                                                </td>
                                                <td><span class="skill-chip"><?= h($l['college_code']) ?></span></td>
                                                <td class="small text-muted"><?= h(provinceName((int) $l['province'])) ?></td>
                                                <td class="font-mono"><?= (int) $l['badge_count'] ?></td>
                                                <td class="font-mono fw-bold text-primary"><?= (int) $l['xp_points'] ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="ccn-card p-4 mb-4">
                            <h2 class="h5 fw-bold mb-3">Partner Campuses</h2>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach (array_slice($sortedColleges, 0, 8) as $cs): ?>
                                    <div
                                        class="ccn-surface-subtle p-2 px-3 d-flex justify-content-between align-items-center small">
                                        <div>
                                            <strong><?= h($cs['short_code']) ?></strong>
                                            <span class="text-muted ms-1">P<?= (int) $cs['province'] ?></span>
                                        </div>
                                        <span class="font-mono text-primary fw-bold"><?= (int) $cs['total_college_xp'] ?>
                                            XP</span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="ccn-card p-4">
                            <h2 class="h5 fw-bold mb-3">Achievement Badges</h2>
                            <div class="d-flex flex-column gap-2">
                                <?php foreach ($badgesCatalog as $b): ?>
                                    <div class="ccn-surface-subtle p-2 px-3 small">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= h($b['name']) ?></strong>
                                            <span
                                                class="badge bg-warning-subtle text-warning-emphasis">+<?= (int) $b['xp_reward'] ?>
                                                XP</span>
                                        </div>
                                        <div class="text-muted" style="font-size: 0.76rem;"><?= h($b['description']) ?></div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'portfolio'): ?>
            <?php
            $studentId = (int) ($_GET['id'] ?? 2);
            $profile = $students[$studentId] ?? $students[2];
            $studentTeams = array_values(array_filter($teamsStore, static function (array $t) use ($profile): bool {
                foreach ($t['members'] as $m) {
                    if ((int) $m['id'] === (int) $profile['id']) {
                        return true;
                    }
                }
                return false;
            }));
            ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-4">
                        <div class="d-flex align-items-center gap-4">
                            <div class="brand-mark flex-shrink-0"
                                style="width: 82px; height: 82px; font-size: 2.1rem; border-radius: 50%;">
                                <?= h(strtoupper(substr($profile['full_name'], 0, 1))) ?>
                            </div>
                            <div>
                                <span class="solare-micro-kicker">Verified Innovator Portfolio</span>
                                <h1 class="solare-page-title mt-1 mb-1"><?= h($profile['full_name']) ?></h1>
                                <div class="small fw-semibold"><?= h($profile['college_name']) ?> &bull;
                                    <?= h($profile['faculty']) ?> &bull; <?= h(provinceName((int) $profile['province'])) ?>
                                </div>
                            </div>
                        </div>
                        <div class="solare-live-pill">
                            <span class="font-mono fw-bold fs-6"><?= (int) $profile['xp_points'] ?> XP</span>
                            <span class="text-muted">&bull;</span>
                            <span><?= count($profile['badges']) ?> Badges</span>
                            <span class="text-muted">&bull;</span>
                            <span><?= (int) $profile['availability_hours'] ?> hrs/wk</span>
                        </div>
                    </div>
                </div>
            </section>

            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-4">
                        <div class="ccn-card p-4 text-center">
                            <div class="solare-glow-panel p-3 mb-3">
                                <div class="solare-micro-kicker">Verified Standing</div>
                                <div class="stat-kpi"><?= (int) $profile['xp_points'] ?> XP</div>
                                <div class="small text-muted"><?= count($profile['badges']) ?> Verified Badges &bull;
                                    <?= (int) $profile['availability_hours'] ?> hrs/wk</div>
                            </div>

                            <p class="small text-muted text-start mb-3"><?= h($profile['bio']) ?></p>

                            <div class="d-flex flex-wrap gap-1 justify-content-center mb-3">
                                <?php foreach ($profile['skills'] as $sk): ?>
                                    <span class="skill-chip"><?= h($sk) ?></span>
                                <?php endforeach; ?>
                            </div>

                            <?php if (!empty($profile['github_url'])): ?>
                                <a href="<?= h($profile['github_url']) ?>" target="_blank" rel="noopener"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                    <i class="bi bi-github me-1"></i>GitHub Profile
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="col-lg-8">
                        <div class="ccn-card p-4 mb-4">
                            <h2 class="h5 fw-bold mb-3"><i class="bi bi-award-fill text-warning me-2"></i>Earned Achievement
                                Badges</h2>
                            <div class="row g-3">
                                <?php foreach ($profile['badges'] as $b): ?>
                                    <div class="col-md-6">
                                        <div class="ccn-surface-subtle p-3 h-100">
                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                <strong class="small"><?= h($b['name']) ?></strong>
                                                <span
                                                    class="badge bg-warning-subtle text-warning-emphasis rounded-pill"><?= h($b['tier']) ?>
                                                    &bull; +<?= (int) $b['xp_reward'] ?> XP</span>
                                            </div>
                                            <div class="small text-muted"><?= h($b['reason']) ?></div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="ccn-card p-4">
                            <h2 class="h5 fw-bold mb-3"><i class="bi bi-people me-2 text-primary"></i>Inter-College Projects
                            </h2>
                            <?php if (empty($studentTeams)): ?>
                                <p class="small text-muted mb-0">No active teams listed yet.</p>
                            <?php else: ?>
                                <div class="d-flex flex-column gap-2">
                                    <?php foreach ($studentTeams as $t):
                                        $chName = $challengesStore[$t['challenge_id']]['title'] ?? 'Innovation Challenge';
                                        $distinctCols = count(array_unique(array_column($t['members'], 'college_code')));
                                        ?>
                                        <div class="ccn-surface-subtle p-3 d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="fw-bold small"><?= h($t['project']['title']) ?></div>
                                                <div class="small text-muted"><?= h($chName) ?> &bull; <?= $distinctCols ?> colleges
                                                </div>
                                            </div>
                                            <a href="?page=workspace&amp;id=<?= (int) $t['id'] ?>"
                                                class="btn btn-sm btn-outline-primary rounded-pill">View</a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'login'): ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2 text-center">
                    <span class="solare-micro-kicker">Secure Academic Access</span>
                    <h1 class="solare-page-title mt-1 mb-2">Welcome Back to <em class="solare-italic">Campus Connect</em>
                    </h1>
                    <p class="solare-muted mx-auto mb-0" style="max-width: 580px;">Sign in with your institutional account
                        or preview any role with 1-click access.</p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row justify-content-center g-4">
                    <div class="col-lg-5">
                        <div class="ccn-card p-4 p-md-5 h-100">
                            <h2 class="h4 fw-bold mb-1">Sign In</h2>
                            <p class="text-muted small mb-4">Enter your verified academic credentials below.</p>

                            <form method="POST" action="?page=login">
                                <input type="hidden" name="action" value="login">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small" for="loginEmail">Email Address</label>
                                    <input id="loginEmail" name="email" type="email" class="form-control form-control-lg"
                                        placeholder="you@college.edu.np" required>
                                </div>
                                <div class="mb-4">
                                    <label class="form-label fw-semibold small" for="loginPassword">Password</label>
                                    <input id="loginPassword" name="password" type="password"
                                        class="form-control form-control-lg" placeholder="••••••••" required>
                                </div>
                                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-semibold">
                                    Sign In <i class="bi bi-box-arrow-in-right ms-1"></i>
                                </button>
                            </form>

                            <p class="text-center small text-muted mt-4 mb-0">
                                New student innovator? <a href="?page=register"
                                    class="fw-semibold text-decoration-none">Create your campus profile</a>
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="ccn-card p-4 p-md-5 h-100">
                            <span class="solare-tag-pill mb-2">Instant Preview Access</span>
                            <h2 class="h4 fw-bold mb-2">Role-Based Navigation Demo</h2>
                            <p class="small text-muted mb-3">
                                Select any campus role below to explore the signed-in navigation bar, team invitations, and
                                portfolio view.
                            </p>

                            <div class="d-grid gap-2">
                                <form method="POST" action="?page=login">
                                    <input type="hidden" name="action" value="demo_login">
                                    <input type="hidden" name="demo_email" value="aarav@campusconnect.np">
                                    <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                                        <div class="fw-bold"><i class="bi bi-mortarboard me-2 text-primary"></i>Student
                                            Innovator &mdash; Aarav Shrestha (HCK)</div>
                                        <div class="small text-muted">Challenges, Team Invitations, Kanban Workspace &amp;
                                            Portfolio</div>
                                    </button>
                                </form>

                                <form method="POST" action="?page=login">
                                    <input type="hidden" name="action" value="demo_login">
                                    <input type="hidden" name="demo_email" value="coordinator@hcoe.edu.np">
                                    <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                                        <div class="fw-bold"><i class="bi bi-building-check me-2 text-success"></i>College
                                            Coordinator &mdash; Suyog Maharjan (HCOE)</div>
                                        <div class="small text-muted">Challenge Coordination, Student Teams &amp; Campus
                                            Overview</div>
                                    </button>
                                </form>

                                <form method="POST" action="?page=login">
                                    <input type="hidden" name="action" value="demo_login">
                                    <input type="hidden" name="demo_email" value="admin@campusconnect.np">
                                    <button type="submit" class="btn solare-role-btn w-100 text-start p-3 rounded-4">
                                        <div class="fw-bold"><i class="bi bi-shield-lock me-2"></i>Platform Admin &mdash;
                                            Bridge X Governance</div>
                                        <div class="small text-muted">Full Platform Navigation &amp; Campus Directory
                                            Oversight</div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        <?php elseif ($page === 'register'): ?>
            <section class="solare-page-head">
                <div class="container position-relative z-2 text-center">
                    <span class="solare-micro-kicker">Join 16+ Partner Campuses</span>
                    <h1 class="solare-page-title mt-1 mb-2">Create Student <em class="solare-italic">Innovator</em> Profile
                    </h1>
                    <p class="solare-muted mx-auto mb-0" style="max-width: 620px;">Register your campus profile and core
                        skills to collaborate with peers across Nepal's 7 provinces.</p>
                </div>
            </section>

            <div class="container py-5">
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="ccn-card p-4 p-md-5">
                            <form method="POST" action="?page=register">
                                <input type="hidden" name="action" value="register">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Full Name *</label>
                                        <input type="text" name="full_name" class="form-control" required minlength="3"
                                            placeholder="e.g. Kritika Tamang">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Academic Email *</label>
                                        <input type="email" name="email" class="form-control" required
                                            placeholder="kritika@college.edu.np">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">College / Campus *</label>
                                        <select name="college_id" class="form-select" required>
                                            <option value="">Select your institution...</option>
                                            <?php foreach ($colleges as $col): ?>
                                                <option value="<?= (int) $col['id'] ?>">
                                                    <?= h($col['name']) ?> (<?= h($col['city']) ?> &bull;
                                                    P<?= (int) $col['province'] ?>)
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Password *</label>
                                        <input type="password" name="password" id="regPassword" class="form-control"
                                            required minlength="8" placeholder="Min 8 chars, 1 uppercase, 1 digit">
                                        <div class="progress mt-1" style="height: 5px;">
                                            <div id="pwStrengthBar" class="progress-bar" style="width: 0%;"></div>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label fw-semibold small">Faculty / Program</label>
                                        <input type="text" name="faculty" class="form-control"
                                            value="BSc (Hons) Computer Science">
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
                                        <input type="number" name="availability_hours" class="form-control" min="2" max="40"
                                            value="14">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">Domain Interests
                                            (comma-separated)</label>
                                        <input type="text" name="interests" class="form-control"
                                            placeholder="FinTech & GovTech, EdTech, AgriTech">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label fw-semibold small">GitHub URL (Optional)</label>
                                        <input type="url" name="github_url" class="form-control"
                                            placeholder="https://github.com/username">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label fw-semibold small">Short Bio</label>
                                        <textarea name="bio" rows="2" class="form-control"
                                            placeholder="What do you love building across hackathons and campus projects?"></textarea>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label fw-semibold small d-block mb-2">Select Your Skills</label>
                                        <div class="row g-2">
                                            <?php foreach ($allSkills as $idx => $skName): ?>
                                                <div class="col-6 col-md-4 col-lg-3">
                                                    <div class="form-check ccn-surface-subtle p-2 ps-4">
                                                        <input class="form-check-input" type="checkbox" name="skills[]"
                                                            value="<?= h($skName) ?>" id="sk<?= $idx ?>">
                                                        <label class="form-check-label small fw-medium" for="sk<?= $idx ?>">
                                                            <?= h($skName) ?>
                                                        </label>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>

                                    <div class="col-12 pt-2">
                                        <button type="submit" class="btn btn-primary btn-lg rounded-pill px-5">
                                            Complete Registration &amp; Enter Platform
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </main>

    <!-- Solare Deep Slate Footer -->
    <footer class="solare-footer pt-5 pb-4 mt-auto">
        <div class="container py-lg-4">
            <div class="solare-footer-wordmark mb-5">Campus Connect</div>
            <div class="row gy-4 pb-4">
                <div class="col-md-4">
                    <div class="solare-footer-heading">
                        <span>Platform</span>
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 mt-3">
                        <li><a href="?page=home" class="solare-footer-link">Home</a></li>
                        <li><a href="?page=challenges" class="solare-footer-link">Challenges</a></li>
                        <li><a href="?page=teams" class="solare-footer-link">Inter-College Teams</a></li>
                        <li><a href="?page=showcase" class="solare-footer-link">Project Showcase</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="solare-footer-heading">
                        <span>Community</span>
                        <i class="bi bi-arrow-up-right"></i>
                    </div>
                    <ul class="list-unstyled d-flex flex-column gap-2 mb-0 mt-3">
                        <li><a href="?page=leaderboard" class="solare-footer-link">XP Leaderboard</a></li>
                        <li><a href="?page=portfolio&amp;id=2" class="solare-footer-link">Student Portfolios</a></li>
                        <li><a href="?page=login" class="solare-footer-link">Sign In</a></li>
                        <li><a href="?page=register" class="solare-footer-link">Join Platform</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <div class="solare-footer-heading">
                        <span>Bridge X 2026</span>
                        <i class="bi bi-sun"></i>
                    </div>
                    <p class="small text-white-50 mt-3 mb-3">
                        Connect &bull; Team Up &bull; Challenge &bull; Create &mdash; Bridging Nepal's 7 provinces
                        through inter-college student innovation and open collaboration.
                    </p>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="?page=login" class="solare-footer-pill">Sign In</a>
                        <a href="?page=register" class="solare-footer-pill solare-footer-pill-gold">Join Platform</a>
                    </div>
                </div>
            </div>
            <div
                class="border-top border-white border-opacity-10 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small text-white-50">
                <span>Campus Connect Nepal &mdash; Bridge X (2026)</span>
                <span>Initial UI/UX Phase &bull; Inter-College Web Platform</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (() => {
            // Theme toggle persistence (Light / Dark Mode)
            const themeBtn = document.getElementById('themeToggleBtn');
            const themeIcon = document.getElementById('themeToggleIcon');
            const applyIcon = (theme) => {
                if (!themeIcon) return;
                themeIcon.className = theme === 'dark' ? 'bi bi-sun-fill' : 'bi bi-moon-stars';
            };
            applyIcon(document.documentElement.getAttribute('data-theme') || 'light');

            themeBtn?.addEventListener('click', () => {
                const current = document.documentElement.getAttribute('data-theme') || 'light';
                const next = current === 'dark' ? 'light' : 'dark';
                document.documentElement.setAttribute('data-theme', next);
                localStorage.setItem('ccn_theme', next);
                applyIcon(next);
            });

            // Solare homepage cursor radiance, scroll reveal & variable specimen tester
            const hero = document.querySelector('.solare-hero');
            if (hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                hero.addEventListener('pointermove', (e) => {
                    const rect = hero.getBoundingClientRect();
                    const x = ((e.clientX - rect.left) / rect.width) * 100;
                    const y = ((e.clientY - rect.top) / rect.height) * 100;
                    hero.style.setProperty('--mx', `${x.toFixed(1)}%`);
                    hero.style.setProperty('--my', `${y.toFixed(1)}%`);
                });
            }

            const reveals = document.querySelectorAll('.solare-reveal');
            if (reveals.length) {
                if ('IntersectionObserver' in window) {
                    const io = new IntersectionObserver((entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                entry.target.classList.add('is-visible');
                                io.unobserve(entry.target);
                            }
                        });
                    }, { threshold: 0.1 });
                    reveals.forEach((el) => io.observe(el));
                } else {
                    reveals.forEach((el) => el.classList.add('is-visible'));
                }
            }

            const preview = document.getElementById('solareSpecimenPreview');
            const sizeRange = document.getElementById('solareSizeRange');
            const weightRange = document.getElementById('solareWeightRange');
            const softRange = document.getElementById('solareSoftRange');
            const sizeVal = document.getElementById('solareSizeVal');
            const weightVal = document.getElementById('solareWeightVal');
            const softVal = document.getElementById('solareSoftVal');

            if (preview && sizeRange && weightRange && softRange) {
                const updateSpecimen = () => {
                    const px = Number(sizeRange.value);
                    const wght = Number(weightRange.value);
                    const soft = Number(softRange.value);
                    preview.style.fontSize = `${(px / 16).toFixed(2)}rem`;
                    preview.style.fontVariationSettings = `"wght" ${wght}, "SOFT" ${soft}, "opsz" 144`;
                    if (sizeVal) sizeVal.textContent = `${(px / 16).toFixed(1)}rem`;
                    if (weightVal) weightVal.textContent = String(wght);
                    if (softVal) softVal.textContent = String(soft);
                };
                [sizeRange, weightRange, softRange].forEach((input) => input.addEventListener('input', updateSpecimen));

                document.querySelectorAll('[data-solare-preset]').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        document.querySelectorAll('[data-solare-preset]').forEach((b) => b.classList.remove('active'));
                        btn.classList.add('active');
                        preview.textContent = btn.getAttribute('data-solare-preset') || '';
                        weightRange.value = btn.getAttribute('data-weight') || '360';
                        softRange.value = btn.getAttribute('data-soft') || '55';
                        updateSpecimen();
                    });
                });
                updateSpecimen();
            }

            // Registration password strength meter
            document.getElementById('regPassword')?.addEventListener('input', function (e) {
                const val = e.target.value;
                let score = 0;
                if (val.length >= 8) score += 35;
                if (/[A-Z]/.test(val)) score += 30;
                if (/[0-9]/.test(val)) score += 20;
                if (/[^A-Za-z0-9]/.test(val)) score += 15;
                const bar = document.getElementById('pwStrengthBar');
                if (bar) {
                    bar.style.width = score + '%';
                    bar.className = 'progress-bar ' + (score >= 85 ? 'bg-success' : (score >= 55 ? 'bg-warning' : 'bg-danger'));
                }
            });
        })();
    </script>
</body>

</html>