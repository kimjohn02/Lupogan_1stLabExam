<?php

require_once '../includes/db.php';
requireLogin();

$error  = '';
$fields = ['idnum' => '', 'name' => '', 'email' => '', 'course' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $idnum  = trim($_POST['idnum']  ?? '');
    $name   = trim($_POST['name']   ?? '');
    $email  = trim($_POST['email']  ?? '');
    $course = trim($_POST['course'] ?? '');


    $fields = compact('idnum', 'name', 'email', 'course');

    if (!$idnum || !$name || !$email || !$course) {
        $error = 'All fields are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $db   = getDB();
        $stmt = $db->prepare(
            "INSERT INTO students (idnum, name, email, course) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssss', $idnum, $name, $email, $course);

        if ($stmt->execute()) {
            $stmt->close();
            $db->close();
            $_SESSION['flash'] = 'Student added successfully.';
            header('Location: students.php');
            exit;
        } else {
            $error = 'ID Number already exists. Please use a unique ID.';
        }

        $stmt->close();
        $db->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Student — Student Management System</title>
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
    <h2>Create Student Record</h2>

    <?php if ($error): ?>
      <div class="alert-error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="add_student.php">
      <div class="form-group">
        <label for="idnum">ID Number</label>
        <input type="text" id="idnum" name="idnum"
               value="<?= htmlspecialchars($fields['idnum']) ?>"
               placeholder="" required>
      </div>
      <div class="form-group">
        <label for="name">Name</label>
        <input type="text" id="name" name="name"
               value="<?= htmlspecialchars($fields['name']) ?>"
               placeholder="" required>
      </div>
      <div class="form-group">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?= htmlspecialchars($fields['email']) ?>"
               placeholder="" required>
      </div>
      <div class="form-group">
        <label for="course">Course</label>
        <input type="text" id="course" name="course"
               value="<?= htmlspecialchars($fields['course']) ?>"
               placeholder="" required>
      </div>

      <div class="modal-actions">
        <button type="submit" class="btn">Add Student &#x2192;</button>
        <a href="students.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
  </div>
</div>

</body>
</html>
