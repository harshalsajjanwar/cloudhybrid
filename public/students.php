<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$search = trim($_GET['search'] ?? '');
$students = getAllStudents($search);
$pageTitle = 'Students';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<div class="container my-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Students</h3>
        <a href="add_student.php" class="btn btn-success"><i class="bi bi-plus-circle"></i> Add Student</a>
    </div>

    <?php if (isset($_GET['msg'])): ?>
        <div class="alert alert-success"><?php echo e($_GET['msg']); ?></div>
    <?php endif; ?>

    <form method="GET" class="mb-3">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name or roll number..." value="<?php echo e($search); ?>">
            <button class="btn btn-outline-primary" type="submit"><i class="bi bi-search"></i> Search</button>
        </div>
    </form>

    <div class="card p-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Roll No.</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="6" class="text-center text-muted py-4">No students found.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($students as $s): ?>
                    <tr>
                        <td><?php echo e($s['roll_number']); ?></td>
                        <td><?php echo e($s['first_name'] . ' ' . $s['last_name']); ?></td>
                        <td><?php echo e($s['email']); ?></td>
                        <td><?php echo e($s['phone']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $s['status'] === 'active' ? 'success' : ($s['status'] === 'graduated' ? 'info' : 'secondary'); ?>">
                                <?php echo e($s['status']); ?>
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="edit_student.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <a href="upload_file.php?student_id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-secondary"><i class="bi bi-cloud-upload"></i></a>
                            <a href="delete_student.php?id=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-danger confirm-delete"><i class="bi bi-trash"></i></a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
