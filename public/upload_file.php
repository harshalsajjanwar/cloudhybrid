<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/S3Uploader.php';
requireLogin();

$studentId = (int)($_GET['student_id'] ?? $_POST['student_id'] ?? 0);
$student = getStudentById($studentId);
if (!$student) {
    header('Location: students.php');
    exit;
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['document'])) {
    $file = $_FILES['document'];
    if ($file['error'] === UPLOAD_ERR_OK) {
        $uploader = new S3Uploader();
        $s3Key = $uploader->upload($file['tmp_name'], $studentId, $file['name']);
        if ($s3Key) {
            saveFileRecord(
                $studentId,
                $file['name'],
                $s3Key,
                S3_BUCKET,
                $file['type'],
                round($file['size'] / 1024),
                $_SESSION['user_id']
            );
            logActivity($_SESSION['user_id'], 'upload_file', "Uploaded {$file['name']} for student ID {$studentId} to S3 key {$s3Key}");
            $message = 'File uploaded to S3 successfully.';
        } else {
            $error = 'Upload to S3 failed. Check AWS credentials/bucket configuration.';
        }
    } else {
        $error = 'File upload error.';
    }
}

$files = getStudentFiles($studentId);
$uploader = new S3Uploader();

$pageTitle = 'Student Files';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<div class="container my-4">
    <h3 class="mb-1">Files for <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></h3>
    <p class="text-muted">Stored in Amazon S3 bucket: <code><?php echo e(S3_BUCKET); ?></code></p>

    <?php if ($message): ?><div class="alert alert-success"><?php echo e($message); ?></div><?php endif; ?>
    <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>

    <div class="card p-4 mb-4">
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="student_id" value="<?php echo $studentId; ?>">
            <div class="col-md-8">
                <input type="file" name="document" class="form-control" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-cloud-upload"></i> Upload to S3</button>
            </div>
        </form>
    </div>

    <div class="card p-3">
        <table class="table">
            <thead><tr><th>File Name</th><th>Type</th><th>Size (KB)</th><th>Uploaded</th><th class="text-end">Action</th></tr></thead>
            <tbody>
                <?php if (empty($files)): ?>
                    <tr><td colspan="5" class="text-center text-muted py-3">No files uploaded yet.</td></tr>
                <?php endif; ?>
                <?php foreach ($files as $f): ?>
                <tr>
                    <td><?php echo e($f['file_name']); ?></td>
                    <td><?php echo e($f['file_type']); ?></td>
                    <td><?php echo e($f['file_size_kb']); ?></td>
                    <td><?php echo e($f['uploaded_at']); ?></td>
                    <td class="text-end">
                        <a href="<?php echo e($uploader->getPresignedUrl($f['s3_key'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> View
                        </a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <a href="students.php" class="btn btn-outline-secondary mt-3"><i class="bi bi-arrow-left"></i> Back to Students</a>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
