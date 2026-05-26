<?php
// role_faculty_ManageGrades.php — included inside dashboard.php
$gradesFile = "grades.json";
$usersFile  = "users.json";

$gradesData = file_exists($gradesFile) ? json_decode(file_get_contents($gradesFile), true) : ['grades' => []];
$usersData  = file_exists($usersFile)  ? json_decode(file_get_contents($usersFile), true)  : ['users' => []];

$allGrades = $gradesData['grades'] ?? [];
$allUsers  = $usersData['users']   ?? [];

$myGrades = array_filter($allGrades, fn($g) => $g['faculty'] === $_SESSION['username']);
$myGrades = array_reverse(array_values($myGrades));

$approvedStudents = array_filter($allUsers, fn($u) => ($u['role'] ?? 'student') === 'student' && ($u['status'] ?? 'pending') === 'approved');

$filterSubj = $_GET['subj'] ?? 'all';
$subjects   = array_unique(array_column($myGrades, 'subject'));

$displayedGrades = $myGrades;
if ($filterSubj !== 'all') {
    $displayedGrades = array_filter($myGrades, fn($g) => $g['subject'] === $filterSubj);
}

$gradeOptions = ['1.00','1.25','1.50','1.75','2.00','2.25','2.50','2.75','3.00','5.00','INC','W'];
?>

<style>
    .page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 22px; }

    .mg-layout { display: grid; grid-template-columns: 290px 1fr; gap: 22px; align-items: start; }

    .mg-form-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 20px;
    }

    .mg-form-header {
        background: var(--blue);
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
    }

    .mg-form-header::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 4px;
        background: var(--yellow);
    }

    .mg-form-header h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--white); }
    .mg-form-header p  { font-size: 0.78rem; color: rgba(255,255,255,0.45); margin-top: 3px; }

    .mg-form-body { padding: 20px 24px; }

    .mg-group { margin-bottom: 14px; }

    .mg-group label {
        display: block;
        font-size: 0.67rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: var(--black);
        margin-bottom: 6px;
    }

    .mg-group input, .mg-group select, .mg-group textarea {
        width: 100%;
        padding: 10px 13px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.875rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        transition: all 0.2s;
        resize: vertical;
    }

    .mg-group input:focus, .mg-group select:focus, .mg-group textarea:focus {
        border-color: var(--blue-light);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(52,104,192,0.1);
    }

    .stu-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        max-height: 88px;
        overflow-y: auto;
        padding: 8px;
        background: var(--blue-mist);
        border: 1px solid var(--border);
        border-radius: 8px;
        margin-top: 6px;
    }

    .stu-chip {
        padding: 3px 10px;
        background: var(--white);
        color: var(--black);
        border: 1px solid var(--border);
        border-radius: 5px;
        font-size: 0.7rem;
        font-weight: 600;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.15s;
    }

    .stu-chip:hover { background: var(--blue); color: var(--white); border-color: var(--blue); }

    .mg-submit {
        width: 100%;
        padding: 12px;
        background: var(--blue);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 4px;
    }

    .mg-submit:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(26,58,107,0.25); }

    /* Filter pills */
    .fpill {
        padding: 5px 14px;
        border-radius: 6px;
        border: 1.5px solid var(--border);
        background: var(--white);
        font-size: 0.78rem;
        text-decoration: none;
        color: var(--slate);
        font-weight: 600;
        transition: all 0.2s;
        font-family: 'Inter', sans-serif;
    }

    .fpill:hover, .fpill.active { background: var(--blue); color: var(--white); border-color: var(--blue); }

    .filter-pills { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 14px; }

    /* Table */
    .mg-table-card { background: var(--white); border: 1px solid var(--border); border-radius: 12px; overflow: hidden; }

    .mg-table { width: 100%; border-collapse: collapse; font-size: 0.86rem; }
    .mg-table thead tr { background: var(--off-white); }
    .mg-table th {
        padding: 11px 16px;
        text-align: left;
        font-size: 0.62rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--slate);
        border-bottom: 2px solid var(--border);
    }
    .mg-table td { padding: 12px 16px; border-bottom: 1px solid rgba(208,216,232,0.5); color: var(--charcoal); vertical-align: middle; }
    .mg-table tr:last-child td { border-bottom: none; }
    .mg-table tbody tr:hover td { background: var(--blue-mist); }

    .gv { font-family: 'Playfair Display', serif; font-size: 1.1rem; font-weight: 700; color: var(--black); }
    .gv.fail { color: var(--red); }
    .gv.inc  { color: var(--yellow-dark); }

    .act-btn {
        padding: 5px 11px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        cursor: pointer;
        font-family: 'Inter', sans-serif;
        transition: all 0.18s;
        margin-right: 4px;
    }

    .act-edit   { background: var(--blue-pale); color: var(--blue); border: 1px solid rgba(26,58,107,0.15); }
    .act-edit:hover { background: var(--blue); color: var(--white); }
    .act-delete { background: var(--red-pale); color: var(--red); border: 1px solid rgba(197,48,48,0.2); }
    .act-delete:hover { background: var(--red); color: var(--white); }

    .empty-state { text-align: center; padding: 50px; color: var(--slate); }

    /* Modal */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; }
    .modal-overlay.open { display: flex; }
    .modal-box { background: var(--white); border-radius: 14px; width: 360px; max-width: 92vw; box-shadow: 0 24px 60px rgba(0,0,0,0.2); overflow: hidden; animation: popIn 0.25s ease; }
    @keyframes popIn { from { opacity:0; transform:scale(0.95); } to { opacity:1; transform:scale(1); } }
    .modal-head { background: var(--blue); padding: 18px 24px; border-bottom: 4px solid var(--yellow); }
    .modal-head h3 { font-family: 'Playfair Display', serif; font-size: 1.1rem; color: var(--white); }
    .modal-body { padding: 24px; }
    .modal-actions { display: flex; gap: 10px; margin-top: 18px; }
    .modal-actions button { flex: 1; padding: 11px; border-radius: 9px; font-size: 0.82rem; font-weight: 700; cursor: pointer; border: none; font-family: 'Inter', sans-serif; transition: all 0.18s; }
    .m-save   { background: var(--blue); color: var(--white); }
    .m-save:hover { background: var(--blue-light); }
    .m-cancel { background: var(--off-white); color: var(--black); border: 1px solid var(--border); }
</style>

<p class="page-desc">Record, update, and manage student grade entries.</p>

<div class="mg-layout">
    <div class="mg-form-card">
        <div class="mg-form-header">
            <h3>Add New Grade</h3>
            <p>Fill in all fields to record a grade entry.</p>
        </div>
        <div class="mg-form-body">
            <form action="process_grade.php" method="POST">
                <input type="hidden" name="action" value="add">
                <div class="mg-group">
                    <label>Student Username</label>
                    <input type="text" name="student_username" id="studentInput" placeholder="Click chip or type…" required>
                    <?php if (!empty($approvedStudents)): ?>
                    <div class="stu-chips">
                        <?php foreach ($approvedStudents as $stu): ?>
                        <button type="button" class="stu-chip" onclick="document.getElementById('studentInput').value='<?= htmlspecialchars($stu['username']) ?>'; this.style.background='var(--blue)'; this.style.color='white';"><?= htmlspecialchars($stu['username']) ?></button>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="mg-group">
                    <label>Subject / Course</label>
                    <input type="text" name="subject" placeholder="e.g. Introduction to CS" required>
                </div>
                <div class="mg-group">
                    <label>Grade</label>
                    <select name="grade" required>
                        <option value="" disabled selected>Select grade…</option>
                        <?php foreach ($gradeOptions as $g): ?>
                        <option value="<?= $g ?>"><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mg-group">
                    <label>Remarks</label>
                    <textarea name="remarks" rows="2" placeholder="Optional remarks…"></textarea>
                </div>
                <button type="submit" class="mg-submit">Record Grade →</button>
            </form>
        </div>
    </div>

    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <strong style="font-size:0.88rem;color:var(--black);"><?= count($myGrades) ?> grade record(s)</strong>
        </div>

        <?php if (!empty($subjects)): ?>
        <div class="filter-pills">
            <a href="dashboard.php?page=grades" class="fpill <?= $filterSubj==='all'?'active':'' ?>">All</a>
            <?php foreach ($subjects as $sub): ?>
            <a href="dashboard.php?page=grades&subj=<?= urlencode($sub) ?>" class="fpill <?= $filterSubj===$sub?'active':'' ?>"><?= htmlspecialchars($sub) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($displayedGrades)): ?>
        <div class="empty-state"><p>No grade records yet. Use the form to add your first entry.</p></div>
        <?php else: ?>
        <div class="mg-table-card">
            <table class="mg-table">
                <thead>
                    <tr><th>Student</th><th>Subject</th><th>Grade</th><th>Remarks</th><th>Date</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($displayedGrades as $g):
                        $cls = '';
                        if ($g['grade'] === '5.00') $cls = 'fail';
                        elseif (in_array($g['grade'], ['INC','W'])) $cls = 'inc';
                    ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($g['student']) ?></strong></td>
                        <td><?= htmlspecialchars($g['subject']) ?></td>
                        <td><span class="gv <?= $cls ?>"><?= htmlspecialchars($g['grade']) ?></span></td>
                        <td style="color:var(--slate);font-size:0.82rem;"><?= htmlspecialchars($g['remarks'] ?: '—') ?></td>
                        <td style="color:var(--slate);font-size:0.79rem;"><?= htmlspecialchars(substr($g['date'] ?? '', 0, 10)) ?></td>
                        <td>
                            <button class="act-btn act-edit" onclick="openEdit(<?= (int)$g['id'] ?>, '<?= htmlspecialchars(addslashes($g['grade'])) ?>', '<?= htmlspecialchars(addslashes($g['remarks'] ?? '')) ?>')">Edit</button>
                            <form method="POST" action="process_grade.php" style="display:inline;">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="grade_id" value="<?= (int)$g['id'] ?>">
                                <button type="submit" class="act-btn act-delete" onclick="return confirm('Delete this record?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<div class="modal-overlay" id="editModal">
    <div class="modal-box">
        <div class="modal-head"><h3>Edit Grade Record</h3></div>
        <div class="modal-body">
            <form action="process_grade.php" method="POST">
                <input type="hidden" name="action" value="update">
                <input type="hidden" name="grade_id" id="editGradeId">
                <div class="mg-group">
                    <label>Grade</label>
                    <select name="grade" id="editGradeVal" required>
                        <?php foreach ($gradeOptions as $g): ?>
                        <option value="<?= $g ?>"><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mg-group">
                    <label>Remarks</label>
                    <textarea name="remarks" id="editRemarks" rows="3"></textarea>
                </div>
                <div class="modal-actions">
                    <button type="button" class="m-cancel" onclick="closeEdit()">Cancel</button>
                    <button type="submit" class="m-save">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEdit(id, grade, remarks) {
    document.getElementById('editGradeId').value  = id;
    document.getElementById('editGradeVal').value = grade;
    document.getElementById('editRemarks').value  = remarks;
    document.getElementById('editModal').classList.add('open');
}
function closeEdit() { document.getElementById('editModal').classList.remove('open'); }
document.getElementById('editModal').addEventListener('click', function(e) { if (e.target === this) closeEdit(); });
</script>