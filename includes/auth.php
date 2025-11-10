<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function require_login() {
    if (empty($_SESSION['admin_id'])) {
        header('Location: login.php');
        exit;
    }
}

function is_logged_in() {
    return !empty($_SESSION['admin_id']);
}

function login_admin($admin) {
    session_regenerate_id(true);
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['username'] = $admin['username'];
}

function logout_admin() {
    $_SESSION = [];

    // ✅ Correct function name: ini_get (not init__get)
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();
}
