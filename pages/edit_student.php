<?php
require_once '../includes/db.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: students.php');
    exit;
}

$db     = getDB();
$stmt   = $db->prepare("SELECT * FROM students WHERE id = ? LIMIT 1");
$stmt->bind_param('i', $id);
$stmt->execute();
$result  = $stmt->get_result();
$student = $result->fetch_assoc();
$stmt->close();

if (!$student) {
    $db->close();
    header('Location: students.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idnum  = trim($_POST['idnum']  ?? '');
    $name   = trim($_POST['name']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $course = trim($_POST['course'] ?? '');

    if (!$idnum || !$name || !$email || !$course) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $stmt = $db->prepare(
            "UPDATE students SET idnum=?, name=?, email=?, course=? WHERE id=?"
        );
        $stmt->bind_param('ssssi', $idnum, $name, $email, $course, $id);

        if ($stmt->execute()) {
            $stmt->close();
            $db->close();
            $_SESSION['flash'] = 'Student record updated.';
            header('Location: students.php');
            exit;
        } else {
            $error = 'ID Number already exists. Please use a unique ID.';
        }

        $stmt->close();
    }

    // Update local for re-render
    $student = array_merge($student, compact('idnum', 'name', 'email', 'course'));
}

$db->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Student — Student Management System</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body>


<div class="topbar">
  <div class="topbar-brand">Student Management System</div>
  <div class="topbar-user">
    <span class="db-badge">&#9679; MySQL Connected</span>
    <span><?= htmlspecialchars($_SESSION['user']) ?></span>
    <a href="logout.php" class="btn btn-outline">Logout</a>
  </div>
</div>


<div class="main-content">
  <div class="modal-page">
    <h2>Edit Student Record</h2>

    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_student.php?id=<?= $id ?>">
      <div class="form-group">
        <label for="idnum">ID Number</label>
        <input type="text" id="idnum" name="idnum"
               value="<?= htmlspecialchars($student['idnum']) ?>" required>
      </div>
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($student['name']) ?>" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($student['email']) ?>" required>
      </div>
      <div class="form-group">
        <label for="course">Course</label>
        <input type="text" id="course" name="course"
               value="<?= htmlspecialchars($student['course']) ?>" required>
      </div>

      <div class="modal-actions">
        <button type="submit" class="btn">Save Todo &#x1F4BE;</button>
        <a href="students.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
