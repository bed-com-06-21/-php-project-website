<?php
// Signup page - simple frontend only (no server-side registration handler)
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Sign Up</title>
    <style>
        :root{--bg1:#f3f7fb;--bg2:#e9f4ff;--card:#fff;--accent:#4e73df;--text:#1b2330;--muted:#6b7580}
        [data-theme="dark"]{--bg1:#071427;--bg2:#0a2a3f;--card:#05121a;--accent:#6ea8ff;--text:#e6eef9;--muted:#9fb1c9}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter, Arial, sans-serif;background:linear-gradient(120deg,var(--bg1),var(--bg2));min-height:100vh;display:flex;align-items:center;justify-content:center;padding:28px;color:var(--text)}
        .card{width:100%;max-width:720px;background:var(--card);border-radius:12px;box-shadow:0 12px 30px rgba(9,30,66,0.08);padding:28px;border:1px solid rgba(15,23,42,0.04)}
        .row{display:flex;gap:16px}
        h1{margin:0 0 6px 0;font-size:1.35rem}
        p.lead{margin:0 0 18px 0;color:var(--muted)}
        form{display:grid;grid-template-columns:1fr 1fr;gap:12px}
        label{display:block;font-weight:600;margin-bottom:6px;font-size:0.9rem;color:var(--text)}
        input[type="text"], input[type="email"], input[type="password"]{width:100%;padding:10px 12px;border-radius:8px;border:1px solid rgba(27,35,48,0.12);background:#fbfdff}
        input:focus{outline:none;border-color:var(--accent);box-shadow:0 6px 20px rgba(78,115,223,0.08)}
        .full{grid-column:1/-1}
        .actions{grid-column:1/-1;display:flex;justify-content:space-between;align-items:center;margin-top:8px}
        .btn{background:linear-gradient(90deg,var(--accent),#2e59d9);color:#fff;padding:10px 16px;border-radius:8px;border:none;font-weight:700;cursor:pointer}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(78,115,223,0.12)}
        .muted{color:var(--muted);font-size:0.9rem}
        .helper{font-size:0.85rem;color:#b0b8c2}
        .error{color:#c44;margin-top:6px;font-weight:600}
        @media (max-width:640px){form{grid-template-columns:1fr}.row{flex-direction:column-reverse}}
    </style>
</head>
<body>

    <div class="card">
    <?php
    session_start();
    if (!empty($_SESSION['flash_error'])) {
        echo '<div style="color:#c44;margin-bottom:10px;font-weight:700">' . htmlspecialchars($_SESSION['flash_error']) . '</div>';
        unset($_SESSION['flash_error']);
    }
    if (!empty($_SESSION['flash_success'])) {
        echo '<div style="color:green;margin-bottom:10px;font-weight:700">' . htmlspecialchars($_SESSION['flash_success']) . '</div>';
        unset($_SESSION['flash_success']);
    }
    ?>
    <div class="row" style="align-items:center;justify-content:space-between;margin-bottom:12px">
        <div>
            <h1>Create account</h1>
            <p class="lead">Join and start using the form — this sample does frontend validation only.</p>
        </div>
        <div style="text-align:right">
            <a href="test.php" class="btn ghost">Back to Login</a>
        </div>
    </div>

    <form id="signupForm" method="post" action="conf/formhandler.php" novalidate>
        <div>
            <label for="fullname">Full name</label>
            <input id="fullname" name="fullname" type="text" required placeholder="Jane Doe">
        </div>

        <div>
            <label for="email">Email</label>
            <input id="email" name="email" type="email" required placeholder="you@example.com">
        </div>

        <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required minlength="6" placeholder="Minimum 6 characters">
        </div>

        <div>
            <label for="confirm">Confirm password</label>
            <input id="confirm" name="confirm" type="password" required placeholder="Repeat password">
        </div>

        <div class="full helper" id="pwHelp"> </div>

        <div class="actions">
            <div class="muted">Already have an account? <a href="test.php">Login</a></div>
            <div>
                <button type="button" class="btn ghost" id="showPw">Show</button>
                <button type="submit" class="btn">Sign up</button>
            </div>
        </div>
    </form>
    <div id="status" class="error" style="display:none"></div>
</div>

<script>
// Basic client-side validation
document.getElementById('signupForm').addEventListener('submit', function(e){
    e.preventDefault();
    var pw = document.getElementById('password').value.trim();
    var cpw = document.getElementById('confirm').value.trim();
    var status = document.getElementById('status');
    status.style.display='none';
    status.style.color = '#c44';
    if(pw.length < 6){ status.textContent = 'Password must be at least 6 characters.'; status.style.display='block'; return; }
    if(pw !== cpw){ status.textContent = 'Passwords do not match.'; status.style.display='block'; return; }
    // No backend handler in this sample. Show success message.
    status.style.color = 'green'; status.textContent = 'Success (demo): form validated. Implement server-side handling to register users.'; status.style.display='block';
});

// Show/hide password
document.getElementById('showPw').addEventListener('click', function(){
    var p = document.getElementById('password');
    var c = document.getElementById('confirm');
    if(p.type === 'password'){ p.type='text'; c.type='text'; this.textContent='Hide'; }
    else { p.type='password'; c.type='password'; this.textContent='Show'; }
});

// Preserve theme if user used dark-mode toggle on form page
(function(){
    var stored = localStorage.getItem('mwiza-theme');
    if(stored === 'dark') document.documentElement.setAttribute('data-theme','dark');
})();
</script>

</body>
</html>
