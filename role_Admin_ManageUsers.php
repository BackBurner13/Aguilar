<?php
// Included inside dashboard.php
$jsonFile = "users.json";
$data  = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['users' => []];
$users = $data['users'] ?? [];

$filterRole   = $_GET['filter_role']   ?? 'all';
$filterStatus = $_GET['filter_status'] ?? 'all';
$search       = strtolower(trim($_GET['search'] ?? ''));

$filtered = array_filter($users, function($u) use ($filterRole, $filterStatus, $search) {
    $role   = $u['role']   ?? 'student';
    $status = $u['status'] ?? ($role === 'student' ? 'pending' : 'approved');
    if ($filterRole !== 'all' && $role !== $filterRole) return false;
    if ($filterStatus !== 'all' && $status !== $filterStatus) return false;
    if ($search && strpos(strtolower($u['username']), $search) === false && strpos(strtolower($u['fullname']), $search) === false) return false;
    return true;
});

$counts = ['all' => count($users), 'admin' => 0, 'faculty' => 0, 'student' => 0, 'pending' => 0, 'approved' => 0, 'declined' => 0];
foreach ($users as $u) {
    $r = $u['role'] ?? 'student';
    $s = $u['status'] ?? ($r === 'student' ? 'pending' : 'approved');
    if (isset($counts[$r])) $counts[$r]++;
    if (isset($counts[$s])) $counts[$s]++;
}
?>

<style>
    .page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 22px; }

    /* ── Summary tiles ── */
    .mu-tiles {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .mu-tile {
        background: var(--white);
        border: 2px solid var(--border);
        border-radius: 14px;
        padding: 18px 16px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s;
    }

    .mu-tile::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        border-radius: 14px 14px 0 0;
        background: var(--border);
        transition: background 0.2s;
    }

    .mu-tile:hover, .mu-tile.active {
        border-color: var(--blue-light);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(26,58,107,0.12);
    }

    .mu-tile:hover::before, .mu-tile.active::before { background: var(--blue); }
    .mu-tile.tile-warn::before { background: var(--yellow-dark); }
    .mu-tile.tile-warn:hover::before, .mu-tile.tile-warn.active::before { background: var(--yellow-dark); }

    .mu-tile-num {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        color: var(--black);
        line-height: 1;
        margin-bottom: 5px;
    }

    .mu-tile-num.warn { color: var(--yellow-dark); }

    .mu-tile-lbl {
        font-size: 0.66rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--slate);
    }

    /* ── Filter bar ── */
    .mu-filter-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .mu-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .mu-search input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        transition: all 0.2s;
    }

    .mu-search input:focus { border-color: var(--blue-light); background: var(--white); box-shadow: 0 0 0 4px rgba(52,104,192,0.1); }

    .mu-search-icon {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        width: 14px; height: 14px;
        stroke: var(--slate);
        fill: none; stroke-width: 1.8; stroke-linecap: round;
        pointer-events: none;
    }

    .mu-select {
        padding: 10px 14px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s;
    }

    .mu-select:focus { border-color: var(--blue-light); }

    .mu-apply {
        padding: 10px 20px;
        background: var(--blue);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .mu-apply:hover { background: var(--blue-light); transform: translateY(-1px); }

    .mu-reset {
        padding: 10px 16px;
        background: var(--off-white);
        color: var(--slate);
        border: 1.5px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .mu-reset:hover { background: var(--mist); color: var(--black); }

    /* ── Table ── */
    .mu-table-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .mu-table-head {
        padding: 14px 22px;
        border-bottom: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--off-white);
    }

    .mu-table-head h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        color: var(--black);
    }

    .mu-count-badge {
        background: var(--blue-pale);
        color: var(--blue);
        border: 1px solid rgba(26,58,107,0.15);
        padding: 3px 12px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    table.mu-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }

    .mu-table th {
        padding: 11px 18px;
        text-align: left;
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--slate);
        background: var(--off-white);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .mu-table td {
        padding: 13px 18px;
        border-bottom: 1px solid rgba(208,216,232,0.5);
        color: var(--charcoal);
        vertical-align: middle;
    }

    .mu-table tbody tr:last-child td { border-bottom: none; }
    .mu-table tbody tr:hover td { background: var(--blue-mist); }
    .mu-table tbody tr.row-pending td { background: rgba(245,197,24,0.04); }

    /* Badges */
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-admin   { background: rgba(26,58,107,0.1); color: var(--blue); border: 1px solid rgba(26,58,107,0.18); }
    .badge-faculty { background: rgba(245,197,24,0.12); color: var(--yellow-dark); border: 1px solid rgba(245,197,24,0.3); }
    .badge-student { background: rgba(34,197,94,0.1); color: #15803d; border: 1px solid rgba(34,197,94,0.25); }

    .badge-pending  { background: rgba(245,197,24,0.15); color: var(--yellow-dark); border: 1px solid rgba(245,197,24,0.35); }
    .badge-approved { background: rgba(34,197,94,0.1); color: #15803d; border: 1px solid rgba(34,197,94,0.25); }
    .badge-declined { background: var(--red-pale); color: var(--red); border: 1px solid rgba(197,48,48,0.2); }

    /* Action buttons */
    .act {
        padding: 5px 12px;
        border-radius: 7px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: none;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.18s;
        margin-right: 4px;
    }

    .act-approve { background: var(--blue); color: var(--white); }
    .act-approve:hover { background: var(--blue-light); transform: translateY(-1px); }
    .act-decline { background: var(--red-pale); color: var(--red); border: 1px solid rgba(197,48,48,0.2); }
    .act-decline:hover { background: var(--red); color: var(--white); transform: translateY(-1px); }

    .empty-state { text-align: center; padding: 60px; color: var(--slate); }
</style>

<p class="page-desc">Manage and approve all user accounts registered on the portal.</p>

<!-- Summary Tiles -->
<div class="mu-tiles">
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['all'] ?></div><div class="mu-tile-lbl">Total Users</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['admin'] ?></div><div class="mu-tile-lbl">Admins</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['faculty'] ?></div><div class="mu-tile-lbl">Faculty</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['student'] ?></div><div class="mu-tile-lbl">Students</div></div>
    <div class="mu-tile tile-warn"><div class="mu-tile-num warn"><?= $counts['pending'] ?></div><div class="mu-tile-lbl">Pending</div></div>
</div>

<!-- Filter -->
<div class="mu-filter-card">
    <form method="GET" action="dashboard.php" style="display:contents;">
        <input type="hidden" name="page" value="manage_users">
        <div class="mu-search">
            <svg class="mu-search-icon" viewBox="0 0 14 14"><circle cx="6" cy="6" r="4"/><path d="M10 10l2.5 2.5"/></svg>
            <input type="text" name="search" placeholder="Search by username or name…" value="<?= htmlspecialchars($search) ?>">
        </div>
        <select class="mu-select" name="filter_role">
            <option value="all" <?= $filterRole==='all'?'selected':'' ?>>All Roles</option>
            <option value="admin"   <?= $filterRole==='admin'?'selected':'' ?>>Admin</option>
            <option value="faculty" <?= $filterRole==='faculty'?'selected':'' ?>>Faculty</option>
            <option value="student" <?= $filterRole==='student'?'selected':'' ?>>Student</option>
        </select>
        <select class="mu-select" name="filter_status">
            <option value="all"      <?= $filterStatus==='all'?'selected':'' ?>>All Status</option>
            <option value="pending"  <?= $filterStatus==='pending'?'selected':'' ?>>Pending</option>
            <option value="approved" <?= $filterStatus==='approved'?'selected':'' ?>>Approved</option>
            <option value="declined" <?= $filterStatus==='declined'?'selected':'' ?>>Declined</option>
        </select>
        <button type="submit" class="mu-apply">Apply Filter</button>
        <a href="dashboard.php?page=manage_users" class="mu-reset">Reset</a>
    </form>
</div>

<!-- Table -->
<?php if (empty($filtered)): ?>
<div class="mu-table-card">
    <div class="empty-state"><p>No users match the current filters.</p></div>
</div>
<?php else: ?>
<div class="mu-table-card">
    <div class="mu-table-head">
        <h3>User Accounts</h3>
        <span class="mu-count-badge"><?= count($filtered) ?> result<?= count($filtered) !== 1 ? 's' : '' ?></span>
    </div>
    <table class="mu-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($filtered as $u):
                $uRole   = $u['role']   ?? 'student';
                $uStatus = $u['status'] ?? ($uRole === 'student' ? 'pending' : 'approved');
                $isMe    = ($u['username'] === $_SESSION['username']);
            ?>
            <tr class="<?= $uStatus === 'pending' ? 'row-pending' : '' ?>">
                <td style="color:var(--slate);font-size:0.78rem;"><?= $i++ ?></td>
                <td>
                    <strong><?= htmlspecialchars($u['username']) ?></strong>
                    <?php if ($isMe): ?><span style="font-size:0.66rem;color:var(--blue-mid);margin-left:4px;">(you)</span><?php endif; ?>
                </td>
                <td><?= htmlspecialchars($u['fullname']) ?></td>
                <td><span class="badge badge-<?= $uRole ?>"><?= ucfirst($uRole) ?></span></td>
                <td><span class="badge badge-<?= $uStatus ?>"><?= ucfirst($uStatus) ?></span></td>
                <td style="color:var(--slate);font-size:0.79rem;white-space:nowrap;"><?= htmlspecialchars($u['registered'] ?? '—') ?></td>
                <td>
                    <?php if ($uRole === 'student' && !$isMe): ?>
                        <?php if ($uStatus === 'pending' || $uStatus === 'declined'): ?>
                        <form method="POST" action="process_approve_student.php" style="display:inline;">
                            <input type="hidden" name="username" value="<?= htmlspecialchars($u['username']) ?>">
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="act act-approve" onclick="return confirm('Approve <?= htmlspecialchars($u['username']) ?>?')">Approve</button>
                        </form>
                        <?php endif; ?>
                        <?php if ($uStatus === 'pending' || $uStatus === 'approved'): ?>
                        <form method="POST" action="process_approve_student.php" style="display:inline;">
                            <input type="hidden" name="username" value="<?= htmlspecialchars($u['username']) ?>">
                            <input type="hidden" name="action" value="declined">
                            <button type="submit" class="act act-decline" onclick="return confirm('Decline <?= htmlspecialchars($u['username']) ?>?')">Decline</button>
                        </form>
                        <?php endif; ?>
                    <?php elseif ($isMe): ?>
                        <span style="color:var(--slate);font-size:0.74rem;">Current session</span>
                    <?php else: ?>
                        <span style="color:var(--slate);font-size:0.74rem;">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<script>
    document.querySelector('.mu-search input').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.mu-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
</script><?php
// Included inside dashboard.php
$jsonFile = "users.json";
$data  = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['users' => []];
$users = $data['users'] ?? [];

$filterRole   = $_GET['filter_role']   ?? 'all';
$filterStatus = $_GET['filter_status'] ?? 'all';
$search       = strtolower(trim($_GET['search'] ?? ''));

$filtered = array_filter($users, function($u) use ($filterRole, $filterStatus, $search) {
    $role   = $u['role']   ?? 'student';
    $status = $u['status'] ?? ($role === 'student' ? 'pending' : 'approved');
    if ($filterRole !== 'all' && $role !== $filterRole) return false;
    if ($filterStatus !== 'all' && $status !== $filterStatus) return false;
    if ($search && strpos(strtolower($u['username']), $search) === false && strpos(strtolower($u['fullname']), $search) === false) return false;
    return true;
});

$counts = ['all' => count($users), 'admin' => 0, 'faculty' => 0, 'student' => 0, 'pending' => 0, 'approved' => 0, 'declined' => 0];
foreach ($users as $u) {
    $r = $u['role'] ?? 'student';
    $s = $u['status'] ?? ($r === 'student' ? 'pending' : 'approved');
    if (isset($counts[$r])) $counts[$r]++;
    if (isset($counts[$s])) $counts[$s]++;
}
?>

<style>
    .page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 22px; }

    /* ── Summary tiles ── */
    .mu-tiles {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 12px;
        margin-bottom: 24px;
    }

    .mu-tile {
        background: var(--white);
        border: 2px solid var(--border);
        border-radius: 14px;
        padding: 18px 16px;
        position: relative;
        overflow: hidden;
        cursor: pointer;
        transition: all 0.2s;
    }

    .mu-tile::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        border-radius: 14px 14px 0 0;
        background: var(--border);
        transition: background 0.2s;
    }

    .mu-tile:hover, .mu-tile.active {
        border-color: var(--blue-light);
        transform: translateY(-2px);
        box-shadow: 0 6px 18px rgba(26,58,107,0.12);
    }

    .mu-tile:hover::before, .mu-tile.active::before { background: var(--blue); }
    .mu-tile.tile-warn::before { background: var(--yellow-dark); }
    .mu-tile.tile-warn:hover::before, .mu-tile.tile-warn.active::before { background: var(--yellow-dark); }

    .mu-tile-num {
        font-family: 'Playfair Display', serif;
        font-size: 2.2rem;
        color: var(--black);
        line-height: 1;
        margin-bottom: 5px;
    }

    .mu-tile-num.warn { color: var(--yellow-dark); }

    .mu-tile-lbl {
        font-size: 0.66rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--slate);
    }

    /* ── Filter bar ── */
    .mu-filter-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 18px 22px;
        margin-bottom: 20px;
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .mu-search {
        position: relative;
        flex: 1;
        min-width: 200px;
    }

    .mu-search input {
        width: 100%;
        padding: 10px 14px 10px 38px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        transition: all 0.2s;
    }

    .mu-search input:focus { border-color: var(--blue-light); background: var(--white); box-shadow: 0 0 0 4px rgba(52,104,192,0.1); }

    .mu-search-icon {
        position: absolute;
        left: 12px; top: 50%;
        transform: translateY(-50%);
        width: 14px; height: 14px;
        stroke: var(--slate);
        fill: none; stroke-width: 1.8; stroke-linecap: round;
        pointer-events: none;
    }

    .mu-select {
        padding: 10px 14px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.85rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        cursor: pointer;
        transition: border-color 0.2s;
    }

    .mu-select:focus { border-color: var(--blue-light); }

    .mu-apply {
        padding: 10px 20px;
        background: var(--blue);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .mu-apply:hover { background: var(--blue-light); transform: translateY(-1px); }

    .mu-reset {
        padding: 10px 16px;
        background: var(--off-white);
        color: var(--slate);
        border: 1.5px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
    }

    .mu-reset:hover { background: var(--mist); color: var(--black); }

    /* ── Table ── */
    .mu-table-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .mu-table-head {
        padding: 14px 22px;
        border-bottom: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: var(--off-white);
    }

    .mu-table-head h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1rem;
        color: var(--black);
    }

    .mu-count-badge {
        background: var(--blue-pale);
        color: var(--blue);
        border: 1px solid rgba(26,58,107,0.15);
        padding: 3px 12px;
        border-radius: 6px;
        font-size: 0.72rem;
        font-weight: 700;
    }

    table.mu-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }

    .mu-table th {
        padding: 11px 18px;
        text-align: left;
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--slate);
        background: var(--off-white);
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }

    .mu-table td {
        padding: 13px 18px;
        border-bottom: 1px solid rgba(208,216,232,0.5);
        color: var(--charcoal);
        vertical-align: middle;
    }

    .mu-table tbody tr:last-child td { border-bottom: none; }
    .mu-table tbody tr:hover td { background: var(--blue-mist); }
    .mu-table tbody tr.row-pending td { background: rgba(245,197,24,0.04); }

    /* Badges */
    .badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .badge-admin   { background: rgba(26,58,107,0.1); color: var(--blue); border: 1px solid rgba(26,58,107,0.18); }
    .badge-faculty { background: rgba(245,197,24,0.12); color: var(--yellow-dark); border: 1px solid rgba(245,197,24,0.3); }
    .badge-student { background: rgba(34,197,94,0.1); color: #15803d; border: 1px solid rgba(34,197,94,0.25); }

    .badge-pending  { background: rgba(245,197,24,0.15); color: var(--yellow-dark); border: 1px solid rgba(245,197,24,0.35); }
    .badge-approved { background: rgba(34,197,94,0.1); color: #15803d; border: 1px solid rgba(34,197,94,0.25); }
    .badge-declined { background: var(--red-pale); color: var(--red); border: 1px solid rgba(197,48,48,0.2); }

    /* Action buttons */
    .act {
        padding: 5px 12px;
        border-radius: 7px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
        border: none;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.18s;
        margin-right: 4px;
    }

    .act-approve { background: var(--blue); color: var(--white); }
    .act-approve:hover { background: var(--blue-light); transform: translateY(-1px); }
    .act-decline { background: var(--red-pale); color: var(--red); border: 1px solid rgba(197,48,48,0.2); }
    .act-decline:hover { background: var(--red); color: var(--white); transform: translateY(-1px); }

    .empty-state { text-align: center; padding: 60px; color: var(--slate); }
</style>

<p class="page-desc">Manage and approve all user accounts registered on the portal.</p>

<!-- Summary Tiles -->
<div class="mu-tiles">
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['all'] ?></div><div class="mu-tile-lbl">Total Users</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['admin'] ?></div><div class="mu-tile-lbl">Admins</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['faculty'] ?></div><div class="mu-tile-lbl">Faculty</div></div>
    <div class="mu-tile"><div class="mu-tile-num"><?= $counts['student'] ?></div><div class="mu-tile-lbl">Students</div></div>
    <div class="mu-tile tile-warn"><div class="mu-tile-num warn"><?= $counts['pending'] ?></div><div class="mu-tile-lbl">Pending</div></div>
</div>

<!-- Filter -->
<div class="mu-filter-card">
    <form method="GET" action="dashboard.php" style="display:contents;">
        <input type="hidden" name="page" value="manage_users">
        <div class="mu-search">
            <svg class="mu-search-icon" viewBox="0 0 14 14"><circle cx="6" cy="6" r="4"/><path d="M10 10l2.5 2.5"/></svg>
            <input type="text" name="search" placeholder="Search by username or name…" value="<?= htmlspecialchars($search) ?>">
        </div>
        <select class="mu-select" name="filter_role">
            <option value="all" <?= $filterRole==='all'?'selected':'' ?>>All Roles</option>
            <option value="admin"   <?= $filterRole==='admin'?'selected':'' ?>>Admin</option>
            <option value="faculty" <?= $filterRole==='faculty'?'selected':'' ?>>Faculty</option>
            <option value="student" <?= $filterRole==='student'?'selected':'' ?>>Student</option>
        </select>
        <select class="mu-select" name="filter_status">
            <option value="all"      <?= $filterStatus==='all'?'selected':'' ?>>All Status</option>
            <option value="pending"  <?= $filterStatus==='pending'?'selected':'' ?>>Pending</option>
            <option value="approved" <?= $filterStatus==='approved'?'selected':'' ?>>Approved</option>
            <option value="declined" <?= $filterStatus==='declined'?'selected':'' ?>>Declined</option>
        </select>
        <button type="submit" class="mu-apply">Apply Filter</button>
        <a href="dashboard.php?page=manage_users" class="mu-reset">Reset</a>
    </form>
</div>

<!-- Table -->
<?php if (empty($filtered)): ?>
<div class="mu-table-card">
    <div class="empty-state"><p>No users match the current filters.</p></div>
</div>
<?php else: ?>
<div class="mu-table-card">
    <div class="mu-table-head">
        <h3>User Accounts</h3>
        <span class="mu-count-badge"><?= count($filtered) ?> result<?= count($filtered) !== 1 ? 's' : '' ?></span>
    </div>
    <table class="mu-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Username</th>
                <th>Full Name</th>
                <th>Role</th>
                <th>Status</th>
                <th>Registered</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php $i = 1; foreach ($filtered as $u):
                $uRole   = $u['role']   ?? 'student';
                $uStatus = $u['status'] ?? ($uRole === 'student' ? 'pending' : 'approved');
                $isMe    = ($u['username'] === $_SESSION['username']);
            ?>
            <tr class="<?= $uStatus === 'pending' ? 'row-pending' : '' ?>">
                <td style="color:var(--slate);font-size:0.78rem;"><?= $i++ ?></td>
                <td>
                    <strong><?= htmlspecialchars($u['username']) ?></strong>
                    <?php if ($isMe): ?><span style="font-size:0.66rem;color:var(--blue-mid);margin-left:4px;">(you)</span><?php endif; ?>
                </td>
                <td><?= htmlspecialchars($u['fullname']) ?></td>
                <td><span class="badge badge-<?= $uRole ?>"><?= ucfirst($uRole) ?></span></td>
                <td><span class="badge badge-<?= $uStatus ?>"><?= ucfirst($uStatus) ?></span></td>
                <td style="color:var(--slate);font-size:0.79rem;white-space:nowrap;"><?= htmlspecialchars($u['registered'] ?? '—') ?></td>
                <td>
                    <?php if ($uRole === 'student' && !$isMe): ?>
                        <?php if ($uStatus === 'pending' || $uStatus === 'declined'): ?>
                        <form method="POST" action="process_approve_student.php" style="display:inline;">
                            <input type="hidden" name="username" value="<?= htmlspecialchars($u['username']) ?>">
                            <input type="hidden" name="action" value="approved">
                            <button type="submit" class="act act-approve" onclick="return confirm('Approve <?= htmlspecialchars($u['username']) ?>?')">Approve</button>
                        </form>
                        <?php endif; ?>
                        <?php if ($uStatus === 'pending' || $uStatus === 'approved'): ?>
                        <form method="POST" action="process_approve_student.php" style="display:inline;">
                            <input type="hidden" name="username" value="<?= htmlspecialchars($u['username']) ?>">
                            <input type="hidden" name="action" value="declined">
                            <button type="submit" class="act act-decline" onclick="return confirm('Decline <?= htmlspecialchars($u['username']) ?>?')">Decline</button>
                        </form>
                        <?php endif; ?>
                    <?php elseif ($isMe): ?>
                        <span style="color:var(--slate);font-size:0.74rem;">Current session</span>
                    <?php else: ?>
                        <span style="color:var(--slate);font-size:0.74rem;">—</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php endif; ?>

<script>
    document.querySelector('.mu-search input').addEventListener('input', function() {
        const term = this.value.toLowerCase();
        document.querySelectorAll('.mu-table tbody tr').forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(term) ? '' : 'none';
        });
    });
</script>