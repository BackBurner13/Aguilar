<?php
// role_faculty_uploadMaterials.php — included inside dashboard.php
$jsonFile  = "materials.json";
$data      = file_exists($jsonFile) ? json_decode(file_get_contents($jsonFile), true) : ['materials' => []];
$materials = $data['materials'] ?? [];

$myMaterials = array_filter($materials, fn($m) => $m['uploaded_by'] === $_SESSION['username']);
$myMaterials = array_reverse(array_values($myMaterials));

$filterSubj = $_GET['subj'] ?? 'all';
$subjects   = array_unique(array_column($myMaterials, 'subject'));

if ($filterSubj !== 'all') {
    $myMaterials = array_filter($myMaterials, fn($m) => $m['subject'] === $filterSubj);
}
?>

<style>
    .um-layout { display: grid; grid-template-columns: 350px 1fr; gap: 22px; align-items: start; }

    .um-form-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 20px;
    }

    .um-form-header {
        background: linear-gradient(135deg, #1a2040, #162840);
        padding: 22px 24px;
        position: relative;
        overflow: hidden;
    }

    .um-form-header::after {
        content: '';
        position: absolute;
        bottom: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--blue-dk), var(--yellow), transparent);
    }

    .um-form-header h3 { font-family: 'DM Serif Display', serif; font-size: 1.1rem; color: var(--white); }
    .um-form-header p  { font-size: 0.78rem; color: rgba(232,235,247,0.4); margin-top: 3px; }

    .um-form-body { padding: 20px 24px; }

    .um-group { margin-bottom: 14px; }

    .um-group label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: var(--dark);
        margin-bottom: 6px;
    }

    .um-group input, .um-group textarea {
        width: 100%;
        padding: 10px 13px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.875rem;
        color: var(--dark);
        background: var(--off);
        outline: none;
        transition: all 0.2s;
        resize: vertical;
    }

    .um-group input:focus, .um-group textarea:focus {
        border-color: var(--blue-dk);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(107,122,184,0.1);
    }

    .um-hint { font-size: 0.7rem; color: var(--gray); margin-top: 4px; }

    .um-submit {
        width: 100%;
        padding: 12px;
        background: var(--blue-dk);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'DM Sans', sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.2s;
        margin-top: 4px;
    }

    .um-submit:hover { background: var(--dark); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(107,122,184,0.3); }

    .um-pill {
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

    .um-pill:hover, .um-pill.active { background: var(--dark); color: var(--white); border-color: var(--dark); }

    .um-filter-bar { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px; }

    .um-mat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-bottom: 12px;
        overflow: hidden;
        transition: all 0.2s;
    }

    .um-mat-card:hover { box-shadow: 0 6px 20px rgba(28,28,46,0.09); transform: translateY(-1px); }

    .um-mat-top {
        background: linear-gradient(135deg, #1a2040, #162840);
        padding: 14px 18px;
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
    }

    .um-mat-title { font-family: 'DM Serif Display', serif; font-size: 1rem; color: var(--white); }

    .um-subj-tag {
        display: inline-block;
        padding: 2px 9px;
        background: rgba(107,122,184,0.2);
        color: #a5b4fc;
        border: 1px solid rgba(107,122,184,0.25);
        border-radius: 4px;
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        margin-top: 5px;
    }

    .um-delete-btn {
        padding: 4px 10px;
        background: rgba(222,26,26,0.15);
        color: #f87171;
        border: 1px solid rgba(222,26,26,0.2);
        border-radius: 5px;
        font-size: 0.72rem;
        font-weight: 700;
        cursor: pointer;
        font-family: 'DM Sans', sans-serif;
        transition: all 0.18s;
        white-space: nowrap;
        flex-shrink: 0;
        margin-left: 10px;
    }

    .um-delete-btn:hover { background: var(--red); color: var(--white); }

    .um-mat-body { padding: 14px 18px; }
    .um-mat-desc { font-size: 0.85rem; color: var(--gray); margin-bottom: 8px; line-height: 1.55; }
    .um-mat-meta { font-size: 0.74rem; color: var(--gray); margin-top: 8px; }

    .empty-state { text-align: center; padding: 50px; color: var(--gray); }
    .page-desc { font-size: 0.84rem; color: var(--gray); margin-bottom: 22px; }
</style>

<p class="page-desc">Share course materials, notes, and resources with your students.</p>

<div class="um-layout">

    <div class="um-form-card">
        <div class="um-form-header">
            <h3>Add New Material</h3>
            <p>Upload materials for your students.</p>
        </div>
        <div class="um-form-body">
            <form action="process_upload_material.php" method="POST">
                <div class="um-group">
                    <label>Title *</label>
                    <input type="text" name="title" placeholder="e.g. Week 3 Lecture Notes" required>
                </div>
                <div class="um-group">
                    <label>Subject / Course *</label>
                    <input type="text" name="subject" placeholder="e.g. Introduction to CS" required>
                </div>
                <div class="um-group">
                    <label>Description *</label>
                    <textarea name="description" rows="3" placeholder="What does this material cover?" required></textarea>
                </div>
                <div class="um-group">
                    <label>Content</label>
                    <textarea name="content" rows="4" placeholder="Paste text content here…"></textarea>
                    <div class="um-hint">Optional: include direct text content</div>
                </div>
                <div class="um-group">
                    <label>Resource Link</label>
                    <input type="url" name="link" placeholder="https://drive.google.com/…">
                    <div class="um-hint">Optional: Google Drive, slides, PDF, etc.</div>
                </div>
                <button type="submit" class="um-submit">Upload Material →</button>
            </form>
        </div>
    </div>

    <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
            <strong style="font-size:0.88rem;color:var(--dark);"><?= count($myMaterials) ?> material(s)</strong>
        </div>

        <?php if (!empty($subjects)): ?>
        <div class="um-filter-bar">
            <a href="dashboard.php?page=upload" class="um-pill <?= $filterSubj==='all'?'active':'' ?>">All</a>
            <?php foreach ($subjects as $sub): ?>
            <a href="dashboard.php?page=upload&subj=<?= urlencode($sub) ?>" class="um-pill <?= $filterSubj===$sub?'active':'' ?>"><?= htmlspecialchars($sub) ?></a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (empty($myMaterials)): ?>
        <div class="empty-state"><p>No materials yet. Use the form to upload your first one.</p></div>
        <?php else: ?>
        <?php foreach ($myMaterials as $mat): ?>
        <div class="um-mat-card">
            <div class="um-mat-top">
                <div>
                    <div class="um-mat-title"><?= htmlspecialchars($mat['title']) ?></div>
                    <span class="um-subj-tag"><?= htmlspecialchars($mat['subject']) ?></span>
                </div>
                <form method="POST" action="process_upload_material.php">
                    <input type="hidden" name="action" value="delete">
                    <input type="hidden" name="material_id" value="<?= (int)$mat['id'] ?>">
                    <button type="submit" class="um-delete-btn" onclick="return confirm('Delete this material?')">Delete</button>
                </form>
            </div>
            <div class="um-mat-body">
                <div class="um-mat-desc"><?= htmlspecialchars($mat['description']) ?></div>
                <?php if (!empty($mat['link'])): ?>
                <a href="<?= htmlspecialchars($mat['link']) ?>" target="_blank" rel="noopener noreferrer" style="font-size:0.82rem;color:var(--blue-dk);text-decoration:none;">🔗 Open Resource</a>
                <?php endif; ?>
                <div class="um-mat-meta">Uploaded <?= htmlspecialchars($mat['upload_date']) ?></div>
            </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>