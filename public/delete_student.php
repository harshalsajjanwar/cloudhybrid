<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    deleteStudent($id);
    logActivity($_SESSION['user_id'], 'delete_student', 'Deleted student ID ' . $id);
}
header('Location: students.php?msg=Student deleted');
exit;
