<?php
// Included inside dashboard.php
$settingsFile = "settings.json";
$settings = ['university_name' => 'AGUILAR UNIVERSITY', 'tagline' => '', 'otp_validity_minutes' => 5, 'max_login_attempts' => 5];
if (file_exists($settingsFile)) {
    $s = json_decode(file_get_contents($settingsFile), true);
    if (json_last_error() === JSON_ERROR_NONE) $settings = array_merge($settings, $s);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_settings'])) {
    $settings['university_name']      = trim(htmlspecialchars($_POST['university_name'] ?? $settings['university_name']));
    $settings['tagline']              = trim(htmlspecialchars($_POST['tagline'] ?? $settings['tagline']));
    $settings['otp_validity_minutes'] = max(1, min(60, (int)($_POST['otp_validity_minutes'] ?? 5)));
    if (file_put_contents($settingsFile, json_encode($settings, JSON_PRETTY_PRINT))) {
        $saveMsg = ['type' => 'success', 'text' => '✓ Settings saved successfully.'];
    } else {
        $saveMsg = ['type' => 'error', 'text' => '✗ Failed to save. Check file permissions.'];
    }
}

$userData   = file_exists('users.json')       ? json_decode(file_get_contents('users.json'), true)       : ['users' => []];
$matData    = file_exists('materials.json')   ? json_decode(file_get_contents('materials.json'), true)   : ['materials' => []];
$gradeData  = file_exists('grades.json')      ? json_decode(file_get_contents('grades.json'), true)      : ['grades' => []];
$assignData = file_exists('assignments.json') ? json_decode(file_get_contents('assignments.json'), true) : ['assignments' => []];

$totalUsers   = count($userData['users'] ?? []);
$totalMats    = count($matData['materials'] ?? []);
$totalGrades  = count($gradeData['grades'] ?? []);
$totalAssigns = count($assignData['assignments'] ?? []);
$jsonSize     = file_exists('users.json') ? round(filesize('users.json') / 1024, 2) : 0;
?>

<style>
    .page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 22px; }

    .ss-layout {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 22px;
        align-items: start;
    }

    /* ── Form card ── */
    .ss-form-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
    }

    /* Tab bar */
    .ss-tabs {
        display: flex;
        background: var(--off-white);
        border-bottom: 2px solid var(--border);
    }

    .ss-tab {
        padding: 14px 24px;
        font-size: 0.82rem;
        font-weight: 600;
        color: var(--slate);
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all 0.2s;
    }

    .ss-tab:hover { color: var(--black); }
    .ss-tab.active { color: var(--blue); border-bottom-color: var(--blue); background: var(--white); }

    .ss-tab-content { display: none; padding: 28px 32px; }
    .ss-tab-content.active { display: block; }

    .ss-group { margin-bottom: 18px; }

    .ss-group label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: var(--black);
        margin-bottom: 7px;
    }

    .ss-group input {
        width: 100%;
        padding: 11px 14px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.88rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        transition: all 0.2s;
    }

    .ss-group input:focus {
        border-color: var(--blue-light);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(52,104,192,0.1);
    }

    .ss-group input[type="number"] { max-width: 140px; }

    .ss-hint { font-size: 0.7rem; color: var(--slate); margin-top: 4px; }

    /* Preview */
    .ss-preview {
        background: var(--black);
        border-radius: 12px;
        padding: 20px;
        margin-bottom: 22px;
        border-left: 4px solid var(--yellow);
    }

    .ss-preview-lbl {
        font-size: 0.62rem;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase;
        color: rgba(255,255,255,0.25);
        margin-bottom: 8px;
    }

    .ss-preview-name {
        font-family: 'Playfair Display', serif;
        font-size: 1.3rem;
        font-weight: 700;
        color: var(--white);
    }

    .ss-preview-tag { font-size: 0.8rem; color: rgba(255,255,255,0.38); margin-top: 3px; }

    .ss-save-btn {
        padding: 12px 28px;
        background: var(--blue);
        color: var(--white);
        border: none;
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.84rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.22s;
    }

    .ss-save-btn:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 8px 20px rgba(26,58,107,0.25); }

    .ss-alert {
        padding: 11px 16px;
        border-radius: 9px;
        font-size: 0.84rem;
        margin-bottom: 20px;
        border-left: 3px solid;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown { from { opacity:0; transform:translateY(-6px); } to { opacity:1; transform:translateY(0); } }
    .ss-alert.success { background: #f0fff4; color: #276749; border-color: #22c55e; }
    .ss-alert.error   { background: var(--red-pale); color: var(--red); border-color: var(--red); }

    /* ── RIGHT COLUMN ── */
    .ss-right { display: flex; flex-direction: column; gap: 16px; }

    .ss-db-card {
        background: var(--black);
        border-radius: 14px;
        overflow: hidden;
        border: 1px solid rgba(245,197,24,0.08);
    }

    .ss-db-header {
        padding: 14px 20px;
        border-bottom: 1px solid rgba(255,255,255,0.07);
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ss-db-header h4 { font-family: 'Playfair Display', serif; font-size: 0.95rem; color: var(--white); }

    .ss-db-dot { width: 7px; height: 7px; background: var(--yellow); border-radius: 50%; animation: blink 2s ease infinite; }
    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

    .ss-db-grid { display: grid; grid-template-columns: 1fr 1fr; }

    .ss-db-item {
        padding: 16px 20px;
        border-right: 1px solid rgba(255,255,255,0.05);
        border-bottom: 1px solid rgba(255,255,255,0.05);
    }

    .ss-db-item:nth-child(even)      { border-right: none; }
    .ss-db-item:nth-last-child(-n+2) { border-bottom: none; }

    .ss-db-num { font-family: 'Playfair Display', serif; font-size: 1.9rem; color: var(--yellow); line-height: 1; }
    .ss-db-lbl { font-size: 0.62rem; text-transform: uppercase; letter-spacing: 0.8px; color: rgba(255,255,255,0.28); margin-top: 3px; font-weight: 700; }

    .ss-sysinfo-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .ss-sysinfo-head {
        background: var(--black);
        padding: 13px 18px;
        border-bottom: 3px solid var(--yellow);
    }

    .ss-sysinfo-head h4 { font-family: 'Playfair Display', serif; font-size: 0.9rem; color: var(--white); }

    .ss-sysinfo-body { padding: 4px 0; }

    .ss-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 9px 18px;
        border-bottom: 1px solid rgba(208,216,232,0.5);
        font-size: 0.82rem;
    }

    .ss-row:last-child { border-bottom: none; }
    .ss-row .ss-key { color: var(--slate); }
    .ss-row .ss-val { font-weight: 700; color: var(--black); }
    .ss-row .ss-val.ok  { color: #16a34a; }
    .ss-row .ss-val.err { color: var(--red); }
</style>

<p class="page-desc">Configure portal settings and review system health.</p>

<?php if (isset($saveMsg)): ?>
<div class="ss-alert <?= $saveMsg['type'] ?>"><?= htmlspecialchars($saveMsg['text']) ?></div>
<?php endif; ?>

<div class="ss-layout">

    <div class="ss-form-card">
        <div class="ss-tabs">
            <div class="ss-tab active" data-tab="branding">Branding</div>
            <div class="ss-tab" data-tab="security">Security</div>
        </div>

        <form method="POST" action="dashboard.php?page=settings">

            <!-- Branding Tab -->
            <div class="ss-tab-content active" id="tab-branding">
                <div class="ss-preview" id="portalPreview">
                    <div class="ss-preview-lbl">Live Preview</div>
                    <div class="ss-preview-name" id="previewName"><?= htmlspecialchars($settings['university_name']) ?></div>
                    <div class="ss-preview-tag" id="previewTag"><?= htmlspecialchars($settings['tagline'] ?: 'No tagline set') ?></div>
                </div>

                <div class="ss-group">
                    <label>University / Portal Name</label>
                    <input type="text" name="university_name" id="uniNameInput" value="<?= htmlspecialchars($settings['university_name']) ?>" required>
                    <div class="ss-hint">Appears in the browser title and navigation</div>
                </div>

                <div class="ss-group">
                    <label>Tagline</label>
                    <input type="text" name="tagline" id="taglineInput" value="<?= htmlspecialchars($settings['tagline']) ?>" placeholder="Optional portal tagline">
                </div>
            </div>

            <!-- Security Tab -->
            <div class="ss-tab-content" id="tab-security">
                <div class="ss-group">
                    <label>OTP Validity (minutes)</label>
                    <input type="number" name="otp_validity_minutes" value="<?= (int)$settings['otp_validity_minutes'] ?>" min="1" max="60">
                    <div class="ss-hint">How long OTP codes remain valid (1–60 minutes)</div>
                </div>
            </div>

            <input type="hidden" name="update_settings" value="1">
            <div style="padding: 0 32px 28px;">
                <button type="submit" class="ss-save-btn">Save Settings</button>
            </div>
        </form>
    </div>

    <!-- Right column -->
    <div class="ss-right">
        <div class="ss-db-card">
            <div class="ss-db-header">
                <div class="ss-db-dot"></div>
                <h4>Database Overview</h4>
            </div>
            <div class="ss-db-grid">
                <div class="ss-db-item"><div class="ss-db-num"><?= $totalUsers ?></div><div class="ss-db-lbl">Users</div></div>
                <div class="ss-db-item"><div class="ss-db-num"><?= $totalMats ?></div><div class="ss-db-lbl">Materials</div></div>
                <div class="ss-db-item"><div class="ss-db-num"><?= $totalGrades ?></div><div class="ss-db-lbl">Grades</div></div>
                <div class="ss-db-item"><div class="ss-db-num"><?= $totalAssigns ?></div><div class="ss-db-lbl">Submissions</div></div>
            </div>
        </div>

        <div class="ss-sysinfo-card">
            <div class="ss-sysinfo-head"><h4>System Information</h4></div>
            <div class="ss-sysinfo-body">
                <div class="ss-row"><span class="ss-key">PHP Version</span><span class="ss-val"><?= phpversion() ?></span></div>
                <div class="ss-row"><span class="ss-key">Server Time</span><span class="ss-val" style="font-size:0.76rem;"><?= date('Y-m-d H:i') ?></span></div>
                <div class="ss-row"><span class="ss-key">users.json</span><span class="ss-val"><?= $jsonSize ?> KB</span></div>
                <div class="ss-row">
                    <span class="ss-key">OpenSSL</span>
                    <span class="ss-val <?= extension_loaded('openssl') ? 'ok' : 'err' ?>">
                        <?= extension_loaded('openssl') ? '✓ Active' : '✗ Not loaded' ?>
                    </span>
                </div>
                <div class="ss-row">
                    <span class="ss-key">File Write</span>
                    <span class="ss-val <?= is_writable('users.json') ? 'ok' : 'err' ?>">
                        <?= is_writable('users.json') ? '✓ Writable' : '✗ Read-only' ?>
                    </span>
                </div>
                <div class="ss-row"><span class="ss-key">Session</span><span class="ss-val ok">✓ Active</span></div>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.ss-tab').forEach(tab => {
        tab.addEventListener('click', function() {
            document.querySelectorAll('.ss-tab').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.ss-tab-content').forEach(c => c.classList.remove('active'));
            this.classList.add('active');
            document.getElementById('tab-' + this.dataset.tab).classList.add('active');
        });
    });

    document.getElementById('uniNameInput').addEventListener('input', function() {
        document.getElementById('previewName').textContent = this.value || 'University Name';
    });

    document.getElementById('taglineInput').addEventListener('input', function() {
        document.getElementById('previewTag').textContent = this.value || 'No tagline set';
    });

    document.querySelectorAll('.ss-db-num').forEach(el => {
        const target = parseInt(el.textContent);
        if (isNaN(target) || target === 0) return;
        let c = 0;
        const inc = Math.max(1, Math.floor(target / 20));
        const t = setInterval(() => {
            c = Math.min(c + inc, target);
            el.textContent = c;
            if (c >= target) clearInterval(t);
        }, 40);
    });
</script>