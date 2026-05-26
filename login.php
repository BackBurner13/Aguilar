<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Aguilar University Portal</title>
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
            --black-mid:   #1A1D24;
            --charcoal:    #2C3140;
            --slate:       #556070;
            --mist:        #E4E8F0;
            --border:      #D0D8E8;
            --white:       #FFFFFF;
            --off-white:   #F8FAFD;
        }
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--black);
            position: relative;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse at 20% 50%, rgba(26,58,107,0.5) 0%, transparent 60%);
            pointer-events: none;
        }

        /* Top accent strip */
        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue), var(--yellow), var(--blue));
        }

        /* Grid overlay */
        .grid-bg {
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(245,197,24,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(245,197,24,0.03) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        .login-card {
            display: flex;
            width: 880px;
            max-width: 96vw;
            min-height: 540px;
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            z-index: 2;
            box-shadow: 0 32px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(245,197,24,0.1);
            animation: rise 0.5s cubic-bezier(0.22,1,0.36,1) both;
        }

        @keyframes rise {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ── LEFT PANEL ── */
        .lp-left {
            width: 40%;
            background: var(--black-mid);
            padding: 48px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            border-right: 1px solid rgba(245,197,24,0.12);
        }

        .lp-left::before {
            content: '';
            position: absolute;
            inset: 0;
            background: repeating-linear-gradient(
                -55deg, transparent, transparent 28px,
                rgba(245,197,24,0.015) 28px, rgba(245,197,24,0.015) 29px
            );
        }

        /* Yellow top accent line */
        .lp-left::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: var(--yellow);
        }

        .lp-brand { position: relative; z-index: 1; }

        .lp-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
        }

        .lp-logo-badge {
            width: 40px; height: 40px;
            background: var(--yellow);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 4px 14px rgba(245,197,24,0.35);
        }

        .lp-logo-badge svg { width: 18px; height: 18px; fill: none; stroke: var(--black); stroke-width: 2; stroke-linecap: round; }

        .lp-logo-text .abbr { font-family: 'Playfair Display', serif; font-size: 0.95rem; font-weight: 700; color: var(--yellow); letter-spacing: 3px; }
        .lp-logo-text .sub  { font-size: 0.6rem; color: rgba(255,255,255,0.25); letter-spacing: 1.5px; text-transform: uppercase; margin-top: 1px; }

        .lp-heading {
            font-family: 'Playfair Display', serif;
            font-size: 2rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .lp-heading em { font-style: italic; color: var(--yellow-light); }

        .lp-desc { font-size: 0.82rem; color: rgba(255,255,255,0.32); line-height: 1.7; }

        .lp-bottom { position: relative; z-index: 1; }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            font-size: 0.78rem;
            color: rgba(255,255,255,0.28);
            text-decoration: none;
            transition: color 0.2s;
        }

        .back-link:hover { color: var(--yellow); }
        .back-link svg { width: 12px; height: 12px; stroke: currentColor; fill: none; stroke-width: 2; stroke-linecap: round; }

        /* ── RIGHT PANEL ── */
        .lp-right {
            flex: 1;
            padding: 52px 48px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--off-white);
        }

        .lp-right h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.9rem;
            font-weight: 700;
            color: var(--black);
            margin-bottom: 4px;
        }

        .lp-right .tagline { font-size: 0.84rem; color: var(--slate); margin-bottom: 34px; }

        .field { margin-bottom: 18px; }

        .field label {
            display: block;
            font-size: 0.67rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--black);
            margin-bottom: 7px;
        }

        .field-inner { position: relative; }

        .field-inner .icon {
            position: absolute;
            left: 13px; top: 50%;
            transform: translateY(-50%);
            width: 15px; height: 15px;
            stroke: var(--slate);
            fill: none; stroke-width: 1.8; stroke-linecap: round;
            pointer-events: none;
        }

        .field input {
            width: 100%;
            padding: 13px 14px 13px 40px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 0.9rem;
            color: var(--black);
            background: var(--white);
            outline: none;
            transition: all 0.2s;
        }

        .field input:focus {
            border-color: var(--blue-light);
            box-shadow: 0 0 0 4px rgba(52,104,192,0.1);
        }

        .btn-signin {
            width: 100%;
            padding: 14px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            cursor: pointer;
            margin-top: 10px;
            transition: all 0.22s;
            position: relative;
            overflow: hidden;
        }

        .btn-signin::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(245,197,24,0.15), transparent);
            transform: translateX(-100%);
            transition: transform 0.45s;
        }

        .btn-signin:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 8px 24px rgba(26,58,107,0.3); }
        .btn-signin:hover::after { transform: translateX(100%); }

        .error-msg {
            background: #FFF5F5;
            border: 1px solid #FED7D7;
            border-left: 3px solid #E53E3E;
            padding: 12px 14px;
            border-radius: 8px;
            font-size: 0.83rem;
            color: #C53030;
            margin-bottom: 20px;
        }

        .register-note {
            text-align: center;
            margin-top: 24px;
            font-size: 0.82rem;
            color: var(--slate);
        }

        .register-note a { color: var(--blue-mid); font-weight: 600; text-decoration: none; }
        .register-note a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="grid-bg"></div>

    <div class="login-card">
        <div class="lp-left">
            <div class="lp-brand">
                <div class="lp-logo">
                    <div class="lp-logo-badge">
                        <svg viewBox="0 0 18 18">
                            <polygon points="9,2 17,6 17,13 9,17 1,13 1,6"/>
                            <path d="M6 9l2.5 2.5L13 7"/>
                        </svg>
                    </div>
                    <div class="lp-logo-text">
                        <div class="abbr">AGU</div>
                        <div class="sub">Aguilar University</div>
                    </div>
                </div>
                <div class="lp-heading">
                    Portal<br><em>Sign In.</em>
                </div>
                <p class="lp-desc">
                    Access your personalized academic dashboard. Manage courses, view grades, and stay connected with university resources.
                </p>
            </div>
            <div class="lp-bottom">
                <a href="index.php" class="back-link">
                    <svg viewBox="0 0 12 12"><path d="M8 10L3 6 8 2"/></svg>
                    Back to Home
                </a>
            </div>
        </div>

        <div class="lp-right">
            <h2>Welcome Back</h2>
            <p class="tagline">Enter your credentials to continue to your dashboard.</p>

            <?php if(isset($_SESSION['login_error'])): ?>
            <div class="error-msg">
                <?php echo htmlspecialchars($_SESSION['login_error']); unset($_SESSION['login_error']); ?>
            </div>
            <?php endif; ?>

            <form action="process_login.php" method="POST" id="loginForm">
                <div class="field">
                    <label>Username</label>
                    <div class="field-inner">
                        <svg class="icon" viewBox="0 0 15 15"><circle cx="7.5" cy="5" r="3"/><path d="M2 14c0-3 2.5-5.5 5.5-5.5S13 11 13 14"/></svg>
                        <input type="text" name="username" placeholder="Enter your username" required autocomplete="username">
                    </div>
                </div>
                <div class="field">
                    <label>Password</label>
                    <div class="field-inner">
                        <svg class="icon" viewBox="0 0 15 15"><rect x="3" y="6.5" width="9" height="7" rx="1.5"/><path d="M5 6.5V5a2.5 2.5 0 015 0v1.5"/></svg>
                        <input type="password" name="password" placeholder="Enter your password" required autocomplete="current-password">
                    </div>
                </div>
                <button type="submit" class="btn-signin" id="loginBtn">Sign In to Portal</button>
            </form>

            <div class="register-note">
                New student? <a href="register.php">Create an account</a>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function() {
            const btn = document.getElementById('loginBtn');
            btn.textContent = 'Signing in…';
            btn.disabled = true;
            btn.style.opacity = '0.75';
        });
    </script>
</body>
</html>