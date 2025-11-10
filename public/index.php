<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();

// Pagination setup
$perPage = 8;
$page = max(1, (int)($_GET['page'] ?? 1));
$offset = ($page - 1) * $perPage;

$where = ' WHERE 1=1';
$params = [];

// Search filter
if (!empty($_GET['q'])) {
    $where .= " AND (first_name LIKE :q OR last_name LIKE :q OR CONCAT(first_name, ' ', last_name) LIKE :q)";
    $params[':q'] = '%' . $_GET['q'] . '%';
}

// Department filter
if (!empty($_GET['department'])) {
    $where .= ' AND department_id = :dept';
    $params[':dept'] = (int)$_GET['department'];
}

// Total count
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM employees $where");
$countStmt->execute($params);
$total = (int)$countStmt->fetchColumn();

// Fetch employees
$sql = "SELECT e.*, d.name AS department 
        FROM employees e 
        LEFT JOIN departments d ON e.department_id = d.id 
        $where 
        ORDER BY e.created_at DESC 
        LIMIT :limit OFFSET :offset";

$stmt = $pdo->prepare($sql);
foreach ($params as $k => $v) {
    $stmt->bindValue($k, $v);
}
$stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
$stmt->execute();
$employees = $stmt->fetchAll();

// Department dropdown
$depStmt = $pdo->query('SELECT * FROM departments ORDER BY name');
$depts = $depStmt->fetchAll();

// Simple pager
$totalPages = (int)ceil($total / $perPage);
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Employees - Employee Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- ✅ Correct CSS link -->
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
<header class="site-header">
    <div class="container header-inner">
        <h1 class="brand">Employee Manager</h1>
        <nav>
            <a class="btn btn-ghost" href="add.php">+ Add employees</a>
            <a class="btn btn-ghost" href="logout.php">Logout (<?= e($_SESSION['username']) ?>)</a>
        </nav>
    </div>
</header>

<main class="container">
    <section class="card">
        <form method="get" class="filters">
            <input type="text" name="q" placeholder="Search by name" value="<?= e($_GET['q'] ?? '') ?>" class="input input-inline">
            <select name="department" class="input input-inline">
                <option value="">All Departments</option>
                <?php foreach ($depts as $d): ?>
                    <option value="<?= e($d['id']) ?>" <?= (isset($_GET['department']) && $_GET['department'] == $d['id']) ? 'selected' : '' ?>>
                        <?= e($d['name']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn">Filter</button>
        </form>

        <?php if ($employees): ?>
            <div class="table-wrap">
                <table class="list">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Department</th>
                        <th>Position</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($employees as $emp): ?>
                        <tr>
                            <td><?= e($emp['id']) ?></td>
                            <td><?= e(trim($emp['first_name'] . ' ' . $emp['last_name'])) ?></td>
                            <td><?= e($emp['email']) ?></td>
                            <td><?= e($emp['phone']) ?></td>
                            <td><?= e($emp['department']) ?></td>
                            <td><?= e($emp['position']) ?></td>
                            <td class="actions-col">
                                <a href="view.php?id=<?= e($emp['id']) ?>" class="link">View</a>
                                <a href="edit.php?id=<?= e($emp['id']) ?>" class="link">Edit</a>
                                <form method="post" action="delete.php" class="inline-form" onsubmit="return confirm('Delete this employee?');">
                                    <input type="hidden" name="id" value="<?= e($emp['id']) ?>">
                                    <input type="hidden" name="csrf" value="<?= e(generate_csrf_token()) ?>">
                                    <button type="submit" class="link link-delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="pager">
                <?php if ($page > 1): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>" class="btn btn-small">&laquo; Prev</a>
                <?php endif; ?>

                <span class="pager-info">Page <?= $page ?> of <?= $totalPages ?></span>

                <?php if ($page < $totalPages): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>" class="btn btn-small">Next &raquo;</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <p class="muted">No employees found. <a href="add.php" class="link">Add one</a>.</p>
        <?php endif; ?>
    </section>
</main>

<script src="assets/js/main.js" defer></script>
</body>
</html>
