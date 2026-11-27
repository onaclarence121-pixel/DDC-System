<?php
// If already logged in, skip the login page
session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);
session_start();
$homes = [
    'admin'       => 'admin-dashboard.php',
    'accountant'  => 'accountant.php',
    'engineer'    => 'engineer.php',
    'procurement' => 'Procurement.php',
    'executive'   => 'executives.php',
];
if (!empty($_SESSION['user_id']) && isset($homes[$_SESSION['role'] ?? ''])) {
    header('Location: ' . $homes[$_SESSION['role']]);
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>DDC Portal – Login</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js"></script>
<style>
  :root {
    --yellow:      #F5C200;
    --orange:      #E07B00;
    --green-dark:  #1B4D1E;
    --green-mid:   #2A6B2F;
    --green-light: #3D8C44;
    --card:        #FFFFFF;
    --border:      #C8DBC9;
    --border-dark: #9EBF9F;
    --text:        #1A2E1C;
    --text-mid:    #3D5E40;
    --muted:       #6B8E6E;
    --input-bg:    #F9FBF9;
    --shadow:      rgba(0,0,0,0.35);
  }
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
  html, body { height: 100%; }
  body {
    font-family: 'Source Sans 3', sans-serif;
    min-height: 100%; display: flex; flex-direction: column;
    background-image: url('DDC-BG.png');
    background-size: cover; background-position: center;
    background-attachment: fixed; background-color: #16401a;
    color: var(--text);
    overflow-x: hidden; position: relative;
    padding-top: env(safe-area-inset-top, 0px);
    padding-bottom: env(safe-area-inset-bottom, 0px);
  }
  body::before {
    content: ''; position: fixed; inset: 0;
    background: rgba(27,77,30,0.72); pointer-events: none; z-index: 0;
  }
  body::after {
    content: ''; position: fixed; inset: 0;
    background: radial-gradient(ellipse at center, transparent 40%, rgba(0,0,0,0.45) 100%);
    pointer-events: none; z-index: 0;
  }
  .accent-stripe {
    position: fixed; left: 0; top: 0; width: 6px; height: 100%;
    background: linear-gradient(to bottom, var(--yellow), var(--green-mid), var(--yellow));
    z-index: 5;
  }
  nav {
    position: relative; z-index: 10;
    display: flex; align-items: center; justify-content: space-between;
    padding: 0 40px; height: 62px;
    background: rgba(15,35,16,0.9);
    border-bottom: 3px solid var(--yellow);
    box-shadow: 0 2px 20px rgba(0,0,0,0.4); backdrop-filter: blur(6px);
  }
  .nav-brand {
    display: flex; align-items: center; gap: 10px;
    font-family: 'Poppins', sans-serif; font-size: 1.15rem;
    font-weight: 700; color: var(--yellow);
    letter-spacing: 2px; text-transform: uppercase;
  }
  .nav-logo {
    width: 36px; height: 36px; border-radius: 8px;
    object-fit: cover; border: 2px solid var(--yellow); background: #fff;
  }
  .nav-links { display: flex; align-items: center; gap: 24px; list-style: none; }
  .nav-links a {
    color: rgba(255,255,255,0.75); text-decoration: none;
    font-size: 0.75rem; font-weight: 600; letter-spacing: 1.2px;
    text-transform: uppercase; transition: color 0.2s;
  }
  .nav-links a:hover { color: var(--yellow); }
  .main {
    flex: 1; position: relative; z-index: 1;
    display: flex; align-items: center; justify-content: center;
    padding: 60px 20px;
  }
  .login-card {
    width: 100%; max-width: 450px;
    background: var(--card);
    border: 1px solid var(--border); border-top: 5px solid var(--yellow);
    border-radius: 26px; padding: 48px 44px 44px; position: relative;
    box-shadow: 0 4px 6px var(--shadow), 0 20px 60px rgba(27,77,30,0.1);
    animation: slideUp 0.5s cubic-bezier(0.22,1,0.36,1) both;
  }
  @keyframes slideUp {
    from { opacity: 0; transform: translateY(28px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .logo-area {
    display: flex; flex-direction: column; align-items: center;
    margin-bottom: 36px; gap: 12px;
  }
  .logo-badge {
    width: 84px; height: 84px; border-radius: 22px; object-fit: contain;
    border: 3px solid var(--yellow); padding: 4px; background: #fff;
    box-shadow: 0 4px 16px rgba(245,194,0,0.25);
  }
  .portal-title {
    font-family: 'Poppins', sans-serif; font-size: 1.85rem; font-weight: 700;
    color: var(--green-dark); letter-spacing: 3px; text-transform: uppercase;
  }
  .portal-sub {
    font-size: 0.73rem; color: var(--muted); letter-spacing: 2px;
    text-transform: uppercase; margin-top: -6px;
  }
  .divider {
    width: 100%; height: 1px;
    background: linear-gradient(to right, transparent, var(--border-dark), transparent);
    margin-bottom: 28px;
  }
  .error-banner {
    background: #FFEBEE; border: 1.5px solid #EF9A9A;
    border-left: 4px solid #C62828; border-radius: 10px;
    padding: 10px 14px; margin-bottom: 18px;
    font-size: 0.83rem; color: #B71C1C; font-weight: 600;
    display: flex; align-items: center; gap: 8px;
    animation: fadeIn 0.3s ease both;
  }
  @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
  .form-group { position: relative; margin-bottom: 14px; }
  .form-group label {
    display: block; font-size: 0.72rem; font-weight: 600;
    letter-spacing: 1.5px; text-transform: uppercase;
    color: var(--text-mid); margin-bottom: 5px;
  }
  .input-wrap { position: relative; }
  .input-icon {
    position: absolute; left: 13px; top: 50%; transform: translateY(-50%);
    color: var(--muted); font-size: 0.95rem; pointer-events: none;
  }
  .form-input {
    width: 100%; padding: 12px 40px 12px 40px;
    background: var(--input-bg);
    border: 1.5px solid var(--border);
    border-left: 3px solid var(--green-light);
    border-radius: 14px; color: var(--text);
    font-family: 'Source Sans 3', sans-serif; font-size: 0.92rem; outline: none;
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
  }
  .form-input:focus {
    border-color: var(--green-mid); border-left-color: var(--yellow);
    background: #fff; box-shadow: 0 0 0 3px rgba(245,194,0,0.12);
  }
  .form-input.err { border-color: #C62828; }
  .client-err { color:#C62828; font-size:0.72rem; margin-top:4px; font-weight:600; }
  .eye-btn {
    position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
    background: none; border: none; color: var(--muted);
    cursor: pointer; font-size: 1rem; padding: 0; line-height: 1; transition: color 0.2s;
  }
  .eye-btn:hover { color: var(--green-dark); }
  .form-footer {
    display: flex; align-items: center; justify-content: space-between;
    margin: 18px 0;
  }
  .remember-label {
    display: flex; align-items: center; gap: 7px;
    font-size: 0.82rem; color: var(--text-mid); cursor: pointer;
  }
  .remember-label input[type="checkbox"] {
    width: 15px; height: 15px; accent-color: var(--green-dark); cursor: pointer;
  }
  .forgot-link {
    font-size: 0.82rem; color: var(--orange); text-decoration: none;
    font-weight: 600; transition: opacity 0.2s;
  }
  .forgot-link:hover { opacity: 0.7; }
  .btn-signin {
    width: 100%; padding: 15px;
    background: linear-gradient(135deg, var(--green-dark), var(--green-mid));
    color: var(--yellow);
    font-family: 'Poppins', sans-serif; font-size: 1rem; font-weight: 700;
    letter-spacing: 3px; text-transform: uppercase;
    border: none; border-radius: 16px; cursor: pointer;
    position: relative; overflow: hidden;
    transition: transform 0.15s, box-shadow 0.2s;
    box-shadow: 0 4px 16px rgba(27,77,30,0.3);
  }
  .btn-signin:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(27,77,30,0.35); }
  .btn-signin:disabled { opacity: 0.65; cursor: not-allowed; transform: none; }
  footer {
    position: relative; z-index: 10;
    display: flex; align-items: center; justify-content: center;
    gap: 10px; padding: 14px; font-size: 0.7rem;
    color: rgba(255,255,255,0.6); letter-spacing: 1px; text-transform: uppercase;
    background: rgba(10,25,11,0.85);
    border-top: 1px solid rgba(245,194,0,0.3); backdrop-filter: blur(6px);
  }
  footer strong { color: var(--yellow); }
  footer img { width: 22px; height: 22px; border-radius: 5px; object-fit: cover; }
  @media (max-width: 600px) {
    nav { padding: 0 16px; }
    .login-card { padding: 36px 24px 32px; border-radius: 20px; }
  }
</style>
</head>
<body>
<div id="root"></div>
<script>
const { useState } = React;
const h = React.createElement;

function LoginPage() {
  const [username, setUsername] = useState(() => {
    try { return localStorage.getItem('ddc_username') || ''; } catch (_) { return ''; }
  });
  const [password, setPassword] = useState('');
  const [remember, setRemember] = useState(() => {
    try { return !!localStorage.getItem('ddc_username'); } catch (_) { return false; }
  });
  const [showPw, setShowPw] = useState(false);
  const [error, setError] = useState('');
  const [fieldErr, setFieldErr] = useState({ username: '', password: '' });
  const [loading, setLoading] = useState(false);

  function handleSubmit(e) {
    e.preventDefault();
    const errs = { username: '', password: '' };
    if (!username.trim()) errs.username = 'Username is required.';
    if (!password.trim()) errs.password = 'Password is required.';
    setFieldErr(errs);
    if (errs.username || errs.password) return;

    setError('');
    setLoading(true);

    try {
      if (remember) localStorage.setItem('ddc_username', username.trim());
      else localStorage.removeItem('ddc_username');
    } catch (_) {}

    fetch('api/login.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ username: username.trim(), password: password })
    })
      .then(r => r.json())
      .then(d => {
        if (d.ok) {
          window.location.href = d.redirect || 'admin-dashboard.php';
        } else {
          setLoading(false);
          setError(d.message || 'Login failed.');
        }
      })
      .catch(() => {
        setLoading(false);
        setError('Server error. Make sure Apache and PostgreSQL are running.');
      });
  }

  return h('div', null,
    h('div', { className: 'accent-stripe' }),
    h('nav', null,
      h('div', { className: 'nav-brand' },
        h('img', { src: 'DDC-LOGO.png', alt: 'Delden Construction', className: 'nav-logo' }),
        'DDC Portal'
      ),
      h('ul', { className: 'nav-links' },
        h('li', null, h('a', { href: '#' }, '📞 Contact'))
      )
    ),
    h('main', { className: 'main' },
      h('div', { className: 'login-card' },
        h('div', { className: 'logo-area' },
          h('img', { src: 'DDC-LOGO.png', alt: 'Delden Construction', className: 'logo-badge' }),
          h('h1', { className: 'portal-title' }, 'DDC Portal'),
          h('p', { className: 'portal-sub' }, 'Financial Management System')
        ),
        h('div', { className: 'divider' }),
        error && h('div', { className: 'error-banner' }, '⚠ ' + error),
        h('form', { onSubmit: handleSubmit, noValidate: true },
          h('div', { className: 'form-group' },
            h('label', { htmlFor: 'usernameField' }, 'Username / ID Number'),
            h('div', { className: 'input-wrap' },
              h('span', { className: 'input-icon' }, '👤'),
              h('input', {
                id: 'usernameField', type: 'text',
                className: 'form-input' + (fieldErr.username ? ' err' : ''),
                placeholder: 'Enter your username or ID',
                autoComplete: 'username',
                value: username,
                onChange: e => setUsername(e.target.value)
              })
            ),
            fieldErr.username && h('p', { className: 'client-err' }, fieldErr.username)
          ),
          h('div', { className: 'form-group' },
            h('label', { htmlFor: 'passwordField' }, 'Password'),
            h('div', { className: 'input-wrap' },
              h('span', { className: 'input-icon' }, '🔑'),
              h('input', {
                id: 'passwordField', type: showPw ? 'text' : 'password',
                className: 'form-input' + (fieldErr.password ? ' err' : ''),
                placeholder: 'Enter your password',
                autoComplete: 'current-password',
                value: password,
                onChange: e => setPassword(e.target.value)
              }),
              h('button', {
                type: 'button', className: 'eye-btn', title: 'Show password',
                onClick: () => setShowPw(s => !s)
              }, showPw ? '🙈' : '👁')
            ),
            fieldErr.password && h('p', { className: 'client-err' }, fieldErr.password)
          ),
          h('div', { className: 'form-footer' },
            h('label', { className: 'remember-label' },
              h('input', {
                type: 'checkbox', checked: remember,
                onChange: e => setRemember(e.target.checked)
              }),
              'Remember Username'
            ),
            h('a', { href: '#', className: 'forgot-link' }, 'Forgot Password?')
          ),
          h('button', {
            type: 'submit', className: 'btn-signin', disabled: loading
          }, loading ? 'Signing In…' : 'Log In')
        )
      )
    ),
    h('footer', null,
      h('img', { src: 'DDC-LOGO.png', alt: 'Delden' }),
      h('span', null, h('strong', null, 'Delden Construction'), ' — Management Information Division (MID)')
    )
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(h(LoginPage));
</script>
</body>
</html>