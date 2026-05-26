<?php $university_name = "AGUILAR UNIVERSITY"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aguilar University — Academic Portal</title>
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
            background: var(--black);
            overflow-x: hidden;
        }

        /* ── LAYOUT ── */
        .page-wrap { display: flex; min-height: 100vh; }

        /* ── LEFT PANEL ── */
        .left-panel {
            width: 52%;
            background: var(--black);
            display: flex;
            flex-direction: column;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 60%, rgba(26,58,107,0.6) 0%, transparent 70%);
        }

        /* Hex pattern */
        .hex-bg {
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(60deg, rgba(245,197,24,0.025) 0px, rgba(245,197,24,0.025) 1px, transparent 1px, transparent 40px),
                repeating-linear-gradient(-60deg, rgba(245,197,24,0.025) 0px, rgba(245,197,24,0.025) 1px, transparent 1px, transparent 40px),
                repeating-linear-gradient(0deg, rgba(245,197,24,0.015) 0px, rgba(245,197,24,0.015) 1px, transparent 1px, transparent 40px);
        }

        /* Glowing orb */
        .orb {
            position: absolute;
            width: 500px; height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(34,81,163,0.35) 0%, transparent 70%);
            bottom: -100px; left: -100px;
            pointer-events: none;
        }

        .left-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 52px 64px;
            position: relative;
            z-index: 2;
        }

        /* Brand mark */
        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand-emblem {
            width: 52px; height: 52px;
            background: var(--yellow);
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 24px rgba(245,197,24,0.35);
            position: relative;
        }

        .brand-emblem svg { width: 26px; height: 26px; fill: none; stroke: var(--black); stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .brand-text .abbr {
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--yellow);
            letter-spacing: 4px;
        }

        .brand-text .name {
            font-size: 0.6rem;
            font-weight: 500;
            color: rgba(255,255,255,0.3);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 1px;
        }

        /* Hero */
        .hero { max-width: 500px; }

        .hero-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.68rem;
            font-weight: 600;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--yellow);
            margin-bottom: 20px;
        }

        .hero-label::before {
            content: '';
            display: block;
            width: 32px; height: 1px;
            background: var(--yellow);
        }

        .hero-title {
            font-family: 'Playfair Display', serif;
            font-size: 4rem;
            font-weight: 700;
            color: var(--white);
            line-height: 1.06;
            margin-bottom: 24px;
        }

        .hero-title em { font-style: italic; color: var(--yellow-light); }

        .hero-desc {
            font-size: 0.9rem;
            color: rgba(255,255,255,0.4);
            line-height: 1.8;
        }

        /* Bottom stats */
        .left-bottom {
            display: flex;
            align-items: center;
            gap: 0;
        }

        .bottom-stat {
            padding: 0 28px 0 0;
            margin-right: 28px;
            border-right: 1px solid rgba(245,197,24,0.15);
        }

        .bottom-stat:last-child { border-right: none; }

        .bottom-stat .num {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--yellow);
            line-height: 1;
        }

        .bottom-stat .lbl {
            font-size: 0.6rem;
            font-weight: 600;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            color: rgba(255,255,255,0.22);
            margin-top: 3px;
        }

        /* ── RIGHT PANEL ── */
        .right-panel {
            width: 48%;
            background: var(--off-white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px 56px;
            position: relative;
        }

        /* Blue accent edge */
        .right-panel::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 3px;
            background: linear-gradient(180deg, var(--yellow) 0%, var(--blue-light) 50%, transparent 100%);
        }

        /* Corner badge */
        .corner-badge {
            position: absolute;
            top: 28px; right: 36px;
            display: flex;
            align-items: center;
            gap: 7px;
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 7px 16px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--blue);
            box-shadow: 0 2px 8px rgba(26,58,107,0.08);
        }

        .badge-dot {
            width: 6px; height: 6px;
            background: #22c55e;
            border-radius: 50%;
            animation: blink 2s ease infinite;
        }

        @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.3} }

        .action-wrap { width: 100%; max-width: 400px; }

        .action-head { margin-bottom: 36px; }

        .action-head .welcome {
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            color: var(--blue-light);
            margin-bottom: 10px;
        }

        .action-head h2 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            font-weight: 700;
            color: var(--black);
            line-height: 1.15;
            margin-bottom: 10px;
        }

        .action-head p {
            font-size: 0.84rem;
            color: var(--slate);
            line-height: 1.6;
        }

        .action-btns { display: flex; flex-direction: column; gap: 14px; }

        .portal-btn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-radius: 12px;
            text-decoration: none;
            transition: all 0.22s;
            position: relative;
            overflow: hidden;
        }

        .btn-left {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .btn-icon {
            width: 42px; height: 42px;
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
        }

        .btn-icon svg { width: 20px; height: 20px; fill: none; stroke-width: 2; stroke-linecap: round; stroke-linejoin: round; }

        .btn-label { font-size: 0.92rem; font-weight: 600; display: block; }
        .btn-sub   { font-size: 0.74rem; margin-top: 1px; display: block; }
        .btn-arrow { font-size: 1.1rem; transition: transform 0.2s; flex-shrink: 0; }
        .portal-btn:hover .btn-arrow { transform: translateX(5px); }

        .btn-primary {
            background: var(--blue);
            color: var(--white);
            border: 1px solid var(--blue);
        }

        .btn-primary .btn-icon { background: rgba(255,255,255,0.1); }
        .btn-primary .btn-icon svg { stroke: white; }
        .btn-primary .btn-sub { color: rgba(255,255,255,0.5); }
        .btn-primary:hover { background: var(--blue-light); transform: translateY(-2px); box-shadow: 0 12px 32px rgba(26,58,107,0.3); }

        .btn-secondary {
            background: var(--white);
            color: var(--black);
            border: 1.5px solid var(--border);
        }

        .btn-secondary .btn-icon { background: var(--yellow-pale); }
        .btn-secondary .btn-icon svg { stroke: var(--yellow-dark); }
        .btn-secondary .btn-sub { color: var(--slate); }
        .btn-secondary:hover { border-color: var(--yellow); background: var(--yellow-pale); transform: translateY(-2px); box-shadow: 0 12px 32px rgba(245,197,24,0.15); }

        .divider {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 4px 0;
        }

        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .divider span { font-size: 0.72rem; color: var(--slate); }

        .action-footer {
            text-align: center;
            margin-top: 36px;
            font-size: 0.72rem;
            color: var(--mist);
            letter-spacing: 0.3px;
        }
    </style>
</head>
<body>
    <div class="page-wrap">
        <!-- LEFT -->
        <div class="left-panel">
            <div class="hex-bg"></div>
            <div class="orb"></div>
            <div class="left-content">
                <div class="brand">
                    <div class="brand-emblem">
                        <svg viewBox="0 0 26 26">
                            <polygon points="13,2 24,8 24,18 13,24 2,18 2,8"/>
                            <path d="M9 13l3 3 5-6"/>
                        </svg>
                    </div>
                    <div class="brand-text">
                        <div class="abbr">AGU</div>
                        <div class="name">Aguilar University Portal</div>
                    </div>
                </div>

                <div class="hero">
                    <div class="hero-label">Official Academic Portal</div>
                    <h1 class="hero-title">
                        Aguilar<br>
                        <em>University</em><br>
                        Portal
                    </h1>
                    <p class="hero-desc">
                        Your gateway to academic excellence. Manage courses, access grades, upload materials, and connect with your university community through a unified platform.
                    </p>
                </div>

                <div class="left-bottom">
                    <div class="bottom-stat">
                        <div class="num">EST.</div>
                        <div class="lbl">Founded</div>
                    </div>
                    <div class="bottom-stat">
                        <div class="num">A.Y. <?php echo date("Y"); ?></div>
                        <div class="lbl">Academic Year</div>
                    </div>
                    <div class="bottom-stat">
                        <div class="num">SEC.</div>
                        <div class="lbl">Secured Portal</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- RIGHT -->
        <div class="right-panel">
            <div class="corner-badge">
                <div class="badge-dot"></div>
                Secure Connection
            </div>

            <div class="action-wrap">
                <div class="action-head">
                    <div class="welcome">Welcome</div>
                    <h2>Enter the<br>Portal</h2>
                    <p>Sign in to access your personalized academic workspace, or create a new student account to get started.</p>
                </div>

                <div class="action-btns">
                    <a href="login.php" class="portal-btn btn-primary">
                        <div class="btn-left">
                            <div class="btn-icon">
                                <svg stroke="white" viewBox="0 0 20 20"><circle cx="10" cy="7" r="4"/><path d="M2.5 19c0-4 3.4-7.5 7.5-7.5s7.5 3.5 7.5 7.5"/></svg>
                            </div>
                            <div>
                                <span class="btn-label">Sign In to Portal</span>
                                <span class="btn-sub">Access your dashboard</span>
                            </div>
                        </div>
                        <span class="btn-arrow">→</span>
                    </a>

                    <div class="divider"><span>or</span></div>

                    <a href="register.php" class="portal-btn btn-secondary">
                        <div class="btn-left">
                            <div class="btn-icon">
                                <svg viewBox="0 0 20 20"><path d="M10 4v12M4 10h12"/></svg>
                            </div>
                            <div>
                                <span class="btn-label">Student Registration</span>
                                <span class="btn-sub">Create a new account</span>
                            </div>
                        </div>
                        <span class="btn-arrow" style="color:var(--yellow-dark);">→</span>
                    </a>
                </div>
            </div>

            <div class="action-footer">
                &copy; <?php echo date("Y"); ?> Aguilar University. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>