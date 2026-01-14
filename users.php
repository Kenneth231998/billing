<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireRole('admin');

$page_title = 'User Management';

$database = new Database();
$conn = $database->getConnection();

$stmt = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-user-shield"></i> User Management</h5>
        <a href="user-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New User</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $user): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                        <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td>
                            <?php
                            $role_badge = [
                                'admin' => 'danger',
                                'billing_officer' => 'primary',
                                'technician' => 'info'
                            ];
                            $badge = $role_badge[$user['role']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $badge; ?>"><?php echo ucfirst(str_replace('_', ' ', $user['role'])); ?></span>
                        </td>
                        <td>
                            <span class="badge bg-<?php echo $user['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($user['status']); ?>
                            </span>
                        </td>
                        <td><?php echo Helper::formatDate($user['created_at'], 'M d, Y'); ?></td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="user-edit.php?id=<?php echo $user['id']; ?>" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <?php if ($user['id'] != $_SESSION['user_id']): ?>
                                <a href="user-delete.php?id=<?php echo $user['id']; ?>" class="btn btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this user?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

