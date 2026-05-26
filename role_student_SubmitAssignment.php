<?php
// Included inside dashboard.php
$jsonFile   = "assignments.json";
$data       = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['assignments' => []];
$allAssigns = $data['assignments'] ?? [];

$myAssigns = array_reverse(array_values(
    array_filter($allAssigns, fn($a) => $a['student'] === $_SESSION['username'])
));

$filterSubj = $_GET['subj'] ?? 'all';
$mySubjects = array_unique(array_column($myAssigns, 'subject'));
sort($mySubjects);

$displayAssigns = $myAssigns;
if ($filterSubj !== 'all') {
    $displayAssigns = array_values(array_filter($myAssigns, fn($a) => $a['subject'] === $filterSubj));
}
?>

<style>
    .sa-layout {
        display: grid;
        grid-template-columns: 360px 1fr;
        gap: 24px;
        align-items: start;
    }

    /* ── FORM ── */
    .sa-form-card {
        background: var(--white);
        border-radius: 12px;
        border: 1px solid var(--border);
        overflow: hidden;
        position: sticky;
        top: 20px;
    }

    .sa-form-header {
        background: var(--off-white);
        border-bottom: 3px solid var(--black);
        padding: 22px 26px;
    }

    .sa-form-header h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--black);
    }

    .sa-form-header p { font-size: 0.78rem; color: var(--muted); margin-top: 3px; }

    .sa-form-body { padding: 22px 26px; }

    .sa-note {
        background: var(--off-white);
        border: 1px solid var(--border);
        border-left: 3px solid var(--black);
        border-radius: 8px;
        padding: 11px 14px;
        font-size: 0.8rem;
        color: var(--black);
        line-height: 1.5;
        margin-bottom: 18px;
    }

    .sa-group { margin-bottom: 15px; }

    .sa-group label {
        display: block;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--black);
        margin-bottom: 6px;
    }

    .sa-group input, .sa-group textarea {
        width: 100%;
        padding: 10px 13px;
        border: 2px solid var(--gray-light);
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.875rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        resize: vertical;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
    }

    .sa-group input:focus, .sa-group textarea:focus {
        border-color: var(--red);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(192,21,42,0.1);
    }

    .sa-hint { font-size: 0.72rem; color: var(--muted); margin-top: 4px; }
    .sa-char-count { float: right; font-size: 0.72rem; color: var(--muted); }

    .sa-submit {
        width: 100%;
        padding: 13px;
        background: var(--black);
        color: var(--white);
        border: none;
        border-radius: 8px;
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 1px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 6px;
    }

    .sa-submit:hover {
        background: var(--red-dark);
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(192,21,42,0.3);
    }

    /* ── STATS ROW ── */
    .sa-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
        margin-bottom: 22px;
    }

    .sa-stat {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 10px;
        padding: 16px 18px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }

    .sa-stat::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--off-white);
    }

    .sa-stat:first-child::before { background: var(--red); }

    .sa-stat .val {
        font-family: 'Playfair Display', serif;
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--black);
        line-height: 1;
    }

    .sa-stat .lbl {
        font-size: 0.67rem;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--muted);
        font-weight: 700;
        margin-top: 4px;
    }

    /* ── FILTER PILLS ── */
    .sa-filter-bar { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 16px; }

    .sa-pill {
        padding: 5px 14px;
        border-radius: 6px;
        border: 1.5px solid var(--gray-light);
        background: var(--white);
        font-size: 0.79rem;
        text-decoration: none;
        color: var(--gray-dark);
        font-weight: 600;
        transition: all 0.2s;
    }

    .sa-pill:hover, .sa-pill.active {
        background: var(--black);
        color: var(--white);
        border-color: var(--black);
    }

    /* ── SUBMISSION CARDS ── */
    .sa-card {
        background: var(--white);
        border-radius: 12px;
        border: 1px solid var(--border);
        margin-bottom: 14px;
        overflow: hidden;
        transition: box-shadow 0.2s;
    }

    .sa-card:hover { box-shadow: 0 4px 14px rgba(0,0,0,0.07); }

    .sa-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 16px 20px;
        border-bottom: 1px solid var(--border);
        background: var(--off-white);
    }

    .sa-title {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--black);
        margin-bottom: 4px;
    }

    .sa-subject {
        display: inline-block;
        padding: 3px 10px;
        background: var(--off-white);
        color: var(--gray-dark);
        border: 1px solid var(--border);
        border-radius: 5px;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
    }

    .sa-status {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        flex-shrink: 0;
        margin-left: 12px;
    }

    .sa-status-submitted { background: #f0f0f0; color: #333; }
    .sa-status-graded    { background: #f0fff4; color: #276749; }
    .sa-status-late      { background: var(--red-pale); color: var(--red-dark); }

    .sa-card-body { padding: 16px 20px; }

    .sa-desc { font-size: 0.84rem; color: var(--muted); line-height: 1.55; margin-bottom: 10px; }

    .sa-content-preview {
        background: var(--off-white);
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.82rem;
        color: var(--gray-dark);
        line-height: 1.6;
        max-height: 80px;
        overflow: hidden;
        position: relative;
        margin-bottom: 10px;
        white-space: pre-wrap;
    }

    .sa-content-preview::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 24px;
        background: linear-gradient(transparent, var(--off-white));
    }

    .sa-expand {
        background: none;
        border: none;
        color: var(--red);
        font-size: 0.79rem;
        font-weight: 600;
        cursor: pointer;
        padding: 0;
        font-family: 'Plus Jakarta Sans', sans-serif;
        text-decoration: underline;
        margin-bottom: 8px;
    }

    .sa-link { font-size: 0.82rem; color: var(--red); text-decoration: none; }
    .sa-link:hover { text-decoration: underline; }
    .sa-meta { font-size: 0.76rem; color: var(--muted); margin-top: 10px; }

    .empty-state { text-align: center; padding: 50px 20px; color: var(--muted); }

    .page-desc { font-size: 0.84rem; color: var(--muted); margin-bottom: 22px; }
</style>

<p class="page-desc">Submit your assignments and track your submission history.</p>

<div class="sa-layout">

    <!-- Submission Form -->
    <div class="sa-form-card">
        <div class="sa-form-header">
            <h3>New Submission</h3>
            <p>Submit an assignment for your instructor to review.</p>
        </div>
        <div class="sa-form-body">

            <div class="sa-note">
                Provide your assignment content directly below, a link to your file, or both.
            </div>

            <form action="process_submit_assignment.php" method="POST">

                <div class="sa-group">
                    <label>Assignment Title *</label>
                    <input type="text" name="title" placeholder="e.g. Lab Report #2" required>
                </div>

                <div class="sa-group">
                    <label>Subject / Course *</label>
                    <input type="text" name="subject" placeholder="e.g. Introduction to Programming" required>
                </div>

                <div class="sa-group">
                    <label>Description *</label>
                    <textarea name="description" rows="2" placeholder="Briefly describe what this assignment is about…" required></textarea>
                </div>

                <div class="sa-group">
                    <label>
                        Assignment Content
                        <span class="sa-char-count" id="contentCount">0 chars</span>
                    </label>
                    <textarea name="content" id="contentArea" rows="5" placeholder="Paste or type your answer/work here…" oninput="document.getElementById('contentCount').textContent=this.value.length+' chars'"></textarea>
                    <div class="sa-hint">Optional if you provide a submission link</div>
                </div>

                <div class="sa-group">
                    <label>Submission Link</label>
                    <input type="url" name="link" placeholder="https://drive.google.com/…">
                    <div class="sa-hint">Google Drive, OneDrive, GitHub, etc.</div>
                </div>

                <button type="submit" class="sa-submit">Submit Assignment</button>
            </form>
        </div>
    </div>

    <!-- History -->
    <div>
        <div class="sa-stats">
            <div class="sa-stat">
                <div class="val"><?= count($myAssigns) ?></div>
                <div class="lbl">Submitted</div>
            </div>
            <div class="sa-stat">
                <div class="val"><?= count(array_filter($myAssigns, fn($a) => ($a['status'] ?? '') === 'graded')) ?></div>
                <div class="lbl">Graded</div>
            </div>
            <div class="sa-stat">
                <div class="val"><?= count(array_unique(array_column($myAssigns, 'subject'))) ?></div>
                <div class="lbl">Subjects</div>
            </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <strong style="font-size:0.88rem; color:var(--black);">Submission History</strong>
        </div>

        <?php if (!empty($mySubjects)): ?>
        <div class="sa-filter-bar">
            <a href="dashboard.php?page=submit" class="sa-pill <?= $filterSubj==='all'?'active':'' ?>">All</a>
            <?php foreach ($mySubjects as $sub): ?>
            <a href="dashboard.php?page=submit&subj=<?= urlencode($sub) ?>" class="sa-pill <?= $filterSubj===$sub?'active':'' ?>"><?= htmlspecialchars($sub) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($myAssigns)): ?>
        <div class="empty-state">
            <p>No submissions yet. Use the form to submit your first assignment.</p>
        </div>
        <?php elseif (empty($displayAssigns)): ?>
        <div class="empty-state">
            <p>No submissions for this subject.</p>
        </div>
        <?php else: ?>
            <?php foreach ($displayAssigns as $idx => $a):
                $status      = $a['status'] ?? 'submitted';
                $statusClass = 'sa-status-' . $status;
                $statusLabel = ucfirst($status);
                $statusIcon  = $status === 'graded' ? '✔' : ($status === 'late' ? '⏰' : '📨');
            ?>
            <div class="sa-card">
                <div class="sa-card-header">
                    <div>
                        <div class="sa-title"><?= htmlspecialchars($a['title']) ?></div>
                        <span class="sa-subject"><?= htmlspecialchars($a['subject']) ?></span>
                    </div>
                    <span class="sa-status <?= $statusClass ?>"><?= $statusIcon ?> <?= $statusLabel ?></span>
                </div>
                <div class="sa-card-body">
                    <div class="sa-desc"><?= nl2br(htmlspecialchars($a['description'])) ?></div>

                    <?php if (!empty($a['content'])): ?>
                    <div class="sa-content-preview" id="content-<?= $idx ?>"><?= htmlspecialchars($a['content']) ?></div>
                    <button class="sa-expand" id="expbtn-<?= $idx ?>" onclick="toggleContent(<?= $idx ?>)">Show full content ▼</button>
                    <?php endif; ?>

                    <?php if (!empty($a['link'])): ?>
                    <div>🔗 <a href="<?= htmlspecialchars($a['link']) ?>" target="_blank" rel="noopener noreferrer" class="sa-link">Open Submission File</a></div>
                    <?php endif; ?>

                    <div class="sa-meta">Submitted on <?= htmlspecialchars($a['submitted_date'] ?? '—') ?></div>
                </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
const expandedMap = {};
function toggleContent(idx) {
    const box = document.getElementById('content-' + idx);
    const btn = document.getElementById('expbtn-' + idx);
    if (!expandedMap[idx]) {
        box.style.maxHeight = 'none';
        box.style.overflow  = 'visible';
        btn.textContent     = 'Show less ▲';
        expandedMap[idx]    = true;
    } else {
        box.style.maxHeight = '80px';
        box.style.overflow  = 'hidden';
        btn.textContent     = 'Show full content ▼';
        expandedMap[idx]    = false;
    }
}
</script>