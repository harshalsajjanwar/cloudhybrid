<?php
require_once __DIR__ . '/../config/db.php';

function getAllStudents($search = '') {
    global $pdo;
    if ($search) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE first_name LIKE ? OR last_name LIKE ? OR roll_number LIKE ? ORDER BY id DESC");
        $like = "%$search%";
        $stmt->execute([$like, $like, $like]);
    } else {
        $stmt = $pdo->query("SELECT * FROM students ORDER BY id DESC");
    }
    return $stmt->fetchAll();
}

function getStudentById($id) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createStudent($data) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO students
        (roll_number, first_name, last_name, email, phone, date_of_birth, gender, address, status)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([
        $data['roll_number'], $data['first_name'], $data['last_name'], $data['email'],
        $data['phone'], $data['date_of_birth'], $data['gender'], $data['address'],
        $data['status'] ?? 'active'
    ]);
}

function updateStudent($id, $data) {
    global $pdo;
    $stmt = $pdo->prepare("UPDATE students SET
        first_name = ?, last_name = ?, email = ?, phone = ?, date_of_birth = ?,
        gender = ?, address = ?, status = ? WHERE id = ?");
    return $stmt->execute([
        $data['first_name'], $data['last_name'], $data['email'], $data['phone'],
        $data['date_of_birth'], $data['gender'], $data['address'], $data['status'], $id
    ]);
}

function deleteStudent($id) {
    global $pdo;
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    return $stmt->execute([$id]);
}

function getStudentFiles($studentId) {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM student_files WHERE student_id = ? ORDER BY uploaded_at DESC");
    $stmt->execute([$studentId]);
    return $stmt->fetchAll();
}

function saveFileRecord($studentId, $fileName, $s3Key, $bucket, $fileType, $sizeKb, $uploadedBy) {
    global $pdo;
    $stmt = $pdo->prepare("INSERT INTO student_files
        (student_id, file_name, s3_key, s3_bucket, file_type, file_size_kb, uploaded_by)
        VALUES (?, ?, ?, ?, ?, ?, ?)");
    return $stmt->execute([$studentId, $fileName, $s3Key, $bucket, $fileType, $sizeKb, $uploadedBy]);
}

function getDashboardStats() {
    global $pdo;
    $stats = [];
    $stats['total_students'] = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
    $stats['active_students'] = $pdo->query("SELECT COUNT(*) FROM students WHERE status='active'")->fetchColumn();
    $stats['total_courses'] = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $stats['total_files'] = $pdo->query("SELECT COUNT(*) FROM student_files")->fetchColumn();
    return $stats;
}

function e($str) {
    return htmlspecialchars($str ?? '', ENT_QUOTES, 'UTF-8');
}
