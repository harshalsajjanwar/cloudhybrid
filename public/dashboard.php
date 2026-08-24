<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';
requireLogin();

$stats = getDashboardStats();
$pageTitle = 'Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<div class="container my-4">
    <h3 class="mb-4">Dashboard</h3>
    <div class="row g-3">
        <div class="col-md-3">
            <div class="stat-card blue">
                <p>Total Students</p>
                <h3><?php echo e($stats['total_students']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card green">
                <p>Active Students</p>
                <h3><?php echo e($stats['active_students']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card orange">
                <p>Courses Offered</p>
                <h3><?php echo e($stats['total_courses']); ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card purple">
                <p>Files in S3</p>
                <h3><?php echo e($stats['total_files']); ?></h3>
            </div>
        </div>
    </div>

    <div class="card mt-4 p-4">
        <h5><i class="bi bi-cloud-check"></i> System Architecture Snapshot</h5>
        <p class="text-muted mb-2">This app is a hybrid deployment:</p>
        <ul class="text-muted">
            <li>App server: on-prem Ubuntu VM (or Amazon EC2) running Apache + PHP</li>
            <li>Database: Amazon RDS (MySQL) — <?php echo e(defined('DB_HOST') ? DB_HOST : ''); ?></li>
            <li>File storage: Amazon S3 bucket — <?php echo e(defined('S3_BUCKET') ? S3_BUCKET : 'configured in aws-config.php'); ?></li>
            <li>Monitoring: Amazon CloudWatch (EC2/RDS metrics + custom app logs)</li>
            <li>Access control: IAM roles/policies scoped to least privilege</li>
        </ul>
        <a href="students.php" class="btn btn-primary mt-2"><i class="bi bi-people"></i> Manage Students</a>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
