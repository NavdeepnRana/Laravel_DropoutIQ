<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - DropoutIQ</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #719b78; /* Muted Green */
            --surface: #ffffff;
            --surface-border: #e2e8f0;
            --primary: #719b78;
            --primary-dark: #5d8263;
            --danger: #ef4444;
            --text: #1e293b;
            --text-muted: #64748b;
        }
        body { font-family: 'Poppins', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem; position: relative; overflow: hidden; }

        /* Remove background decorative elements for clean look */
        
        .auth-card { width: 100%; max-width: 480px; background: var(--surface); border: 1px solid var(--surface-border); border-radius: 24px; padding: 3rem; box-shadow: 0 20px 40px rgba(0,0,0,0.1); position: relative; }
        .auth-header { text-align: center; margin-bottom: 2.5rem; }
        .logo { display: inline-flex; align-items: center; gap: .75rem; font-weight: 700; font-size: 1.8rem; color: var(--text); margin-bottom: 1.5rem; text-decoration: none; }
        .logo i { color: var(--primary); font-size: 2rem; }
        .auth-header h1 { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; color: var(--text); }
        .auth-header p { color: var(--text-muted); font-weight: 400; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label { display: block; font-weight: 600; margin-bottom: 0.5rem; font-size: 0.95rem; color: var(--text); }
        .form-group input { width: 100%; padding: 1rem 1.25rem; background: #f8fafc; border: 1px solid var(--surface-border); border-radius: 12px; color: var(--text); font-family: inherit; font-size: 1rem; font-weight: 400; transition: all .2s; outline: none; }
        .form-group input:focus { background: #ffffff; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(113, 155, 120, 0.15); }
        .form-group input::placeholder { color: #94a3b8; }

        .error-box { background: rgba(239, 68, 68, 0.1); border: 1px solid rgba(239, 68, 68, 0.3); border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; display: none; }
        .error-box.show { display: block; }
        .error-box p { color: var(--danger); font-size: 0.9rem; font-weight: 500; display: flex; align-items: center; gap: 0.5rem; margin: 0; }

        .btn-submit { width: 100%; padding: 1rem; background: var(--primary); color: white; border: none; border-radius: 50px; font-size: 1.05rem; font-weight: 600; font-family: inherit; cursor: pointer; transition: all .3s; display: flex; align-items: center; justify-content: center; gap: 0.75rem; box-shadow: 0 4px 14px rgba(113, 155, 120, 0.3); }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(113, 155, 120, 0.4); background: var(--primary-dark); }
        .btn-submit:active { transform: translateY(0); box-shadow: none; }
        .btn-submit:disabled { opacity: 0.7; cursor: not-allowed; }

        .spinner { display: none; width: 20px; height: 20px; border: 3px solid rgba(255,255,255,0.3); border-top-color: #fff; border-radius: 50%; animation: spin 0.8s linear infinite; }
        .btn-submit.loading .spinner { display: block; }
        .btn-submit.loading .btn-text { display: none; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .auth-footer { text-align: center; margin-top: 2rem; font-weight: 500; color: var(--text-muted); }
        .auth-footer a { color: var(--primary); font-weight: 600; text-decoration: none; transition: color .2s; }
        .auth-footer a:hover { text-decoration: underline; }

        .back-home { position: absolute; top: -40px; left: 0; color: rgba(255,255,255,0.8); font-weight: 500; text-decoration: none; display: flex; align-items: center; gap: 0.5rem; transition: color 0.2s; }
        .back-home:hover { color: #ffffff; }
    </style>
</head>
<body>

<div class="auth-card">
    <a href="/" class="back-home"><i class="bi bi-arrow-left"></i> Back to Home</a>
    <div class="auth-header">
        <a href="/" class="logo"><i class="bi bi-mortarboard-fill"></i><span>DropoutIQ</span></a>
        <h1>Welcome Back</h1>
        <p>Login to your account to continue</p>
    </div>

    <div class="error-box" id="errorBox"></div>

    <form onsubmit="event.preventDefault(); login(event);">
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" placeholder="name@school.com" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn-submit" id="submitBtn">
            <span class="btn-text">Sign In</span>
            <div class="spinner"></div>
        </button>
    </form>

    <div class="auth-footer">
        Don't have an account? <a href="/register">Register</a>
    </div>
</div>

<script>
async function login(e) {
    e.preventDefault();
    const btn = document.getElementById('submitBtn');
    const errorBox = document.getElementById('errorBox');
    errorBox.classList.remove('show');
    btn.classList.add('loading');
    btn.disabled = true;

    try {
        const r = await fetch('/api/login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });
        const j = await r.json();

        if (!r.ok) {
            let msgs = [];
            if (j.errors) {
                Object.values(j.errors).forEach(arr => arr.forEach(m => msgs.push(m)));
            } else if (j.message) {
                msgs.push(j.message);
            } else {
                msgs.push('Login failed. Please try again.');
            }
            errorBox.innerHTML = msgs.map(m => `<p><i class="bi bi-exclamation-circle"></i> ${m}</p>`).join('');
            errorBox.classList.add('show');
            return;
        }

        localStorage.setItem('token', j.data.token);
        localStorage.setItem('user', JSON.stringify(j.data.user));
        location.href = j.data.role === 'admin' ? '/admin/dashboard' : '/teacher/dashboard';
    } catch (err) {
        errorBox.innerHTML = '<p><i class="bi bi-exclamation-circle"></i> Network error. Please try again.</p>';
        errorBox.classList.add('show');
    } finally {
        btn.classList.remove('loading');
        btn.disabled = false;
    }
}
</script>
</body>
</html>
