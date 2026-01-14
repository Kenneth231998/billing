<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Plans & Packages';

$plan = new Plan();
$plans = $plan->getAll();

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-box"></i> Plans & Packages Management</h5>
        <a href="plan-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Plan</a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Plan Name</th>
                        <th>Upload Speed</th>
                        <th>Download Speed</th>
                        <th>Price</th>
                        <th>Billing Cycle</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($plans as $p): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($p['plan_name']); ?></strong>
                            <?php if ($p['description']): ?>
                            <br><small class="text-muted"><?php echo htmlspecialchars($p['description']); ?></small>
                            <?php endif; ?>
                        </td>
                        <td><?php echo number_format($p['upload_speed']); ?> Mbps</td>
                        <td><?php echo number_format($p['download_speed']); ?> Mbps</td>
                        <td><strong><?php echo Helper::formatCurrency($p['price']); ?></strong></td>
                        <td><?php echo ucfirst($p['billing_cycle']); ?></td>
                        <td>
                            <span class="badge bg-<?php echo $p['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                <?php echo ucfirst($p['status']); ?>
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="plan-edit.php?id=<?php echo $p['id']; ?>" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="plan-delete.php?id=<?php echo $p['id']; ?>" class="btn btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this plan?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($plans)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No plans found. <a href="plan-add.php">Add your first plan</a></td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

