<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification — Aguilar University</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400;1,700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --blue:        #1A3A6B;
            --blue-mid:    #2251A3;
            --blue-light:  #3468C0;
            --blue-pale:   #E8F0FC;
            --yellow:      #F5C518;
            --yellow-light:#FFD740;
            --yellow-pale: #FFFBE8;
            --yellow-dark: #C9A000;
            --black:       #0D0F14;
            --black-mid:   #1A1D24;
            --slate:       #556070;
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
            padding: 20px;
            position: relative;
        }

        body::after {
            content: '';
            position: fixed;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--blue), var(--yellow), var(--blue));
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background: radial-gradient(ellipse at 50% 40%, rgba(26,58,107,0.4) 0%, transparent 65%);
            pointer-events: none;
        }

        .card {
            background: var(--white);
            width: 420px;
            max-width: 95vw;
            border-radius: 20px;
            box-shadow: 0 32px 80px rgba(0,0,0,0.55), 0 0 0 1px rgba(245,197,24,0.08);
            overflow: hidden;
            animation: pop 0.5s cubic-bezier(0.22,1,0.36,1) both;
            position: relative;
            z-index: 2;
        }

        @keyframes pop {
            from { opacity: 0; transform: translateY(20px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        .card-header {
            background: var(--black-mid);
            padding: 44px 40px 36px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 3px solid var(--yellow);
        }

        .card-header::before {
            content: '';
            position: absolute;
            top: -60px; left: 50%;
            transform: translateX(-50%);
            width: 240px; height: 240px;
            border: 1px solid rgba(245,197,24,0.06);
            border-radius: 50%;
        }

        .otp-icon {
            width: 70px; height: 70px;
            background: rgba(26,58,107,0.25);
            border: 1px solid rgba(52,104,192,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
            z-index: 1;
            animation: pulse 2s ease infinite;
        }

        @keyframes pulse {
            0%, 100% { box-shadow: 0 0 0 0 rgba(52,104,192,0.3); }
            50% { box-shadow: 0 0 0 12px rgba(52,104,192,0); }
        }

        .otp-icon svg { width: 30px; height: 30px; stroke: var(--yellow); fill: none; stroke-width: 1.8; stroke-linecap: round; }

        .card-header .uni {
            font-size: 0.62rem;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: rgba(245,197,24,0.5);
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
        }

        .card-header h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.7rem;
            font-weight: 700;
            color: var(--white);
            position: relative;
            z-index: 1;
        }

        .card-body { padding: 36px 40px 40px; background: var(--off-white); }

        .card-body p {
            font-size: 0.85rem;
            color: var(--slate);
            text-align: center;
            line-height: 1.65;
            margin-bottom: 28px;
        }

        .field label {
            display: block;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--black);
            margin-bottom: 12px;
            text-align: center;
        }

        .otp-boxes { display: flex; gap: 10px; justify-content: center; margin-bottom: 28px; }

        .otp-box {
            width: 52px; height: 62px;
            border: 2px solid var(--border);
            border-radius: 12px;
            text-align: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            color: var(--black);
            background: var(--white);
            outline: none;
            transition: all 0.2s;
            caret-color: var(--blue-light);
        }

        .otp-box:focus { border-color: var(--blue-light); box-shadow: 0 0 0 4px rgba(52,104,192,0.1); transform: translateY(-2px); }
        .otp-box.filled { border-color: var(--yellow-dark); background: var(--yellow-pale); }

        .otp-hidden { display: none; }

        .btn-verify {
            width: 100%;
            padding: 14px;
            background: var(--blue);
            color: var(--white);
            border: none;
            border-radius: 10px;
            font-family: 'Inter', sans-serif;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            cursor: pointer;
            transition: all 0.22s;
        }

        .btn-verify:hover { background: var(--blue-light); transform: translateY(-1px); box-shadow: 0 8px 22px rgba(26,58,107,0.3); }

        .error-box {
            background: #FFF5F5;
            border: 1px solid rgba(222,26,26,0.2);
            border-left: 3px solid #E53E3E;
            padding: 12px 15px;
            border-radius: 8px;
            font-size: 0.84rem;
            color: #C53030;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="card-header">
            <div class="otp-icon">
                <svg viewBox="0 0 30 30">
                    <path d="M24 13H6a2 2 0 00-2 2v9a2 2 0 002 2h18a2 2 0 002-2v-9a2 2 0 00-2-2z"/>
                    <path d="M19 13V9a4 4 0 00-8 0v4"/>
                    <circle cx="15" cy="19" r="1.5" fill="#F5C518" stroke="none"/>
                </svg>
            </div>
            <div class="uni">Aguilar University</div>
            <h2>Verify Identity</h2>
        </div>

        <div class="card-body">
            <p>A 6-digit code was sent to your registered email. Enter it below to continue.</p>

            <?php if(isset($_SESSION['otp_error'])): ?>
            <div class="error-box">
                ⚠ <?php echo htmlspecialchars($_SESSION['otp_error']); unset($_SESSION['otp_error']); ?>
            </div>
            <?php endif; ?>

            <form action="otp_verification_process.php" method="POST" id="otpForm">
                <div class="field">
                    <label>6-Digit Verification Code</label>
                    <div class="otp-boxes">
                        <input class="otp-box" type="text" maxlength="1" data-idx="0">
                        <input class="otp-box" type="text" maxlength="1" data-idx="1">
                        <input class="otp-box" type="text" maxlength="1" data-idx="2">
                        <input class="otp-box" type="text" maxlength="1" data-idx="3">
                        <input class="otp-box" type="text" maxlength="1" data-idx="4">
                        <input class="otp-box" type="text" maxlength="1" data-idx="5">
                    </div>
                    <input class="otp-hidden" type="text" name="otp" id="otpHidden" required>
                </div>
                <button type="submit" class="btn-verify" id="verifyBtn">Verify &amp; Continue</button>
            </form>
        </div>
    </div>

    <script>
        const boxes = document.querySelectorAll('.otp-box');
        const hidden = document.getElementById('otpHidden');

        boxes.forEach((box, i) => {
            box.addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '');
                if (this.value && i < boxes.length - 1) boxes[i + 1].focus();
                this.classList.toggle('filled', !!this.value);
                updateHidden();
            });
            box.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && i > 0) {
                    boxes[i - 1].focus();
                    boxes[i - 1].classList.remove('filled');
                }
            });
            box.addEventListener('paste', function(e) {
                const paste = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                paste.split('').forEach((char, j) => {
                    if (boxes[j]) { boxes[j].value = char; boxes[j].classList.add('filled'); }
                });
                updateHidden();
                e.preventDefault();
            });
        });

        function updateHidden() {
            hidden.value = Array.from(boxes).map(b => b.value).join('');
        }

        document.getElementById('otpForm').addEventListener('submit', function() {
            updateHidden();
            const btn = document.getElementById('verifyBtn');
            btn.textContent = 'Verifying…';
            btn.disabled = true;
        });

        boxes[0].focus();
    </script>
</body>
</html>