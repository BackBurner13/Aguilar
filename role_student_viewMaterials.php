<?php
// role_student_viewMaterials.php — included inside dashboard.php
$jsonFile  = "materials.json";
$data      = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['materials' => []];
$materials = $data['materials'] ?? [];

$materials  = array_reverse($materials);
$filterSubj = $_GET['subj']   ?? 'all';
$search     = strtolower(trim($_GET['search'] ?? ''));
$subjects   = array_unique(array_column($materials, 'subject'));
sort($subjects);

$filtered = $materials;
if ($filterSubj !== 'all') $filtered = array_filter($filtered, fn($m) => $m['subject'] === $filterSubj);
if ($search) {
    $filtered = array_filter($filtered, fn($m) =>
        strpos(strtolower($m['title']), $search) !== false ||
        strpos(strtolower($m['subject']), $search) !== false ||
        strpos(strtolower($m['description']), $search) !== false
    );
}
$filtered = array_values($filtered);
?>

<style>
    .vm-toolbar { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-bottom: 18px; }

    .vm-search-wrap { display: flex; gap: 8px; align-items: center; flex: 1; min-width: 260px; }

    .vm-search-wrap input {
        padding: 10px 14px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        width: 100%;
        outline: none;
        background: var(--white);
        color: var(--dark);
        transition: all 0.2s;
    }

    .vm-search-wrap input:focus { border-color: #22c55e; box-shadow: 0 0 0 4px rgba(34,197,94,0.1); }

    .vm-search-btn {
        padding: 10px 20px;
        background: var(--dark);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
    }

    .vm-search-btn:hover { background: #22c55e; }

    .vm-clear { font-size: 0.82rem; color: var(--gray); text-decoration: none; padding: 10px 12px; }
    .vm-clear:hover { color: var(--red); }

    .vm-subjects {
        display: flex;
        gap: 7px;
        flex-wrap: wrap;
        margin-bottom: 20px;
        padding-bottom: 16px;
        border-bottom: 1px solid var(--border);
    }

    .vm-pill {
        padding: 5px 14px;
        border-radius: 6px;
        border: 1.5px solid var(--border);
        background: var(--white);
        font-size: 0.78rem;
        text-decoration: none;
        color: var(--gray-dark);
        font-weight: 600;
        transition: all 0.2s;
    }

    .vm-pill:hover, .vm-pill.active { background: var(--dark); color: var(--white); border-color: var(--dark); }

    .vm-count { font-size: 0.82rem; color: var(--gray); margin-bottom: 14px; }

    .vm-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }

    .vm-card {
        background: var(--white);
        border-radius: 14px;
        border: 1px solid var(--border);
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: all 0.22s;
    }

    .vm-card:hover { box-shadow: 0 8px 24px rgba(28,28,46,0.1); transform: translateY(-3px); }

    .vm-card-top {
        background: linear-gradient(135deg, #1c2e1e, #1a2040);
        padding: 18px 20px;
        position: relative;
        border-bottom: 3px solid #22c55e;
    }

    .vm-subj-tag {
        display: inline-block;
        padding: 2px 9px;
        background: rgba(34,197,94,0.15);
        color: #86efac;
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-bottom: 8px;
    }

    .vm-title { font-family: 'DM Serif Display', serif; font-size: 1rem; color: var(--white); line-height: 1.3; }

    .vm-card-body { padding: 14px 18px; flex: 1; display: flex; flex-direction: column; }

    .vm-desc { font-size: 0.84rem; color: var(--gray); line-height: 1.55; flex: 1; margin-bottom: 10px; }

    .vm-card-footer {
        padding: 10px 18px;
        border-top: 1px solid var(--border);
        background: var(--off);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .vm-meta { font-size: 0.73rem; color: var(--gray); line-height: 1.4; }
    .vm-meta strong { color: var(--dark); }

    .vm-open-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 12px;
        background: var(--dark);
        color: var(--white);
        border-radius: 7px;
        font-size: 0.76rem;
        font-weight: 700;
        text-decoration: none;
        transition: background 0.2s;
    }

    .vm-open-btn:hover { background: #22c55e; }

    .vm-read-btn { background: none; border: none; color: #22c55e; font-size: 0.78rem; font-weight: 600; cursor: pointer; font-family: 'DM Sans', sans-serif; padding: 0; text-decoration: underline; margin-bottom: 8px; }

    /* Modal */
    .modal-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; padding: 20px; }
    .modal-overlay.open { display: flex; }

    .modal { background: var(--white); border-radius: 16px; width: 600px; max-width: 95vw; max-height: 85vh; overflow-y: auto; box-shadow: 0 24px 60px rgba(0,0,0,0.25); }

    .modal-header { background: linear-gradient(135deg, #1c2e1e, #1a2040); padding: 22px 28px; position: sticky; top: 0; }
    .modal-subj { font-size: 0.65rem; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; color: #86efac; margin-bottom: 5px; }
    .modal-header h2 { font-family: 'DM Serif Display', serif; font-size: 1.3rem; color: var(--white); }

    .modal-body { padding: 22px 28px; }
    .modal-desc { font-size: 0.88rem; color: var(--gray); margin-bottom: 16px; line-height: 1.6; }
    .modal-content-box { background: var(--off); border-radius: 10px; padding: 14px 18px; font-size: 0.875rem; color: var(--gray-dark); line-height: 1.65; white-space: pre-wrap; margin-bottom: 16px; max-height: 240px; overflow-y: auto; }
    .modal-footer { display: flex; justify-content: space-between; align-items: center; padding-top: 14px; border-top: 1px solid var(--border); }
    .modal-meta { font-size: 0.78rem; color: var(--gray); }
    .modal-close { padding: 8px 20px; background: var(--dark); color: var(--white); border: none; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer; font-family: 'DM Sans', sans-serif; transition: background 0.2s; }
    .modal-close:hover { background: var(--red); }

    .empty-state { text-align: center; padding: 60px; color: var(--gray); }
</style>

<form method="GET" action="dashboard.php">
    <input type="hidden" name="page" value="view">
    <?php if ($filterSubj !== 'all'): ?>
    <input type="hidden" name="subj" value="<?= htmlspecialchars($filterSubj) ?>">
    <?php endif; ?>
    <div class="vm-toolbar">
        <div class="vm-search-wrap">
            <input type="text" name="search" placeholder="Search by title, subject, or description…" value="<?= htmlspecialchars($search) ?>">
            <button type="submit" class="vm-search-btn">Search</button>
        </div>
        <?php if ($search || $filterSubj !== 'all'): ?>
        <a href="dashboard.php?page=view" class="vm-clear">✕ Clear filters</a>
        <?php endif; ?>
    </div>
</form>

<?php if (!empty($subjects)): ?>
<div class="vm-subjects">
    <a href="dashboard.php?page=view<?= $search ? '&search='.urlencode($search) : '' ?>" class="vm-pill <?= $filterSubj==='all'?'active':'' ?>">All Subjects</a>
    <?php foreach ($subjects as $sub): ?>
    <a href="dashboard.php?page=view&subj=<?= urlencode($sub) ?><?= $search ? '&search='.urlencode($search) : '' ?>" class="vm-pill <?= $filterSubj===$sub?'active':'' ?>"><?= htmlspecialchars($sub) ?></a>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<?php if (empty($materials)): ?>
<div class="empty-state"><p>📚 No materials uploaded yet. Check back soon.</p></div>
<?php elseif (empty($filtered)): ?>
<div class="empty-state"><p>🔍 No materials match your search. <a href="dashboard.php?page=view" style="color:var(--red);">Clear filters</a></p></div>
<?php else: ?>
<div class="vm-count">Showing <strong><?= count($filtered) ?></strong> of <strong><?= count($materials) ?></strong> material(s)</div>
<div class="vm-grid">
    <?php foreach ($filtered as $mat): ?>
    <div class="vm-card">
        <div class="vm-card-top">
            <div class="vm-subj-tag"><?= htmlspecialchars($mat['subject']) ?></div>
            <div class="vm-title"><?= htmlspecialchars($mat['title']) ?></div>
        </div>
        <div class="vm-card-body">
            <div class="vm-desc"><?= nl2br(htmlspecialchars($mat['description'])) ?></div>
            <?php if (!empty($mat['content'])): ?>
            <button class="vm-read-btn" onclick='openMaterial(<?= htmlspecialchars(json_encode($mat), ENT_QUOTES) ?>)'>📖 Read full content</button>
            <?php endif; ?>
        </div>
        <div class="vm-card-footer">
            <div class="vm-meta">
                By <strong><?= htmlspecialchars($mat['uploaded_by']) ?></strong><br>
                <?= htmlspecialchars(substr($mat['upload_date'] ?? '', 0, 10)) ?>
            </div>
            <?php if (!empty($mat['link'])): ?>
            <a href="<?= htmlspecialchars($mat['link']) ?>" target="_blank" rel="noopener noreferrer" class="vm-open-btn">🔗 Open</a>
            <?php endif; ?>
        </div>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>

<div class="modal-overlay" id="matModal">
    <div class="modal">
        <div class="modal-header">
            <div class="modal-subj" id="modalSubj"></div>
            <h2 id="modalTitle"></h2>
        </div>
        <div class="modal-body">
            <div class="modal-desc" id="modalDesc"></div>
            <div class="modal-content-box" id="modalContent"></div>
            <div id="modalLinkWrap" style="margin-bottom:14px;display:none;">
                🔗 <a id="modalLink" href="#" target="_blank" rel="noopener noreferrer" style="color:#22c55e;font-size:0.875rem;font-weight:600;">Open Resource</a>
            </div>
            <div class="modal-footer">
                <div class="modal-meta" id="modalMeta"></div>
                <button class="modal-close" onclick="closeMaterial()">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
function openMaterial(mat) {
    document.getElementById('modalSubj').textContent    = mat.subject;
    document.getElementById('modalTitle').textContent   = mat.title;
    document.getElementById('modalDesc').textContent    = mat.description;
    document.getElementById('modalContent').textContent = mat.content || '';
    document.getElementById('modalMeta').textContent    = 'Uploaded by ' + mat.uploaded_by + ' · ' + (mat.upload_date || '').substring(0, 10);
    const lw = document.getElementById('modalLinkWrap');
    const l  = document.getElementById('modalLink');
    if (mat.link) { l.href = mat.link; lw.style.display = 'block'; } else { lw.style.display = 'none'; }
    document.getElementById('matModal').classList.add('open');
}
function closeMaterial() { document.getElementById('matModal').classList.remove('open'); }
document.getElementById('matModal').addEventListener('click', function(e) { if (e.target === this) closeMaterial(); });
</script>