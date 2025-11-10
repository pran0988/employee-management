<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php'); exit;
}

$id = (int)($_POST['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

if (!verify_csrf($_POST['csrf'] ?? '')) {
    die('Invalid CSRF');
}

$stmt = $pdo->prepare('DELETE FROM employees WHERE id = :id');
$stmt->execute([':id' => $id]);
header('Location: index.php');
exit;
