<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';
require_login();

$id = (int)($_GET['id'] ?? ($_POST['id'] ?? 0));
if (!$id) { header('Location: index.php'); exit; }

$stmt = $pdo->prepare('SELECT * FROM employees WHERE id = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$emp = $stmt->fetch();
if (!$emp) { header('Location: index.php'); exit; }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf'] ?? '')) {
        $errors[] = 'Invalid CSRF token';
    } else {
        $first = trim($_POST['first_name'] ?? '');
        $last = trim($_POST['last_name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $dept = $_POST['department_id'] ? (int)$_POST['department_id'] : null;
        $position = trim($_POST['position'] ?? '');
        $hire_date = $_POST['hire_date'] ?: null;

        if ($first === '') $errors[] = 'First name required';
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Invalid email';

        if (empty($errors)) {
            $up = $pdo->prepare('UPDATE employees SET first_name=:f,last_name=:l,email=:e,phone=:p,department_id=:d,position=:pos,hire_date=:h WHERE id = :id');
            $up->execute([':f'=>$first,':l'=>$last,':e'=>$email,':p'=>$phone,':d'=>$dept,':pos'=>$position,':h'=>$hire_date,':id'=>$id]);
            header('Location: index.php');
            exit;
        }
    }
}

$deptStmt = $pdo->query('SELECT * FROM departments ORDER BY name');
$depts = $deptStmt->fetchAll();
$token = csrf_token();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Edit Employee — Employee Management</title>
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
      <h2>Edit Employee</h2>
      <?php if ($errors): ?><div class="alert alert-error"><?php foreach($errors as $err) echo '<div>'.e($err).'</div>'; ?></div><?php endif; ?>
      <form method="post" class="form-grid">
        <input type="hidden" name="csrf" value="<?= e($token) ?>">
        <input type="hidden" name="id" value="<?= e($emp['id']) ?>">
        <label class="field">First name <input name="first_name" value="<?= e($emp['first_name']) ?>" required class="input"></label>
        <label class="field">Last name <input name="last_name" value="<?= e($emp['last_name']) ?>" class="input"></label>
        <label class="field">Email <input name="email" type="email" value="<?= e($emp['email']) ?>" class="input"></label>
        <label class="field">Phone <input name="phone" value="<?= e($emp['phone']) ?>" class="input"></label>
        <label class="field">Department
          <select name="department_id" class="input">
            <option value="">-- Select --</option>
            <?php foreach ($depts as $d): ?>
              <option value="<?= e($d['id']) ?>" <?= ($emp['department_id'] == $d['id']) ? 'selected' : '' ?>><?= e($d['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="field">Position <input name="position" value="<?= e($emp['position']) ?>" class="input"></label>
        <label class="field">Hire date <input name="hire_date" type="date" value="<?= e($emp['hire_date']) ?>" class="input"></label>

        <div class="form-actions">
          <button type="submit" class="btn">Save</button>
          <a href="index.php" class="btn btn-ghost">Cancel</a>
        </div>
      </form>
    </section>
  </main>
  <script src="assets/js/main.js" defer></script>
</body>
</html>
