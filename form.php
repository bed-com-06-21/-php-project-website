<?php
session_start();

// Protect page
if (!isset($_SESSION['user'])) {
    header("Location: test.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>User Form</title>
    <style>
        :root{--bg1:#e9f3ff;--bg2:#d6eaff;--card:#ffffff;--accent:#4e73df;--text:#1b2330;--muted:#666;--input-border:rgba(27,35,48,0.12)}
        [data-theme="dark"]{--bg1:#071427;--bg2:#0b2538;--card:#071726;--accent:#6ea8ff;--text:#e6eef9;--muted:#9fb1c9;--input-border:rgba(255,255,255,0.08)}
        *{box-sizing:border-box}
        body{
            margin:0;
            font-family: Inter, Arial, Helvetica, sans-serif;
            background: radial-gradient(ellipse at top left, rgba(78,115,223,0.06), transparent 20%),
                        radial-gradient(ellipse at bottom right, rgba(28,200,138,0.04), transparent 20%),
                        linear-gradient(135deg,var(--bg1),var(--bg2));
            background-repeat:no-repeat;
            background-size:cover;
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            padding:32px;
            color:#1b2330;
        }
        .card{
            background:var(--card);
            width:100%;
            max-width:760px;
            border-radius:14px;
            box-shadow:0 14px 40px rgba(18,35,60,0.12);
            padding:30px 36px;
            border:1px solid rgba(15,23,42,0.04);
        }
        .header{display:flex;align-items:center;justify-content:space-between;gap:16px;margin-bottom:18px}
        h2{margin:0;color:var(--text);font-size:1.25rem}
        .meta{color:var(--muted);font-size:0.95rem}
        .theme-btn{background:transparent;border:1px solid rgba(27,35,48,0.08);color:var(--text);padding:6px 10px;border-radius:8px;cursor:pointer;font-weight:600}
        [data-theme="dark"] .theme-btn{border-color:rgba(255,255,255,0.08);color:var(--text)}
        form{display:grid;grid-template-columns:1fr 1fr;gap:14px}
        label{display:block;font-weight:600;color:var(--text);margin-bottom:6px;font-size:0.9rem}
        input[type="text"], input[type="number"]{
            width:100%;
            padding:10px 12px;
            border:1px solid var(--input-border);
            border-radius:8px;
            background:#fbfdff;
            transition:box-shadow .15s, border-color .15s;
        }
        input:focus{outline:none;border-color:var(--accent);box-shadow:0 4px 16px rgba(78,115,223,0.08)}
        .full{grid-column:1/-1}
        .actions{grid-column:1/-1;display:flex;justify-content:flex-end;margin-top:6px}
        input[type="submit"]{
            background:linear-gradient(90deg,var(--accent),#2e59d9);
            color:#fff;padding:10px 18px;border:none;border-radius:8px;font-weight:700;cursor:pointer;
        }
        input[type="submit"]:hover{filter:brightness(.98);transform:translateY(-1px)}
        @media (max-width:600px){form{grid-template-columns:1fr}}
    </style>
</head>
<body>

<div class="card">
    <div class="header">
        <h2>Welcome <?php echo $_SESSION['user']; ?>!</h2>
        <div style="display:flex;align-items:center;gap:12px">
            <div class="meta">Fill out your details below</div>
            <button id="theme-toggle" class="theme-btn" type="button" aria-label="Toggle theme">Toggle</button>
        </div>
    </div>

    <form method="POST">
        <div>
            <label>First Name:</label>
            <input type="text" name="firstname" required>
        </div>

        <div>
            <label>Last Name:</label>
            <input type="text" name="lastname" required>
        </div>

        <div class="full">
            <label>Age:</label>
            <input type="number" name="age" required>
        </div>

        <div class="full">
            <label>Location:</label>
            <input type="text" name="location" required>
        </div>

        <div class="actions">
            <input type="submit" value="Submit">
        </div>
    </form>
</div>

</body>
</html>

<script>
// Theme toggle with persistence
(function(){
    var root = document.documentElement;
    var btn = document.getElementById('theme-toggle');
    var stored = localStorage.getItem('mwiza-theme');
    if(stored === 'dark') root.setAttribute('data-theme','dark');
    function isDark(){ return root.getAttribute('data-theme') === 'dark'; }
    function updateLabel(){ btn.textContent = isDark() ? 'Light' : 'Dark'; }
    btn.addEventListener('click', function(){
        if(isDark()){ root.removeAttribute('data-theme'); localStorage.removeItem('mwiza-theme'); }
        else { root.setAttribute('data-theme','dark'); localStorage.setItem('mwiza-theme','dark'); }
        updateLabel();
    });
    updateLabel();
})();
</script>
</html>