<?php
// role_home.php — included inside dashboard.php
$role = $_SESSION['role'] ?? 'student';
$user = $_SESSION['username'];

$userData   = file_exists('users.json')       ? json_decode(file_get_contents('users.json'), true)       : ['users' => []];
$matData    = file_exists('materials.json')   ? json_decode(file_get_contents('materials.json'), true)   : ['materials' => []];
$gradeData  = file_exists('grades.json')      ? json_decode(file_get_contents('grades.json'), true)      : ['grades' => []];
$assignData = file_exists('assignments.json') ? json_decode(file_get_contents('assignments.json'), true) : ['assignments' => []];

$allUsers    = $userData['users']         ?? [];
$materials   = $matData['materials']      ?? [];
$grades      = $gradeData['grades']       ?? [];
$assignments = $assignData['assignments'] ?? [];
?>

<style>
/* =====================================================
   ADMIN HOME — Clean card/bento with blue-black theme
   ===================================================== */
<?php if ($role === 'admin'):
    $totalStudents    = count(array_filter($allUsers, fn($u) => ($u['role']??'student')==='student'));
    $totalFaculty     = count(array_filter($allUsers, fn($u) => ($u['role']??'student')==='faculty'));
    $totalAdmins      = count(array_filter($allUsers, fn($u) => ($u['role']??'student')==='admin'));
    $pendingStudents  = count(array_filter($allUsers, fn($u) => ($u['role']??'student')==='student' && ($u['status']??'pending')==='pending'));
    $approvedStudents = count(array_filter($allUsers, fn($u) => ($u['role']??'student')==='student' && ($u['status']??'pending')==='approved'));
    $totalMaterials   = count($materials);
    $totalGrades      = count($grades);
    $totalAssigns     = count($assignments);
?>

/* ── Greeting Banner ── */
.adm-banner {
    background: var(--black);
    border-radius: 16px;
    padding: 32px 40px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    border: 1px solid rgba(245,197,24,0.1);
}

.adm-banner::before {
    content: '';
    position: absolute;
    inset: 0;
    background: repeating-linear-gradient(
        -50deg, transparent, transparent 32px,
        rgba(245,197,24,0.015) 32px, rgba(245,197,24,0.015) 33px
    );
}

.adm-banner::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--yellow), rgba(245,197,24,0.3), transparent);
}

.ab-left { position: relative; z-index: 1; }

.ab-eyebrow {
    font-size: 0.65rem;
    font-weight: 600;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(245,197,24,0.7);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    gap: 8px;
}

.ab-eyebrow::before { content: ''; display: block; width: 20px; height: 1px; background: var(--yellow); }

.ab-name {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--white);
    margin-bottom: 4px;
}

.ab-sub { font-size: 0.84rem; color: rgba(255,255,255,0.35); }

.ab-right {
    display: flex;
    gap: 16px;
    position: relative;
    z-index: 1;
}

.ab-stat {
    text-align: center;
    padding: 14px 20px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(245,197,24,0.12);
    border-radius: 12px;
    min-width: 80px;
}

.ab-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--yellow);
    line-height: 1;
}

.ab-stat-lbl {
    font-size: 0.59rem;
    font-weight: 600;
    letter-spacing: 1px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.25);
    margin-top: 3px;
}

/* ── KPI Grid ── */
.adm-kpis {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}

.kpi-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 22px 20px;
    position: relative;
    overflow: hidden;
    transition: all 0.2s;
}

.kpi-card::after {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    border-radius: 14px 14px 0 0;
}

.kpi-card.kpi-a::after { background: linear-gradient(90deg, var(--blue), var(--blue-light)); }
.kpi-card.kpi-b::after { background: linear-gradient(90deg, var(--yellow-dark), var(--yellow)); }
.kpi-card.kpi-c::after { background: linear-gradient(90deg, #22c55e, #4ade80); }
.kpi-card.kpi-d::after { background: linear-gradient(90deg, #dc2626, #f87171); }

.kpi-card:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(26,58,107,0.1); }

.kpi-icon {
    width: 38px; height: 38px;
    border-radius: 9px;
    display: flex; align-items: center; justify-content: center;
    margin-bottom: 16px;
}

.kpi-icon svg { width: 18px; height: 18px; fill: none; stroke-width: 1.8; stroke-linecap: round; }

.kpi-card.kpi-a .kpi-icon { background: var(--blue-pale); }
.kpi-card.kpi-a .kpi-icon svg { stroke: var(--blue); }
.kpi-card.kpi-b .kpi-icon { background: var(--yellow-pale); }
.kpi-card.kpi-b .kpi-icon svg { stroke: var(--yellow-dark); }
.kpi-card.kpi-c .kpi-icon { background: rgba(34,197,94,0.1); }
.kpi-card.kpi-c .kpi-icon svg { stroke: #16a34a; }
.kpi-card.kpi-d .kpi-icon { background: var(--red-pale); }
.kpi-card.kpi-d .kpi-icon svg { stroke: var(--red); }

.kpi-val {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--black);
    line-height: 1;
    margin-bottom: 4px;
}

.kpi-val.warn { color: var(--red); }

.kpi-lbl {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate);
}

/* ── Bottom row ── */
.adm-bottom {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 20px;
}

/* Pending table */
.adm-pending-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
}

.apc-head {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--off-white, #F8FAFD);
}

.apc-head h4 {
    font-family: 'Playfair Display', serif;
    font-size: 1rem;
    color: var(--black);
    display: flex;
    align-items: center;
    gap: 8px;
}

.pending-dot {
    width: 8px; height: 8px;
    background: var(--yellow);
    border-radius: 50%;
    animation: blink 2s ease infinite;
}

@keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

.apc-link { font-size: 0.78rem; color: var(--blue-mid); text-decoration: none; font-weight: 600; }
.apc-link:hover { text-decoration: underline; }

.pending-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
.pending-table th { padding: 10px 20px; text-align: left; font-size: 0.63rem; text-transform: uppercase; letter-spacing: 1px; color: var(--slate); border-bottom: 1px solid var(--border); }
.pending-table td { padding: 12px 20px; border-bottom: 1px solid rgba(208,216,232,0.5); color: var(--charcoal); }
.pending-table tr:last-child td { border-bottom: none; }
.pending-table tr:hover td { background: var(--blue-mist); }

.empty-tbl { padding: 36px 22px; text-align: center; color: var(--slate); font-size: 0.84rem; }

/* Stats sidebar */
.adm-stats-col { display: flex; flex-direction: column; gap: 14px; }

.stats-card {
    background: var(--black);
    border-radius: 14px;
    overflow: hidden;
    border: 1px solid rgba(245,197,24,0.08);
}

.sc-head {
    padding: 14px 18px;
    display: flex;
    align-items: center;
    gap: 8px;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}

.sc-dot { width: 7px; height: 7px; background: var(--yellow); border-radius: 50%; animation: blink 2s ease infinite; }

.sc-head h4 {
    font-family: 'Playfair Display', serif;
    font-size: 0.9rem;
    color: var(--white);
}

.sc-grid { display: grid; grid-template-columns: 1fr 1fr; }

.sc-item {
    padding: 16px 18px;
    border-right: 1px solid rgba(255,255,255,0.05);
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.sc-item:nth-child(even)     { border-right: none; }
.sc-item:nth-last-child(-n+2) { border-bottom: none; }

.sc-num {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    color: var(--yellow);
    line-height: 1;
}

.sc-lbl {
    font-size: 0.62rem;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: rgba(255,255,255,0.28);
    margin-top: 2px;
    font-weight: 700;
}

/* Quick actions */
.qa-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
}

.qa-head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--border);
    background: var(--off-white);
}

.qa-head h4 { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--black); }

.qa-body { padding: 12px; }

.qa-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 11px 14px;
    border-radius: 9px;
    text-decoration: none;
    font-size: 0.83rem;
    font-weight: 600;
    color: var(--black);
    transition: all 0.18s;
    gap: 10px;
    margin-bottom: 6px;
}

.qa-btn:last-child { margin-bottom: 0; }
.qa-btn-icon { width: 30px; height: 30px; border-radius: 7px; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.qa-btn-icon svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }
.qa-btn span { flex: 1; }
.qa-btn-arr { font-size: 0.9rem; color: var(--slate); transition: transform 0.18s; }
.qa-btn:hover .qa-btn-arr { transform: translateX(3px); }

.qa-btn.qa-blue  { background: var(--blue-pale); } .qa-btn.qa-blue .qa-btn-icon { background: var(--blue); color: white; }
.qa-btn.qa-blue:hover { background: var(--blue-mist); }
.qa-btn.qa-yel   { background: var(--yellow-pale); } .qa-btn.qa-yel .qa-btn-icon { background: var(--yellow); color: var(--black); }
.qa-btn.qa-yel:hover { background: #FFF3C4; }
.qa-btn.qa-dark  { background: var(--off-white); } .qa-btn.qa-dark .qa-btn-icon { background: var(--charcoal); color: white; }
.qa-btn.qa-dark:hover { background: var(--mist); }


/* ===================================================
   FACULTY HOME — horizontal stat strips + panels
   =================================================== */
<?php elseif ($role === 'faculty'):
    $myMaterials = array_filter($materials, fn($m) => $m['uploaded_by'] === $user);
    $myGrades    = array_filter($grades,    fn($g) => $g['faculty']     === $user);
    $myStudents  = array_unique(array_column(array_values($myGrades), 'student'));
    $subjects    = array_unique(array_column(array_values($myMaterials), 'subject'));
?>

.fac-top {
    background: var(--blue);
    border-radius: 16px;
    padding: 30px 36px;
    margin-bottom: 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
}

.fac-top::before {
    content: '';
    position: absolute;
    top: -80px; right: -80px;
    width: 300px; height: 300px;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 50%;
}

.fac-top::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 4px;
    background: var(--yellow);
}

.ft-label {
    font-size: 0.62rem;
    font-weight: 700;
    letter-spacing: 3px;
    text-transform: uppercase;
    color: rgba(255,255,255,0.5);
    margin-bottom: 6px;
    position: relative;
    z-index: 1;
}

.ft-name {
    font-family: 'Playfair Display', serif;
    font-size: 1.9rem;
    font-weight: 700;
    color: var(--white);
    position: relative;
    z-index: 1;
    margin-bottom: 4px;
}

.ft-sub {
    font-size: 0.82rem;
    color: rgba(255,255,255,0.4);
    position: relative;
    z-index: 1;
}

.ft-badge {
    background: rgba(255,255,255,0.08);
    border: 1px solid rgba(255,255,255,0.12);
    border-radius: 10px;
    padding: 12px 18px;
    text-align: center;
    position: relative;
    z-index: 1;
}

.ft-badge-role { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--yellow); }
.ft-badge-lbl  { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.3); margin-top: 2px; }

.fac-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
    margin-bottom: 24px;
}

.fac-stat {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 20px 22px;
    display: flex;
    align-items: center;
    gap: 16px;
    transition: all 0.2s;
}

.fac-stat:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(26,58,107,0.09); }

.fac-stat-icon {
    width: 44px; height: 44px;
    border-radius: 10px;
    background: var(--blue-pale);
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}

.fac-stat-icon svg { width: 20px; height: 20px; fill: none; stroke: var(--blue); stroke-width: 1.8; stroke-linecap: round; }

.fac-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2rem;
    font-weight: 700;
    color: var(--black);
    line-height: 1;
}

.fac-stat-lbl { font-size: 0.72rem; color: var(--slate); font-weight: 500; margin-top: 2px; }

.fac-lower {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.panel-card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    overflow: hidden;
}

.pc-head {
    padding: 16px 22px;
    border-bottom: 1px solid var(--border);
    background: var(--off-white);
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.pc-head h3 { font-family: 'Playfair Display', serif; font-size: 0.95rem; color: var(--black); }

.pc-body { padding: 14px; }

.action-btn {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px;
    border-radius: 9px;
    background: var(--off-white);
    border: 1px solid var(--border);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 600;
    color: var(--black);
    margin-bottom: 8px;
    transition: all 0.18s;
    gap: 10px;
}

.action-btn:last-child { margin-bottom: 0; }
.action-btn-icon { width: 32px; height: 32px; border-radius: 8px; background: var(--blue); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
.action-btn-icon svg { width: 14px; height: 14px; stroke-width: 1.8; stroke-linecap: round; }
.action-btn-arrow { color: var(--slate); transition: transform 0.18s; }
.action-btn:hover { background: var(--blue-pale); border-color: rgba(26,58,107,0.2); }
.action-btn:hover .action-btn-arrow { transform: translateX(3px); }

.summary-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 10px 14px;
    border-radius: 8px;
    margin-bottom: 4px;
}

.summary-row:hover { background: var(--off-white); }
.sr-label { font-size: 0.83rem; color: var(--slate); }
.sr-val { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--black); }

/* ===================================================
   STUDENT HOME — card-based with grade view
   =================================================== */
<?php elseif ($role === 'student'):
    $myGrades      = array_filter($grades,      fn($g) => $g['student'] === $user);
    $myAssignments = array_filter($assignments, fn($a) => $a['student'] === $user);
    $totalMats     = count($materials);
?>

.stu-wrap { display: flex; flex-direction: column; gap: 24px; }

.stu-top {
    background: var(--black);
    border-radius: 16px;
    padding: 28px 36px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
    border-left: 4px solid var(--yellow);
}

.stu-top::before {
    content: '';
    position: absolute;
    inset: 0;
    background: repeating-linear-gradient(-50deg, transparent, transparent 28px, rgba(245,197,24,0.015) 28px, rgba(245,197,24,0.015) 29px);
}

.st-left { position: relative; z-index: 1; }
.st-eyebrow { font-size: 0.62rem; font-weight: 700; letter-spacing: 3px; text-transform: uppercase; color: rgba(245,197,24,0.6); margin-bottom: 6px; }
.st-name { font-family: 'Playfair Display', serif; font-size: 1.9rem; font-weight: 700; color: var(--white); margin-bottom: 4px; }
.st-sub { font-size: 0.82rem; color: rgba(255,255,255,0.32); }

.st-right { position: relative; z-index: 1; }

.st-badge {
    background: rgba(245,197,24,0.1);
    border: 1px solid rgba(245,197,24,0.2);
    border-radius: 10px;
    padding: 12px 18px;
    text-align: center;
}

.st-badge-role { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--yellow); }
.st-badge-lbl  { font-size: 0.6rem; text-transform: uppercase; letter-spacing: 1px; color: rgba(255,255,255,0.25); margin-top: 2px; }

.stu-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 14px;
}

.stu-stat {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 14px;
    padding: 24px 22px;
    text-align: center;
    position: relative;
    overflow: hidden;
    transition: all 0.2s;
}

.stu-stat::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
}

.stu-stat:nth-child(1)::before { background: var(--blue); }
.stu-stat:nth-child(2)::before { background: var(--yellow); }
.stu-stat:nth-child(3)::before { background: #22c55e; }

.stu-stat:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(26,58,107,0.09); }

.stu-stat-num {
    font-family: 'Playfair Display', serif;
    font-size: 2.8rem;
    font-weight: 700;
    color: var(--black);
    line-height: 1;
    margin-bottom: 5px;
}

.stu-stat-lbl {
    font-size: 0.7rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    color: var(--slate);
}

.stu-lower {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.grade-table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
.grade-table th { padding: 10px 18px; text-align: left; font-size: 0.63rem; text-transform: uppercase; letter-spacing: 1px; color: var(--slate); border-bottom: 1px solid var(--border); }
.grade-table td { padding: 11px 18px; border-bottom: 1px solid rgba(208,216,232,0.5); color: var(--charcoal); }
.grade-table tr:last-child td { border-bottom: none; }
.grade-table tr:hover td { background: var(--blue-mist); }

.grade-badge {
    display: inline-block;
    padding: 2px 10px;
    background: var(--blue-pale);
    color: var(--blue);
    border: 1px solid rgba(26,58,107,0.15);
    border-radius: 5px;
    font-size: 0.8rem;
    font-weight: 700;
}

.page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 20px; }

<?php endif; ?>
</style>

<?php /* ===================== ADMIN ===================== */ if ($role === 'admin'): ?>

<!-- Greeting Banner -->
<div class="adm-banner">
    <div class="ab-left">
        <div class="ab-eyebrow">Administration Dashboard</div>
        <div class="ab-name">Welcome, <?= htmlspecialchars($user) ?></div>
        <div class="ab-sub">Aguilar University Portal — <?= date('l, F j, Y') ?></div>
    </div>
    <div class="ab-right">
        <div class="ab-stat">
            <div class="ab-stat-num" id="kpi-total"><?= count($allUsers) ?></div>
            <div class="ab-stat-lbl">Total Users</div>
        </div>
        <div class="ab-stat">
            <div class="ab-stat-num" id="kpi-pend"><?= $pendingStudents ?></div>
            <div class="ab-stat-lbl">Pending</div>
        </div>
    </div>
</div>

<!-- KPI Cards -->
<div class="adm-kpis">
    <div class="kpi-card kpi-a">
        <div class="kpi-icon"><svg viewBox="0 0 16 16"><circle cx="6" cy="5" r="2.5"/><path d="M1 14c0-2.8 2-5 5-5s5 2.2 5 5"/><circle cx="12.5" cy="5.5" r="2"/><path d="M15 12.5c0-1.8-1-3.2-2.5-3.5"/></svg></div>
        <div class="kpi-val" id="kpi-stu"><?= $totalStudents ?></div>
        <div class="kpi-lbl">Students</div>
    </div>
    <div class="kpi-card kpi-b">
        <div class="kpi-icon"><svg viewBox="0 0 16 16"><rect x="2" y="3" width="12" height="10" rx="1"/><path d="M5 7h6M5 10h4"/></svg></div>
        <div class="kpi-val" id="kpi-fac"><?= $totalFaculty ?></div>
        <div class="kpi-lbl">Faculty</div>
    </div>
    <div class="kpi-card kpi-c">
        <div class="kpi-icon"><svg viewBox="0 0 16 16"><rect x="1.5" y="8.5" width="3" height="5" rx=".4"/><rect x="6.5" y="5.5" width="3" height="8" rx=".4"/><rect x="11.5" y="2.5" width="3" height="11" rx=".4"/></svg></div>
        <div class="kpi-val"><?= $totalMaterials ?></div>
        <div class="kpi-lbl">Materials</div>
    </div>
    <div class="kpi-card kpi-d">
        <div class="kpi-icon"><svg viewBox="0 0 16 16"><circle cx="8" cy="6" r="2.5"/><path d="M3 14a5 5 0 0110 0"/></svg></div>
        <div class="kpi-val warn"><?= $pendingStudents ?></div>
        <div class="kpi-lbl">Pending Approval</div>
    </div>
</div>

<!-- Bottom row -->
<div class="adm-bottom">
    <!-- Pending students table -->
    <div class="adm-pending-card">
        <div class="apc-head">
            <h4>
                <div class="pending-dot"></div>
                Students Awaiting Approval
            </h4>
            <a href="dashboard.php?page=manage_users&filter_status=pending" class="apc-link">View All →</a>
        </div>
        <?php
        $pendingList = array_filter($allUsers, fn($u) => ($u['role']??'student')==='student' && ($u['status']??'pending')==='pending');
        $pendingList = array_slice(array_values($pendingList), 0, 6);
        if (empty($pendingList)): ?>
        <div class="empty-tbl">✓ No students awaiting approval.</div>
        <?php else: ?>
        <table class="pending-table">
            <thead><tr><th>Username</th><th>Registered</th><th>Action</th></tr></thead>
            <tbody>
            <?php foreach ($pendingList as $p): ?>
            <tr>
                <td><strong><?= htmlspecialchars($p['username']) ?></strong></td>
                <td style="font-size:0.78rem;color:var(--slate);"><?= htmlspecialchars(substr($p['registered']??'',0,10)) ?></td>
                <td>
                    <form method="POST" action="process_approve_student.php" style="display:inline;">
                        <input type="hidden" name="username" value="<?= htmlspecialchars($p['username']) ?>">
                        <input type="hidden" name="action" value="approved">
                        <button type="submit" style="padding:4px 12px;background:var(--blue);color:white;border:none;border-radius:6px;font-size:0.72rem;font-weight:700;cursor:pointer;font-family:'Inter',sans-serif;">Approve</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>

    <!-- Right col: stats + quick actions -->
    <div class="adm-stats-col">
        <div class="stats-card">
            <div class="sc-head">
                <div class="sc-dot"></div>
                <h4>Portal Statistics</h4>
            </div>
            <div class="sc-grid">
                <div class="sc-item"><div class="sc-num"><?= $totalGrades ?></div><div class="sc-lbl">Grades</div></div>
                <div class="sc-item"><div class="sc-num"><?= $totalAssigns ?></div><div class="sc-lbl">Submissions</div></div>
                <div class="sc-item"><div class="sc-num"><?= $approvedStudents ?></div><div class="sc-lbl">Approved</div></div>
                <div class="sc-item"><div class="sc-num"><?= $totalAdmins ?></div><div class="sc-lbl">Admins</div></div>
            </div>
        </div>

        <div class="qa-card">
            <div class="qa-head"><h4>Quick Actions</h4></div>
            <div class="qa-body">
                <a href="dashboard.php?page=manage_users" class="qa-btn qa-blue">
                    <div class="qa-btn-icon"><svg viewBox="0 0 14 14" stroke="white"><circle cx="5.5" cy="4.5" r="2.2"/><path d="M1 13c0-2.5 2-4.5 4.5-4.5s4.5 2 4.5 4.5"/></svg></div>
                    <span>Manage Users</span>
                    <span class="qa-btn-arr">→</span>
                </a>
                <a href="dashboard.php?page=register_staff" class="qa-btn qa-yel">
                    <div class="qa-btn-icon"><svg viewBox="0 0 14 14" stroke="var(--black)"><circle cx="5.5" cy="4.5" r="2.2"/><path d="M1 13c0-2.5 1.8-4.5 4.5-4.5"/><path d="M10 7.5v4M8 9.5h4"/></svg></div>
                    <span>Register Staff</span>
                    <span class="qa-btn-arr">→</span>
                </a>
                <a href="dashboard.php?page=settings" class="qa-btn qa-dark">
                    <div class="qa-btn-icon"><svg viewBox="0 0 14 14" stroke="white"><circle cx="7" cy="7" r="2"/><path d="M7 1.5v1.2M7 11.3v1.2M1.5 7h1.2M11.3 7h1.2"/></svg></div>
                    <span>System Settings</span>
                    <span class="qa-btn-arr">→</span>
                </a>
            </div>
        </div>
    </div>
</div>

<?php /* ===================== FACULTY ===================== */ elseif ($role === 'faculty'): ?>

<div class="fac-top">
    <div>
        <div class="ft-label">Faculty Portal</div>
        <div class="ft-name"><?= htmlspecialchars($user) ?></div>
        <div class="ft-sub">Upload course materials and manage your students' academic records.</div>
    </div>
    <div class="ft-badge">
        <div class="ft-badge-role">Faculty</div>
        <div class="ft-badge-lbl">Role</div>
    </div>
</div>

<div class="fac-stats">
    <div class="fac-stat">
        <div class="fac-stat-icon"><svg viewBox="0 0 20 20"><rect x="3" y="3" width="14" height="14" rx="1.5"/><path d="M7 8h6M7 12h4"/></svg></div>
        <div>
            <div class="fac-stat-num"><?= count($myMaterials) ?></div>
            <div class="fac-stat-lbl">Materials Uploaded</div>
        </div>
    </div>
    <div class="fac-stat">
        <div class="fac-stat-icon"><svg viewBox="0 0 20 20"><rect x="3" y="10" width="4" height="7"/><rect x="8" y="7" width="4" height="10"/><rect x="13" y="4" width="4" height="13"/></svg></div>
        <div>
            <div class="fac-stat-num"><?= count($myGrades) ?></div>
            <div class="fac-stat-lbl">Grades Recorded</div>
        </div>
    </div>
    <div class="fac-stat">
        <div class="fac-stat-icon"><svg viewBox="0 0 20 20"><circle cx="7" cy="7" r="3"/><path d="M3 17c0-2.8 1.8-5 4-5"/><circle cx="14" cy="8.5" r="2.5"/><path d="M11 17c0-2.5 1.5-4 3-4s3 1.5 3 4"/></svg></div>
        <div>
            <div class="fac-stat-num"><?= count($myStudents) ?></div>
            <div class="fac-stat-lbl">Students Graded</div>
        </div>
    </div>
</div>

<div class="fac-lower">
    <div class="panel-card">
        <div class="pc-head"><h3>Quick Actions</h3></div>
        <div class="pc-body">
            <a href="dashboard.php?page=upload" class="action-btn">
                <div class="action-btn-icon"><svg viewBox="0 0 14 14" stroke="white" fill="none" stroke-width="1.8" stroke-linecap="round"><path d="M2 10v2a1 1 0 001 1h8a1 1 0 001-1v-2"/><path d="M7 1v7M5 3l2-2 2 2"/></svg></div>
                Upload New Material
                <span class="action-btn-arrow">→</span>
            </a>
            <a href="dashboard.php?page=grades" class="action-btn">
                <div class="action-btn-icon"><svg viewBox="0 0 14 14" stroke="white" fill="none" stroke-width="1.8" stroke-linecap="round"><rect x="1.5" y="7" width="2.5" height="5"/><rect x="5.5" y="4.5" width="2.5" height="7.5"/><rect x="9.5" y="2" width="2.5" height="10"/></svg></div>
                Record a Grade
                <span class="action-btn-arrow">→</span>
            </a>
        </div>
    </div>
    <div class="panel-card">
        <div class="pc-head"><h3>Activity Summary</h3></div>
        <div class="pc-body">
            <div class="summary-row"><span class="sr-label">Subjects Covered</span><strong class="sr-val"><?= count($subjects) ?></strong></div>
            <div class="summary-row"><span class="sr-label">Total Materials</span><strong class="sr-val"><?= count($myMaterials) ?></strong></div>
            <div class="summary-row"><span class="sr-label">Grade Records</span><strong class="sr-val"><?= count($myGrades) ?></strong></div>
        </div>
    </div>
</div>

<?php /* ===================== STUDENT ===================== */ elseif ($role === 'student'): ?>

<div class="stu-wrap">
    <div class="stu-top">
        <div class="st-left">
            <div class="st-eyebrow">Student Portal</div>
            <div class="st-name"><?= htmlspecialchars($user) ?></div>
            <div class="st-sub">Access your materials, submit assignments, and view your grades.</div>
        </div>
        <div class="st-right">
            <div class="st-badge">
                <div class="st-badge-role">Student</div>
                <div class="st-badge-lbl">Enrolled</div>
            </div>
        </div>
    </div>

    <div class="stu-stats">
        <div class="stu-stat">
            <div class="stu-stat-num" id="sn1"><?= $totalMats ?></div>
            <div class="stu-stat-lbl">Materials Available</div>
        </div>
        <div class="stu-stat">
            <div class="stu-stat-num" id="sn2"><?= count($myGrades) ?></div>
            <div class="stu-stat-lbl">Grades on Record</div>
        </div>
        <div class="stu-stat">
            <div class="stu-stat-num" id="sn3"><?= count($myAssignments) ?></div>
            <div class="stu-stat-lbl">Assignments Submitted</div>
        </div>
    </div>

    <div class="stu-lower">
        <div class="panel-card">
            <div class="pc-head"><h3>Quick Actions</h3></div>
            <div class="pc-body">
                <a href="dashboard.php?page=view" class="action-btn" style="background:var(--blue-pale);">
                    <div class="action-btn-icon"><svg viewBox="0 0 14 14" stroke="white" fill="none" stroke-width="1.8" stroke-linecap="round"><path d="M2 2.5h4.5c1 0 1.8.8 1.8 1.8V12c0-1-.8-1.8-1.8-1.8H2V2.5z"/><path d="M12 2.5H7.5c-1 0-1.8.8-1.8 1.8V12c0-1 .8-1.8 1.8-1.8H12V2.5z"/></svg></div>
                    Browse Course Materials
                    <span class="action-btn-arrow">→</span>
                </a>
                <a href="dashboard.php?page=submit" class="action-btn">
                    <div class="action-btn-icon"><svg viewBox="0 0 14 14" stroke="white" fill="none" stroke-width="1.8" stroke-linecap="round"><path d="M13 1L6.5 7.5"/><path d="M13 1L8.5 13l-2-5.5-5.5-2L13 1z"/></svg></div>
                    Submit an Assignment
                    <span class="action-btn-arrow">→</span>
                </a>
            </div>
        </div>

        <div class="panel-card">
            <div class="pc-head">
                <h3>My Recent Grades</h3>
                <?php if (!empty($myGrades)): ?><span style="font-size:0.74rem;color:var(--slate);">Latest <?= min(5, count($myGrades)) ?></span><?php endif; ?>
            </div>
            <?php if (!empty($myGrades)): ?>
            <table class="grade-table">
                <thead><tr><th>Subject</th><th>Grade</th><th>Faculty</th></tr></thead>
                <tbody>
                    <?php foreach (array_slice(array_reverse(array_values($myGrades)), 0, 5) as $g): ?>
                    <tr>
                        <td><?= htmlspecialchars($g['subject']) ?></td>
                        <td><span class="grade-badge"><?= htmlspecialchars($g['grade']) ?></span></td>
                        <td style="color:var(--slate);font-size:0.8rem;"><?= htmlspecialchars($g['faculty']) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div style="padding:28px;text-align:center;color:var(--slate);font-size:0.86rem;">No grades recorded yet.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php endif; ?>

<script>
function countUp(el, target) {
    if (!el || isNaN(target) || target === 0) return;
    let current = 0;
    const step = Math.max(1, Math.ceil(target / 35));
    const timer = setInterval(() => {
        current = Math.min(current + step, target);
        el.textContent = current;
        if (current >= target) clearInterval(timer);
    }, 28);
}

['kpi-total','kpi-pend','kpi-stu','kpi-fac'].forEach(id => {
    const el = document.getElementById(id);
    if (el) countUp(el, parseInt(el.textContent));
});

['sn1','sn2','sn3'].forEach(id => {
    const el = document.getElementById(id);
    if (el) countUp(el, parseInt(el.textContent));
});
</script>