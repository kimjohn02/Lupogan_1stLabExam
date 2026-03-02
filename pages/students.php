<?php
// ════════════════════════════════════════════
//  pages/students.php — Student Records List
// ════════════════════════════════════════════
require_once '../includes/db.php';
requireLogin();

$db       = getDB();
$result   = $db->query("SELECT * FROM students ORDER BY id DESC");
$students = $result->fetch_all(MYSQLI_ASSOC);
$db->close();

// Flash message from add/edit/delete
$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Records — Student Management System</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<!-- ─── TOP BAR ─── -->
<div class="topbar">
  <div class="topbar-brand">Student Management System</div>
  <div class="topbar-user">
    <span class="db-badge">&#9679; MySQL Connected</span>
    <span><?= htmlspecialchars($_SESSION['user']) ?></span>
    <a href="logout.php" class="btn btn-outline">Logout</a>
  </div>
</div>

<!-- ─── MAIN CONTENT ─── -->
<div class="main-content">

  <?php if ($flash): ?>
    <div class="alert-success"><?= htmlspecialchars($flash) ?></div>
  <?php endif; ?>

  <div class="page-header">
    <h1>Student Records</h1>
    <a href="add_student.php" class="btn btn-full">Add Student +</a>
  </div>

  <!-- ─── STUDENT CARDS ─── -->
  <?php if (empty($students)): ?>
    <div class="empty-state">
      <p>No student records yet. Add your first student above.</p>
    </div>
  <?php else: ?>
    <?php foreach ($students as $s): ?>
      <div class="student-card">
        <div class="student-info">
          <h3><?= htmlspecialchars($s['name']) ?></h3>
          <p>
            <?= htmlspecialchars($s['email']) ?><br>
            <?= htmlspecialchars($s['idnum']) ?><br>
            <?= htmlspecialchars($s['course']) ?>
          </p>
        </div>
        <div class="student-actions">
          <button class="menu-btn" onclick="toggleMenu(<?= $s['id'] ?>)">&#183;&#183;&#183; &#9662;</button>
          <div class="dropdown" id="menu-<?= $s['id'] ?>">
            <a href="edit_student.php?id=<?= $s['id'] ?>">&#x270F; Edit</a>
            <a href="delete_student.php?id=<?= $s['id'] ?>"
               class="danger"
               onclick="return confirm('Delete this student record?')">&#x1F5D1; Delete</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>

</div>

<!-- ─── TOAST ─── -->
<div id="toast"></div>

<script src="../js/app.js"></script>
</body>
</html>
