<?php
// Included inside dashboard.php
?>

<style>
    .page-desc { font-size: 0.84rem; color: var(--slate); margin-bottom: 22px; }

    /* ── Full-width layout: form left, info right ── */
    .rs-wrap {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 22px;
        align-items: start;
    }

    /* ── MAIN FORM CARD ── */
    .rs-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
    }

    .rs-card-head {
        background: var(--black);
        padding: 0;
        position: relative;
        overflow: hidden;
    }

    /* Yellow strip at top */
    .rs-head-strip {
        height: 5px;
        background: linear-gradient(90deg, var(--yellow), var(--yellow-light), var(--blue-light));
    }

    .rs-head-inner {
        padding: 28px 36px 24px;
        position: relative;
        z-index: 1;
    }

    .rs-card-head::before {
        content: '';
        position: absolute;
        top: -40px; right: -40px;
        width: 180px; height: 180px;
        border: 1px solid rgba(245,197,24,0.06);
        border-radius: 50%;
    }

    .rs-card-head h3 {
        font-family: 'Playfair Display', serif;
        font-size: 1.4rem;
        font-weight: 700;
        color: var(--white);
        margin-bottom: 4px;
    }

    .rs-card-head p { font-size: 0.82rem; color: rgba(255,255,255,0.38); }

    /* Steps */
    .rs-steps {
        display: flex;
        align-items: center;
        padding: 18px 36px;
        background: rgba(255,255,255,0.03);
        border-bottom: 1px solid rgba(255,255,255,0.07);
        gap: 0;
    }

    .rs-step {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 0.74rem;
        font-weight: 600;
        color: rgba(255,255,255,0.3);
    }

    .rs-step-num {
        width: 24px; height: 24px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.68rem;
        font-weight: 700;
        border: 2px solid rgba(255,255,255,0.15);
        color: rgba(255,255,255,0.3);
        flex-shrink: 0;
    }

    .rs-step.active { color: var(--yellow); }
    .rs-step.active .rs-step-num { border-color: var(--yellow); background: rgba(245,197,24,0.1); color: var(--yellow); }

    .rs-step-line { flex: 1; height: 1px; background: rgba(255,255,255,0.08); margin: 0 12px; }

    .rs-body { padding: 28px 36px; }

    .rs-divider {
        display: flex;
        align-items: center;
        gap: 12px;
        margin: 22px 0 18px;
    }

    .rs-divider .sec-lbl {
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: var(--blue-light);
        white-space: nowrap;
    }

    .rs-divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

    .rs-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

    .rs-group { margin-bottom: 16px; }

    .rs-group label {
        display: block;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: var(--black);
        margin-bottom: 6px;
    }

    .rs-group input {
        width: 100%;
        padding: 11px 14px;
        border: 2px solid var(--border);
        border-radius: 9px;
        font-family: 'Inter', sans-serif;
        font-size: 0.875rem;
        color: var(--black);
        background: var(--off-white);
        outline: none;
        transition: all 0.2s;
    }

    .rs-group input:focus {
        border-color: var(--blue-light);
        background: var(--white);
        box-shadow: 0 0 0 4px rgba(52,104,192,0.1);
    }

    .rs-hint { font-size: 0.7rem; color: var(--slate); margin-top: 4px; }

    /* Role Cards */
    .role-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }

    .role-opt { position: relative; }
    .role-opt input { position: absolute; opacity: 0; width: 0; height: 0; }

    .role-opt label {
        display: block;
        padding: 16px 18px;
        border: 2px solid var(--border);
        border-radius: 12px;
        cursor: pointer;
        transition: all 0.2s;
        position: relative;
        overflow: hidden;
    }

    .role-opt label::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: var(--border);
        transition: background 0.2s;
    }

    .role-opt input:checked + label { border-color: var(--blue); background: var(--blue-pale); }
    .role-opt input:checked + label::before { background: var(--blue); }
    .role-opt label:hover { border-color: var(--yellow-dark); background: var(--yellow-pale); }
    .role-opt label:hover::before { background: var(--yellow); }

    .role-opt-icon {
        width: 34px; height: 34px;
        border-radius: 8px;
        display: flex; align-items: center; justify-content: center;
        margin-bottom: 10px;
    }

    .role-opt-icon svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; }

    .role-fac .role-opt-icon { background: var(--blue-pale); color: var(--blue); }
    .role-adm .role-opt-icon { background: rgba(245,197,24,0.15); color: var(--yellow-dark); }

    .role-title { font-size: 0.82rem; font-weight: 700; color: var(--black); margin-bottom: 2px; }
    .role-desc  { font-size: 0.72rem; color: var(--slate); line-height: 1.4; }

    /* Submit row */
    .rs-submit-row { display: flex; align-items: center; gap: 14px; margin-top: 8px; }

    .rs-submit {
        flex: 1;
        padding: 13px;
        background: var(--blue);
        color: var(--white);
        border: none;
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.86rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.22s;
    }

    .rs-submit:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 8px 22px rgba(26,58,107,0.25); }

    .rs-reset {
        padding: 13px 20px;
        background: var(--off-white);
        color: var(--slate);
        border: 1.5px solid var(--border);
        border-radius: 10px;
        font-family: 'Inter', sans-serif;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }

    .rs-reset:hover { background: var(--mist); color: var(--black); }

    /* ── RIGHT SIDEBAR ── */
    .rs-sidebar { display: flex; flex-direction: column; gap: 14px; }

    .rs-notice {
        background: var(--yellow-pale);
        border: 1px solid rgba(245,197,24,0.3);
        border-left: 4px solid var(--yellow-dark);
        border-radius: 10px;
        padding: 14px 16px;
        font-size: 0.82rem;
        color: var(--black);
        line-height: 1.55;
    }

    .rs-info-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 12px;
        overflow: hidden;
    }

    .rs-info-head {
        padding: 12px 18px;
        background: var(--black);
        border-bottom: 3px solid var(--yellow);
    }

    .rs-info-head h4 {
        font-family: 'Playfair Display', serif;
        font-size: 0.9rem;
        color: var(--white);
    }

    .rs-info-body { padding: 4px 0; }

    .rs-rule {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        padding: 9px 18px;
        border-bottom: 1px solid rgba(208,216,232,0.5);
        font-size: 0.82rem;
        color: var(--charcoal);
        line-height: 1.45;
    }

    .rs-rule:last-child { border-bottom: none; }

    .rs-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--blue);
        flex-shrink: 0;
        margin-top: 6px;
    }
</style>

<p class="page-desc">Create faculty and administrator accounts. These accounts activate immediately.</p>

<div class="rs-wrap">

    <!-- FORM -->
    <div class="rs-card">
        <div class="rs-card-head">
            <div class="rs-head-strip"></div>
            <div class="rs-head-inner">
                <h3>New Staff Account</h3>
                <p>Complete all fields to register a new faculty or admin member.</p>
            </div>
        </div>

        <div class="rs-steps">
            <div class="rs-step active"><div class="rs-step-num">1</div> Personal Info</div>
            <div class="rs-step-line"></div>
            <div class="rs-step active"><div class="rs-step-num">2</div> Role</div>
            <div class="rs-step-line"></div>
            <div class="rs-step active"><div class="rs-step-num">3</div> Security</div>
        </div>

        <div class="rs-body">
            <form action="process_admin_register.php" method="POST" id="staffForm">

                <div class="rs-divider"><span class="sec-lbl">Personal Information</span></div>

                <div class="rs-group">
                    <label>Full Name</label>
                    <input type="text" name="fullname" id="fullname" placeholder="e.g. Axel Aguilar" required>
                </div>

                <div class="rs-row">
                    <div class="rs-group">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="4–16 characters" maxlength="16" required>
                        <div class="rs-hint">Letters, numbers, underscores only</div>
                    </div>
                    <div class="rs-group">
                        <label>Phone Number</label>
                        <input type="text" name="phonenumber" id="phone" placeholder="09XXXXXXXXX" minlength="11" maxlength="11" required>
                    </div>
                </div>

                <div class="rs-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="aguilar@gmail.com" required>
                </div>

                <div class="rs-divider"><span class="sec-lbl">Account Role</span></div>

                <div class="role-grid">
                    <div class="role-opt role-fac">
                        <input type="radio" name="role" id="role-faculty" value="faculty" required>
                        <label for="role-faculty">
                            <div class="role-opt-icon">
                                <svg viewBox="0 0 16 16"><rect x="2" y="3" width="12" height="10" rx="1"/><path d="M5 7h6M5 10h4"/></svg>
                            </div>
                            <div class="role-title">Faculty</div>
                            <div class="role-desc">Upload materials & manage student grades</div>
                        </label>
                    </div>
                    <div class="role-opt role-adm">
                        <input type="radio" name="role" id="role-admin" value="admin">
                        <label for="role-admin">
                            <div class="role-opt-icon">
                                <svg viewBox="0 0 16 16"><path d="M8 1l2 3h4l-3 3 1 4-4-2-4 2 1-4L2 4h4z"/></svg>
                            </div>
                            <div class="role-title">Admin</div>
                            <div class="role-desc">Full portal access including user management</div>
                        </label>
                    </div>
                </div>

                <div class="rs-divider"><span class="sec-lbl">Security</span></div>

                <div class="rs-group">
                    <label>Password</label>
                    <input type="password" name="password" id="staffPw" placeholder="8–16 characters" maxlength="16" required>
                    <div class="rs-hint">Uppercase, lowercase, number, and special character required</div>
                </div>

                <div id="pwBar" style="height:4px;background:var(--border);border-radius:2px;margin-bottom:4px;overflow:hidden;">
                    <div id="pwFill" style="height:100%;width:0;transition:all 0.3s;border-radius:2px;"></div>
                </div>
                <div id="pwLabel" style="font-size:0.7rem;color:var(--slate);margin-bottom:16px;">&nbsp;</div>

                <div class="rs-submit-row">
                    <button type="submit" class="rs-submit" id="staffBtn">Create Staff Account →</button>
                    <button type="reset" class="rs-reset" onclick="resetForm()">Clear</button>
                </div>
            </form>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="rs-sidebar">
        <div class="rs-notice">
            ⚡ Only administrators can create faculty and admin accounts. Students self-register and require your approval.
        </div>

        <div class="rs-info-card">
            <div class="rs-info-head"><h4>Password Requirements</h4></div>
            <div class="rs-info-body">
                <div class="rs-rule"><div class="rs-dot"></div><div>8 to 16 characters long</div></div>
                <div class="rs-rule"><div class="rs-dot"></div><div>At least one uppercase letter</div></div>
                <div class="rs-rule"><div class="rs-dot"></div><div>At least one lowercase letter</div></div>
                <div class="rs-rule"><div class="rs-dot"></div><div>At least one number (0–9)</div></div>
                <div class="rs-rule"><div class="rs-dot"></div><div>At least one special character (!@#$…)</div></div>
            </div>
        </div>

        <div class="rs-info-card">
            <div class="rs-info-head"><h4>Role Permissions</h4></div>
            <div class="rs-info-body">
                <div class="rs-rule">
                    <div class="rs-dot" style="background:var(--blue);"></div>
                    <div><strong>Faculty</strong> — Upload course materials, record and manage grades</div>
                </div>
                <div class="rs-rule">
                    <div class="rs-dot" style="background:var(--yellow-dark);"></div>
                    <div><strong>Admin</strong> — Full portal access + user management + system settings</div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('phone').addEventListener('input', function() {
        this.value = this.value.replace(/\D/g, '').slice(0, 11);
    });

    document.getElementById('staffPw').addEventListener('input', function() {
        const v = this.value;
        let score = 0;
        if (v.length >= 8)   score++;
        if (/[A-Z]/.test(v)) score++;
        if (/[a-z]/.test(v)) score++;
        if (/\d/.test(v))    score++;
        if (/[\W_]/.test(v)) score++;

        const colors = ['#ef4444','#f97316','#eab308','#22c55e','#16a34a'];
        const labels = ['Very Weak','Weak','Fair','Good','Strong'];
        const fill   = document.getElementById('pwFill');
        const label  = document.getElementById('pwLabel');

        fill.style.width      = (score / 5 * 100) + '%';
        fill.style.background = colors[score - 1] || 'var(--border)';
        label.textContent     = v.length ? labels[score - 1] || '' : '\u00a0';
        label.style.color     = colors[score - 1] || 'var(--slate)';
    });

    document.getElementById('staffForm').addEventListener('submit', function() {
        const btn = document.getElementById('staffBtn');
        btn.textContent = 'Creating account…';
        btn.disabled = true;
    });

    function resetForm() {
        document.getElementById('pwFill').style.width = '0';
        document.getElementById('pwLabel').textContent = '\u00a0';
    }
</script>