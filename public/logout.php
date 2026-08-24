<?php
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
logActivity($_SESSION['user_id'], 'logout', 'User logged out');
session_destroy();
header('Location: index.php');
exit;
