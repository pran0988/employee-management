<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT e.*, d.name as department FROM employees e LEFT JOIN departments d ON e.department_id=d.id WHERE e.id = :id LIMIT 1');
$stmt->execute([':id'=>$id]);
$emp = $stmt->fetch();
if (!$emp) { header('Location: index.php'); exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>View Employee — Employee Management</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <h1 class="brand">Employee Manager</h1>
      <nav>
        <a class="btn btn-ghost" href="index.php">Back to List</a>
      </nav>
    </div>
  </header>

  <main class="container">
    <section class="card narrow">
      <h2>Employee Details</h2>
      <table class="details">
        <tr><th>ID</th><td><?= e($emp['id']) ?></td></tr>
        <tr><th>Name</th><td><?= e($emp['first_name'].' '.$emp['last_name']) ?></td></tr>
        <tr><th>Email</th><td><?= e($emp['email']) ?></td></tr>
        <tr><th>Phone</th><td><?= e($emp['phone']) ?></td></tr>
        <tr><th>Department</th><td><?= e($emp['department']) ?></td></tr>
        <tr><th>Position</th><td><?= e($emp['position']) ?></td></tr>
        <tr><th>Hire Date</th><td><?= e($emp['hire_date']) ?></td></tr>
        <tr><th>Created</th><td><?= e($emp['created_at']) ?></td></tr>
      </table>
      <p><a href="edit.php?id=<?= e($emp['id']) ?>" class="btn">Edit</a> <a href="index.php" class="btn btn-ghost">Back</a></p>
    </section>
  </main>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
