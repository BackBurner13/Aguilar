<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration — Aguilar University</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:        #1A3A6B;
            --blue-mid:    #2251A3;
            --blue-light:  #3468C0;
            --blue-pale:   #E8F0FC;
            --blue-mist:   #EEF3FB;
            --yellow:      #F5C518;
            --yellow-light:#FFD740;
            --yellow-pale: #FFFBE8;
            --yellow-dark: #C9A000;
            --black:       #0D0F14;
            --charcoal:    #2C3140;
            --slate:       #556070;
            --border:      #D0D8E8;
            --white:       #FFFFFF;
            --off-white:   #F8FAFD;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: var(--black);
            display: flex;
            align-items: flex-start;
            justify-content: center;
            padding: 44px 16px 60px;
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse at 20% 40%, rgba(26,58,107,0.5) 0%, transparent 70%);
            pointer-events: none;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue), var(--yellow), var(--blue));
        }

        .reg-wrap {
            width: 100%;
            max-width: 560px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            z-index: 2;
            box-shadow: 0 24px 64px rgba(0,0,0,0.5), 0 0 0 1px rgba(245,197,24,0.08);
            animation: rise 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(18px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reg-header {
            background: var(--black-mid, #1A1D24);
            padding: 34px 40px;
            position: relative;
            overflow: hidden;
            border-bottom: 3px solid var(--yellow);
        }

        .reg-header::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            border: 1px solid rgba(245,197,24,0.07);
            border-radius: 50%;
        }

        .reg-header .uni-tag {
            font-size: 0.62rem;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: rgba(245,197,24,0.6);
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .reg-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--white);
            position: relative;
            z-index: 1;
            margin-bottom: 4px;
        }

        .reg-header p {
            font-size: 0.82rem;
            color: rgba(255,255,255,0.32);
            position: relative;
            z-index: 1;
        }

        .reg-body {
            padding: 36px 40px 44px;
            background: var(--off-white);
        }

        .notice-box {
            display: flex;
            gap: 12px;
            background: var(--yellow-pale);
            border: 1px solid rgba(245,197,24,0.3);
            border-left: 3px solid var(--yellow-dark);
            border-radius: 10px;
            padding: 13px 16px;
            font-size: 0.81rem;
            color: var(--black);
            line-height: 1.55;
            margin-bottom: 26px;
        }

        .notice-box strong { color: var(--yellow-dark); }

        .sec-break {
            display: flex;
            align-items: center;
            gap: 12px;
            margin: 22px 0 16px;
        }

        .sec-break .lbl {
            font-size: 0.64rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--blue-light);
            white-space: nowrap;
        }

        .sec-break::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

        .field { margin-bottom: 14px; }

        .field label {
            display: block;
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--black);
            margin-bottom: 6px;
        }

        .field input {
            width: 100%;
            padding: 11px 14px;
            border: 2px solid var(--border);
            border-radius: 9px;
            font-family: 'Inter', sans-serif;
            font-size: 0.875rem;
            color: var(--black);
            background: var(--white);
            outline: none;
            transition: all 0.2s;
        }

        .field input:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 4px rgba(52,104,192,0.1);
        }

        .field-hint { font-size: 0.7rem; color: var(--slate); margin-top: 4px; }

        .strength-bar { height: 3px; background: var(--border); border-radius: 2px; margin-top: 5px; overflow: hidden; }
        .strength-fill { height: 100%; width: 0; border-radius: 2px; transition: all 0.3s; }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.22s;
        }

        .btn-register:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 8px 22px rgba(26,58,107,0.25); }

        .alert {
            padding: 12px 15px;
            border-radius: 9px;
            font-size: 0.84rem;
            margin-bottom: 20px;
            border-left: 3px solid;
        }

        .error   { background: #FFF5F5; color: #C53030; border-color: #E53E3E; }
        .success { background: #F0FFF4; color: #276749; border-color: #38A169; }

        .login-note {
            text-align: center;
            margin-top: 22px;
            font-size: 0.82rem;
            color: var(--slate);
        }

        .login-note a { color: var(--blue-mid); font-weight: 600; text-decoration: none; }
        .login-note a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="reg-wrap">
        <div class="reg-header">
            <div class="uni-tag">Aguilar University</div>
            <h1>Student Registration</h1>
            <p>Create your academic portal account to get started.</p>
        </div>

        <div class="reg-body">
            <?php if(isset($_SESSION['msg'])): ?>
            <div class="alert <?= htmlspecialchars($_SESSION['msg_type']) ?>">
                <?= htmlspecialchars($_SESSION['msg']); unset($_SESSION['msg'], $_SESSION['msg_type']); ?>
            </div>
            <?php endif; ?>

            <div class="notice-box">
                <span>ℹ</span>
                <span>After registration, your account requires <strong>administrator approval</strong> before you can access the portal.</span>
            </div>

            <form action="process_register.php" method="POST" id="regForm" novalidate>
                <div class="sec-break"><span class="lbl">Personal Information</span></div>

                <div class="field">
                    <label>Full Name</label>
                    <input type="text" name="fullname" placeholder="e.g. Axel Aguilar" required>
                </div>

                <div class="form-row">
                    <div class="field">
                        <label>Username</label>
                        <input type="text" name="username" placeholder="4–16 characters" maxlength="16" required>
                    </div>
                    <div class="field">
                        <label>Phone Number</label>
                        <input type="text" name="phonenumber" id="phoneInput" placeholder="09XXXXXXXXX" minlength="11" maxlength="11" required>
                    </div>
                </div>

                <div class="field">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="aguilar@gmail.com" required>
                </div>

                <div class="sec-break"><span class="lbl">Security</span></div>

                <div class="form-row">
                    <div class="field">
                        <label>Password</label>
                        <input type="password" name="password" id="pwField" placeholder="8–16 characters" maxlength="16" required>
                        <div class="strength-bar"><div class="strength-fill" id="sFill"></div></div>
                        <div class="field-hint" id="sText">—</div>
                    </div>
                    <div class="field">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" id="cfField" placeholder="Repeat password" maxlength="16" required>
                        <div class="field-hint" id="mText">&nbsp;</div>
                    </div>
                </div>

                <button type="submit" class="btn-register" id="regBtn">Create Account →</button>
            </form>

            <div class="login-note">Already registered? <a href="login.php">Sign in here</a></div>
        </div>
    </div>

    <script>
        document.getElementById('phoneInput').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g,'').slice(0,11);
        });

        const pw = document.getElementById('pwField');
        const cf = document.getElementById('cfField');

        pw.addEventListener('input', function() {
            const v = this.value;
            let s = 0;
            if (v.length >= 8)   s++;
            if (/[A-Z]/.test(v)) s++;
            if (/[a-z]/.test(v)) s++;
            if (/\d/.test(v))    s++;
            if (/[\W_]/.test(v)) s++;
            const c = ['#ef4444','#f97316','#eab308','#22c55e','#16a34a'];
            const l = ['Very Weak','Weak','Fair','Good','Strong'];
            document.getElementById('sFill').style.width = (s/5*100)+'%';
            document.getElementById('sFill').style.background = c[s-1]||'var(--border)';
            document.getElementById('sText').textContent = v.length ? l[s-1]||'' : '—';
            document.getElementById('sText').style.color = c[s-1]||'var(--slate)';
            checkMatch();
        });

        function checkMatch() {
            if (!cf.value) { document.getElementById('mText').textContent = '\u00a0'; return; }
            const ok = pw.value === cf.value;
            document.getElementById('mText').textContent = ok ? '✓ Match' : '✗ No match';
            document.getElementById('mText').style.color = ok ? '#22c55e' : '#ef4444';
        }

        cf.addEventListener('input', checkMatch);

        document.getElementById('regForm').addEventListener('submit', function(e) {
            if (pw.value !== cf.value) { e.preventDefault(); alert('Passwords do not match.'); return; }
            const b = document.getElementById('regBtn');
            b.textContent = 'Creating account…';
            b.disabled = true;
        });
    </script>
</body>
</html>