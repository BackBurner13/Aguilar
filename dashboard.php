<?php
session_start();
require 'cryptograph_process.php';

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$role = $_SESSION['role'] ?? 'student';
$user = $_SESSION['username'];
$page = $_GET['page'] ?? 'home';

$siteSettings = ['university_name' => 'AGUILAR UNIVERSITY', 'tagline' => ''];
if (file_exists('settings.json')) {
    $s = json_decode(file_get_contents('settings.json'), true);
    if (json_last_error() === JSON_ERROR_NONE) $siteSettings = array_merge($siteSettings, $s);
}

$navItems = [];
if ($role === 'admin') {
    $navItems = [
        'home'           => ['label' => 'Overview',        'icon' => 'grid'],
        'manage_users'   => ['label' => 'Manage Users',    'icon' => 'users'],
        'register_staff' => ['label' => 'Register Staff',  'icon' => 'user-plus'],
        'settings'       => ['label' => 'System Settings', 'icon' => 'settings'],
    ];
} elseif ($role === 'faculty') {
    $navItems = [
        'home'   => ['label' => 'Overview',         'icon' => 'grid'],
        'upload' => ['label' => 'Upload Materials', 'icon' => 'upload'],
        'grades' => ['label' => 'Manage Grades',    'icon' => 'chart'],
    ];
} else {
    $navItems = [
        'home'   => ['label' => 'Overview',          'icon' => 'grid'],
        'view'   => ['label' => 'View Materials',    'icon' => 'book'],
        'submit' => ['label' => 'Submit Assignment', 'icon' => 'send'],
    ];
}

$titles = [
    'home'           => 'Dashboard Overview',
    'manage_users'   => 'Manage Users',
    'register_staff' => 'Register Staff',
    'settings'       => 'System Settings',
    'upload'         => 'Upload Materials',
    'grades'         => 'Manage Grades',
    'view'           => 'Course Materials',
    'submit'         => 'Submit Assignment',
];

function navIcon($name) {
    $icons = [
        'grid'     => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="1.5" y="1.5" width="5" height="5" rx="0.8"/><rect x="9.5" y="1.5" width="5" height="5" rx="0.8"/><rect x="1.5" y="9.5" width="5" height="5" rx="0.8"/><rect x="9.5" y="9.5" width="5" height="5" rx="0.8"/></svg>',
        'users'    => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="6" cy="5" r="2.5"/><path d="M1 14c0-2.8 2-5 5-5s5 2.2 5 5"/><circle cx="12.5" cy="5.5" r="2"/><path d="M15 12.5c0-1.8-1-3.2-2.5-3.5"/></svg>',
        'user-plus'=> '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="6.5" cy="5.5" r="2.8"/><path d="M1 14c0-3 2.5-5.5 5.5-5.5s5.5 2.5 5.5 5.5"/><path d="M12.5 7v4M10.5 9h4"/></svg>',
        'settings' => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="8" cy="8" r="2.2"/><path d="M8 1.5v1.4M8 13v1.5M1.5 8H3M13 8h1.5M3.2 3.2l1 1M11.8 11.8l1 1M3.2 12.8l1-1M11.8 4.2l1-1"/></svg>',
        'upload'   => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M2.5 11v2a1 1 0 001 1h9a1 1 0 001-1v-2"/><path d="M8 2v8M5.5 4.5L8 2l2.5 2.5"/></svg>',
        'chart'    => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><rect x="1.5" y="8.5" width="3" height="5" rx="0.4"/><rect x="6.5" y="5.5" width="3" height="8" rx="0.4"/><rect x="11.5" y="2.5" width="3" height="11" rx="0.4"/></svg>',
        'book'     => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 2.5h4.5c1.1 0 2 .9 2 2V14c0-1.1-.9-2-2-2H3V2.5z"/><path d="M13 2.5H8.5c-1.1 0-2 .9-2 2V14c0-1.1.9-2 2-2H13V2.5z"/></svg>',
        'send'     => '<svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M14 2L7.5 8.5"/><path d="M14 2L9.5 14.5l-2-5.5L2 7l12-5z"/></svg>',
    ];
    return $icons[$name] ?? '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($siteSettings['university_name']) ?> — Portal</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Core brand */
            --blue:         #1A3A6B;
            --blue-mid:     #2251A3;
            --blue-light:   #3468C0;
            --blue-pale:    #E8F0FC;
            --blue-mist:    #EEF3FB;
            --yellow:       #F5C518;
            --yellow-light: #FFD740;
            --yellow-pale:  #FFFBE8;
            --yellow-dark:  #C9A000;
            --black:        #0D0F14;
            --black-mid:    #1A1D24;
            --charcoal:     #2C3140;
            --slate:        #556070;
            --mist:         #E4E8F0;
            --border:       #D0D8E8;
            --white:        #FFFFFF;
            --off-white:    #F8FAFD;

            /* Aliases for sub-pages */
            --dark:         #0D0F14;
            --dark-mid:     #1A1D24;
            --gray:         #556070;
            --gray-dark:    #374151;
            --gray-light:   #D0D8E8;
            --gray-faint:   #F0F4FA;
            --off:          #F8FAFD;
            --text:         #0D0F14;
            --muted:        #556070;
            --red:          #C53030;
            --red-dark:     #9B2C2C;
            --red-pale:     #FFF5F5;
            --green:        #16a34a;
            --green-pale:   #F0FFF4;
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--off-white);
            color: var(--text);
            min-height: 100vh;
        }

        /* ================================================================
           ADMIN: TOP-NAV SHELL (full-width, no sidebar)
           ================================================================ */
        <?php if ($role === 'admin'): ?>

        .admin-shell { display: flex; flex-direction: column; min-height: 100vh; }

        /* TOP NAV */
        .admin-topnav {
            background: var(--black);
            height: 64px;
            display: flex;
            align-items: center;
            padding: 0 32px;
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 2px 16px rgba(0,0,0,0.4);
            border-bottom: 2px solid rgba(245,197,24,0.2);
        }

        .atn-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-right: 48px;
            flex-shrink: 0;
        }

        .atn-emblem {
            width: 34px; height: 34px;
            background: var(--yellow);
            border-radius: 7px;
            display: flex; align-items: center; justify-content: center;
        }

        .atn-emblem svg { width: 16px; height: 16px; fill: none; stroke: var(--black); stroke-width: 2.2; stroke-linecap: round; stroke-linejoin: round; }

        .atn-wordmark {
            font-family: 'Playfair Display', serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: 1.5px;
        }

        .atn-wordmark span { color: var(--yellow); }

        .atn-nav { display: flex; align-items: center; gap: 2px; flex: 1; }

        .atn-nav a {
            display: flex;
            align-items: center;
            gap: 7px;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            font-weight: 600;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            transition: all 0.18s;
            letter-spacing: 0.2px;
        }

        .atn-nav a svg { width: 14px; height: 14px; opacity: 0.6; flex-shrink: 0; transition: opacity 0.18s; }
        .atn-nav a:hover { color: var(--white); background: rgba(255,255,255,0.06); }
        .atn-nav a:hover svg { opacity: 1; }

        .atn-nav a.active {
            color: var(--yellow);
            background: rgba(245,197,24,0.1);
            border: 1px solid rgba(245,197,24,0.15);
        }

        .atn-nav a.active svg { opacity: 1; stroke: var(--yellow); }

        .atn-right {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: auto;
        }

        .atn-date {
            font-size: 0.75rem;
            color: rgba(255,255,255,0.3);
            letter-spacing: 0.3px;
        }

        .atn-role-tag {
            padding: 4px 11px;
            background: rgba(245,197,24,0.12);
            border: 1px solid rgba(245,197,24,0.2);
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--yellow);
        }

        .atn-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--blue);
            color: var(--white);
            font-size: 0.72rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            border: 2px solid rgba(245,197,24,0.25);
        }

        .atn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 7px 14px;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 8px;
            color: rgba(255,255,255,0.5);
            font-size: 0.78rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s;
        }

        .atn-logout svg { width: 12px; height: 12px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
        .atn-logout:hover { background: rgba(197,48,48,0.15); border-color: rgba(197,48,48,0.3); color: #fca5a5; }

        /* Breadcrumb bar */
        .admin-subbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 10px 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .asb-breadcrumb {
            font-size: 0.76rem;
            color: var(--slate);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .asb-breadcrumb .sep { color: var(--border); }
        .asb-breadcrumb .current { color: var(--blue); font-weight: 600; }

        .asb-right { font-size: 0.76rem; color: var(--slate); }
        .asb-right strong { color: var(--black); }

        .admin-content {
            flex: 1;
            padding: 32px;
            max-width: 1400px;
            width: 100%;
            margin: 0 auto;
        }

        <?php else: /* FACULTY / STUDENT: SIDEBAR */ ?>

        /* ================================================================
           FACULTY / STUDENT: SIDEBAR SHELL
           ================================================================ */
        .shell { display: flex; min-height: 100vh; }

        .sidebar {
            width: 240px;
            flex-shrink: 0;
            background: var(--black);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            border-right: 1px solid rgba(245,197,24,0.1);
        }

        .sb-brand {
            padding: 28px 24px 22px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sb-emblem {
            width: 40px; height: 40px;
            background: var(--yellow);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 14px;
            box-shadow: 0 4px 14px rgba(245,197,24,0.3);
        }

        .sb-emblem svg { width: 20px; height: 20px; fill: none; stroke: var(--black); stroke-width: 2; stroke-linecap: round; }

        .sb-abbr {
            font-family: 'Playfair Display', serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--yellow);
            letter-spacing: 3px;
            display: block;
        }

        .sb-uni {
            font-size: 0.6rem;
            color: rgba(255,255,255,0.22);
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .sb-user {
            padding: 16px 24px;
            border-bottom: 1px solid rgba(255,255,255,0.06);
        }

        .sb-username {
            font-size: 0.88rem;
            font-weight: 700;
            color: var(--white);
            margin-bottom: 5px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .sb-role-pill {
            display: inline-block;
            padding: 2px 10px;
            background: <?= $role === 'faculty' ? 'rgba(52,104,192,0.2)' : 'rgba(34,197,94,0.15)' ?>;
            border: 1px solid <?= $role === 'faculty' ? 'rgba(52,104,192,0.3)' : 'rgba(34,197,94,0.25)' ?>;
            border-radius: 5px;
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: <?= $role === 'faculty' ? '#93c5fd' : '#86efac' ?>;
        }

        .sb-nav { padding: 16px 14px; flex: 1; }

        .sb-nav-label {
            font-size: 0.6rem;
            font-weight: 700;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.2);
            padding: 0 10px;
            margin-bottom: 8px;
        }

        .sb-nav a {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 9px;
            font-size: 0.84rem;
            font-weight: 500;
            color: rgba(255,255,255,0.45);
            text-decoration: none;
            transition: all 0.18s;
            margin-bottom: 2px;
        }

        .sb-nav a svg { width: 15px; height: 15px; flex-shrink: 0; opacity: 0.6; }
        .sb-nav a:hover { color: var(--white); background: rgba(255,255,255,0.06); }
        .sb-nav a.active { color: var(--yellow); background: rgba(245,197,24,0.1); border: 1px solid rgba(245,197,24,0.12); font-weight: 600; }
        .sb-nav a.active svg { opacity: 1; stroke: var(--yellow) !important; }

        .sb-footer {
            padding: 16px 14px;
            border-top: 1px solid rgba(255,255,255,0.06);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            width: 100%;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 9px;
            font-family: 'Inter', sans-serif;
            font-size: 0.82rem;
            font-weight: 600;
            color: rgba(255,255,255,0.4);
            cursor: pointer;
            transition: all 0.18s;
        }

        .logout-btn svg { width: 13px; height: 13px; fill: none; stroke: currentColor; stroke-width: 2; stroke-linecap: round; }
        .logout-btn:hover { background: rgba(197,48,48,0.15); border-color: rgba(197,48,48,0.3); color: #fca5a5; }

        /* Main area */
        .main { flex: 1; display: flex; flex-direction: column; min-width: 0; }

        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .tb-left { display: flex; align-items: center; gap: 14px; }

        .tb-rule {
            width: 3px; height: 22px;
            border-radius: 2px;
            background: var(--yellow);
        }

        .tb-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--black);
        }

        .tb-right { display: flex; align-items: center; gap: 14px; }

        .tb-date { font-size: 0.76rem; color: var(--slate); }

        .tb-role-chip {
            padding: 4px 12px;
            background: var(--blue-pale);
            color: var(--blue);
            border: 1px solid rgba(26,58,107,0.15);
            border-radius: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
        }

        .tb-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: var(--blue);
            color: var(--white);
            font-size: 0.72rem;
            font-weight: 700;
            display: flex; align-items: center; justify-content: center;
        }

        .content { flex: 1; padding: 32px; }

        <?php endif; ?>

        /* ================================================================
           SHARED: ALERTS
           ================================================================ */
        .alert {
            padding: 14px 18px;
            border-radius: 10px;
            margin-bottom: 22px;
            font-size: 0.84rem;
            border-left: 3px solid;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: alertSlide 0.3s ease;
        }

        @keyframes alertSlide {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .alert-success { background: var(--green-pale, #F0FFF4); color: #276749; border-color: var(--green, #38A169); }
        .alert-error   { background: var(--red-pale); color: var(--red); border-color: var(--red); }
        .alert-warning { background: var(--yellow-pale); color: var(--yellow-dark); border-color: var(--yellow); }
    </style>
</head>
<body>

<?php if ($role === 'admin'): ?>
<!-- ===== ADMIN: TOP-NAV SHELL ===== -->
<div class="admin-shell">
    <nav class="admin-topnav">
        <div class="atn-brand">
            <div class="atn-emblem">
                <svg viewBox="0 0 16 16"><polygon points="8,2 14,5.5 14,11 8,14.5 2,11 2,5.5"/><path d="M5.5 8l2 2 3-3.5"/></svg>
            </div>
            <div class="atn-wordmark">AGU <span>Portal</span></div>
        </div>

        <div class="atn-nav">
            <?php foreach ($navItems as $key => $item): ?>
            <a href="dashboard.php?page=<?= $key ?>" class="<?= $page === $key ? 'active' : '' ?>">
                <?= navIcon($item['icon']) ?>
                <?= htmlspecialchars($item['label']) ?>
            </a>
            <?php endforeach; ?>
        </div>

        <div class="atn-right">
            <span class="atn-date"><?= date('M j, Y') ?></span>
            <span class="atn-role-tag">Admin</span>
            <div class="atn-avatar" title="<?= htmlspecialchars($user) ?>"><?= strtoupper(substr($user,0,2)) ?></div>
            <form method="POST" action="logout.php" style="margin:0;">
                <button type="submit" class="atn-logout">
                    <svg viewBox="0 0 13 13"><path d="M9 3H11a1 1 0 011 1v5a1 1 0 01-1 1H9"/><path d="M6 9.5L9 7 6 4.5"/><line x1="1" y1="7" x2="9" y2="7"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </nav>

    <div class="admin-subbar">
        <div class="asb-breadcrumb">
            <span>AGU Portal</span>
            <span class="sep">›</span>
            <span class="current"><?= htmlspecialchars($titles[$page] ?? 'Dashboard') ?></span>
        </div>
        <span class="asb-right">Signed in as <strong><?= htmlspecialchars($user) ?></strong></span>
    </div>

    <div class="admin-content">

<?php else: ?>
<!-- ===== FACULTY / STUDENT: SIDEBAR SHELL ===== -->
<div class="shell">
    <aside class="sidebar">
        <div class="sb-brand">
            <div class="sb-emblem">
                <svg viewBox="0 0 20 20"><polygon points="10,2 18,6.5 18,13.5 10,18 2,13.5 2,6.5"/><path d="M7 10l2.5 2.5L14 7.5"/></svg>
            </div>
            <span class="sb-abbr">AGU</span>
            <span class="sb-uni">Aguilar University</span>
        </div>

        <div class="sb-user">
            <div class="sb-username"><?= htmlspecialchars($user) ?></div>
            <span class="sb-role-pill"><?= strtoupper($role) ?></span>
        </div>

        <nav class="sb-nav">
            <div class="sb-nav-label">Navigation</div>
            <?php foreach ($navItems as $key => $item): ?>
            <a href="dashboard.php?page=<?= $key ?>" class="<?= $page === $key ? 'active' : '' ?>">
                <?= navIcon($item['icon']) ?>
                <?= htmlspecialchars($item['label']) ?>
            </a>
            <?php endforeach; ?>
        </nav>

        <div class="sb-footer">
            <form method="POST" action="logout.php" style="margin:0;">
                <button type="submit" class="logout-btn">
                    <svg viewBox="0 0 14 14"><path d="M9.5 3H11a1 1 0 011 1v6a1 1 0 01-1 1H9.5"/><path d="M6.5 10L9.5 7 6.5 4"/><line x1="1" y1="7" x2="9.5" y2="7"/></svg>
                    Sign Out
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="tb-left">
                <div class="tb-rule"></div>
                <div class="tb-title"><?= htmlspecialchars($titles[$page] ?? 'Dashboard') ?></div>
            </div>
            <div class="tb-right">
                <span class="tb-date"><?= date('l, F j, Y') ?></span>
                <span class="tb-role-chip"><?= ucfirst($role) ?></span>
                <div class="tb-avatar"><?= strtoupper(substr($user,0,2)) ?></div>
            </div>
        </header>

        <div class="content">
<?php endif; ?>

        <!-- ALERTS -->
        <?php if(isset($_SESSION['msg'])):
            $msgType = $_SESSION['msg_type'] ?? 'success';
        ?>
            <div class="alert alert-<?= htmlspecialchars($msgType) ?>">
                <?= htmlspecialchars($_SESSION['msg']) ?>
            </div>
        <?php unset($_SESSION['msg'], $_SESSION['msg_type']); endif; ?>

        <!-- PAGE CONTENT -->
        <?php
        switch ($page) {
            case 'manage_users':
                if ($role === 'admin') include 'role_Admin_ManageUsers.php';
                else echo '<p>Access denied.</p>'; break;
            case 'register_staff':
                if ($role === 'admin') include 'role_admin_register_staff.php';
                else echo '<p>Access denied.</p>'; break;
            case 'settings':
                if ($role === 'admin') include 'role_admin_systemsettings.php';
                else echo '<p>Access denied.</p>'; break;
            case 'upload':
                if ($role === 'faculty') include 'role_faculty_uploadMaterials.php';
                else echo '<p>Access denied.</p>'; break;
            case 'grades':
                if ($role === 'faculty') include 'role_faculty_ManageGrades.php';
                else echo '<p>Access denied.</p>'; break;
            case 'view':
                if ($role === 'student') include 'role_student_viewMaterials.php';
                else echo '<p>Access denied.</p>'; break;
            case 'submit':
                if ($role === 'student') include 'role_student_SubmitAssignment.php';
                else echo '<p>Access denied.</p>'; break;
            default:
                include 'role_home.php'; break;
        }
        ?>

<?php if ($role === 'admin'): ?>
    </div><!-- /admin-content -->
</div><!-- /admin-shell -->
<?php else: ?>
        </div><!-- /content -->
    </div><!-- /main -->
</div><!-- /shell -->
<?php endif; ?>

<script>
document.querySelectorAll('.alert').forEach(el => {
    setTimeout(() => {
        el.style.transition = 'opacity 0.4s, transform 0.4s';
        el.style.opacity = '0';
        el.style.transform = 'translateY(-5px)';
        setTimeout(() => el.remove(), 400);
    }, 4500);
});
</script>
</body>
</html>