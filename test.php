<?php
session_start();

$error = "";

// Temporary: allow quick guest access for testing the form page
if (isset($_GET['guest'])) {
    $_SESSION['user'] = 'guest';
    header("Location: form.php");
    exit();
}

// If form submitted
if (isset($_POST['submit'])) {

    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email.";
    } elseif ($password === '') {
        $error = "Please enter your password.";
    } else {
        // Use PDO config
        require_once __DIR__ . '/conf/db_conf.php';

        try {
            $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
            $stmt->execute(['email' => $email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Support both column names: 'password' (new) and 'pwd' (older schema)
                $dbPass = $user['password'] ?? ($user['pwd'] ?? '');
                $ok = false;
                // Prefer password_verify for hashed passwords
                if ($dbPass && password_verify($password, $dbPass)) {
                    $ok = true;
                } elseif ($dbPass && hash_equals($dbPass, $password)) {
                    // fallback if stored as plain text (not recommended)
                    $ok = true;
                }

                if ($ok) {
                    $_SESSION['user'] = $email; // Create session
                    header("Location: form.php");
                    exit();
                } else {
                    $error = "Invalid email or password!";
                }
            } else {
                $error = "Invalid email or password!";
            }
        } catch (Exception $e) {
            $error = "Login error: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login Form</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 320px;
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            transition: 0.3s;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #4e73df;
            outline: none;
            box-shadow: 0 0 5px rgba(78, 115, 223, 0.5);
        }

        input[type="submit"] {
            width: 100%;
            padding: 10px;
            background-color: #4e73df;
            border: none;
            border-radius: 5px;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        input[type="submit"]:hover {
            background-color: #2e59d9;
        }

        .error {
            color: red;
            margin-bottom: 10px;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="login-container">
    <h2>Login Form</h2>

    <?php if ($error != ""): ?>
        <div class="error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form method="post">
        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Password:</label>
        <input type="password" name="password" required>

        <input type="submit" name="submit" value="Login">
    </form>
    <p style="text-align:center; margin-top:12px;">
        <a href="test.php?guest=1" style="margin-right:14px">Access Form as Guest</a>
        <a href="signup.php">Create an account</a>
    </p>
</div>

</body>
</html>