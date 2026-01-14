<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Clients';

$client = new Client();
$page = $_GET['page'] ?? 1;
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$result = $client->getAll($page, RECORDS_PER_PAGE, $search, $status);
$clients = $result['data'];
$total_pages = $result['total_pages'];

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-users"></i> Client Management</h5>
        <a href="client-add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add New Client</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="search" placeholder="Search by name, email, code..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="active" <?php echo $status === 'active' ? 'selected' : ''; ?>>Active</option>
                    <option value="inactive" <?php echo $status === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                    <option value="suspended" <?php echo $status === 'suspended' ? 'selected' : ''; ?>>Suspended</option>
                    <option value="expired" <?php echo $status === 'expired' ? 'selected' : ''; ?>>Expired</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Search</button>
            </div>
            <div class="col-md-2">
                <a href="clients.php" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Client Code</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th>IP Address</th>
                        <th>Expiration</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($clients as $c): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($c['client_code']); ?></strong></td>
                        <td><?php echo htmlspecialchars($c['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($c['email'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($c['phone'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($c['plan_name'] ?? 'No Plan'); ?></td>
                        <td><?php echo htmlspecialchars($c['ip_address'] ?? '-'); ?></td>
                        <td><?php echo Helper::formatDate($c['expiration_date'], 'M d, Y'); ?></td>
                        <td>
                            <?php
                            $status_class = [
                                'active' => 'success',
                                'inactive' => 'secondary',
                                'suspended' => 'warning',
                                'expired' => 'danger'
                            ];
                            $class = $status_class[$c['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($c['status']); ?></span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="client-view.php?id=<?php echo $c['id']; ?>" class="btn btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="client-edit.php?id=<?php echo $c['id']; ?>" class="btn btn-warning" title="Edit">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="client-delete.php?id=<?php echo $c['id']; ?>" class="btn btn-danger" title="Delete" onclick="return confirmDelete('Are you sure you want to delete this client?');">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($clients)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">No clients found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

