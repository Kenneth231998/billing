<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireRole('admin');

$id = $_GET['id'] ?? 0;

if ($id == $_SESSION['user_id']) {
    Helper::redirect('users.php', 'You cannot delete your own account', 'danger');
}

$database = new Database();
$conn = $database->getConnection();

try {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
    Helper::redirect('users.php', 'User deleted successfully');
} catch(PDOException $e) {
    Helper::redirect('users.php', 'Failed to delete user: ' . $e->getMessage(), 'danger');
}

