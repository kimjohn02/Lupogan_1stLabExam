<?php
require_once '../includes/db.php';
requireLogin();

$id = intval($_GET['id'] ?? 0);

if ($id) {
    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    $db->close();
    $_SESSION['flash'] = 'Student deleted.';
}

header('Location: students.php');
exit;
