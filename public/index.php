<?php
require_once __DIR__ . '/../includes/auth.php';
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    if (attemptLogin($username, $password)) {
        header('Location: dashboard.php');
        exit;
    } else {
        $error = 'Invalid username or password.';
    }
}
$pageTitle = 'Login';
require_once __DIR__ . '/../includes/header.php';
?>
<div class="login-wrapper">
    <div class="card login-card p-4">
        <div class="text-center mb-3">
            <i class="bi bi-mortarboard-fill text-primary" style="font-size:2.5rem;"></i>
            <h4 class="mt-2">Student Management System</h4>
            <small class="text-muted">Hybrid Cloud Edition (AWS)</small>
        </div>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo e($error); ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center text-muted mt-3 mb-0"><small>Default: admin / Admin@123</small></p>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
