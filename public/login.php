<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}


// If already logged in, redirect to index
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $error = 'Invalid CSRF token';
    } else {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $error = 'Please provide username and password';
        } else {
            $stmt = $pdo->prepare('SELECT * FROM admins WHERE username = :u LIMIT 1');
            $stmt->execute([':u' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                login_admin($admin);
                header('Location: index.php');
                exit;
            } else {
                $error = 'Invalid credentials';
            }
        }
    }
}

$token = generate_csrf_token();
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Admin Login - Employee Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-page">
    <main class="card auth-card">
        <h2>Admin Login</h2> 
        <?php if ($error): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="">
            <input type="hidden" name="csrf" value="<?= e($token) ?>">
            
            <label class="field">Username
                <input name="username" required class="input">
            </label>

            <label class="field">Password
                <input name="password" type="password" required class="input">
            </label>

            <div class="form-action">
                <button type="submit" class="btn">Login</button>
            </div>
        </form>
    </main>
</body>
</html>
