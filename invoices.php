<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Invoices';

$invoice = new Invoice();
$page = $_GET['page'] ?? 1;
$filters = [
    'status' => $_GET['status'] ?? '',
    'client_id' => $_GET['client_id'] ?? '',
    'search' => $_GET['search'] ?? ''
];

$result = $invoice->getAll($page, RECORDS_PER_PAGE, $filters);
$invoices = $result['data'];
$total_pages = $result['total_pages'];

$client = new Client();
$clients = $client->getAll(1, 1000)['data']; // Get all clients for filter

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-file-invoice"></i> Invoice Management</h5>
        <a href="invoice-generate.php" class="btn btn-primary"><i class="fas fa-plus"></i> Generate Invoice</a>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-3">
                <input type="text" class="form-control" name="search" placeholder="Search by invoice #, client..." value="<?php echo htmlspecialchars($filters['search']); ?>">
            </div>
            <div class="col-md-3">
                <select class="form-select" name="status">
                    <option value="">All Status</option>
                    <option value="pending" <?php echo $filters['status'] === 'pending' ? 'selected' : ''; ?>>Pending</option>
                    <option value="partial" <?php echo $filters['status'] === 'partial' ? 'selected' : ''; ?>>Partial</option>
                    <option value="paid" <?php echo $filters['status'] === 'paid' ? 'selected' : ''; ?>>Paid</option>
                    <option value="overdue" <?php echo $filters['status'] === 'overdue' ? 'selected' : ''; ?>>Overdue</option>
                </select>
            </div>
            <div class="col-md-3">
                <select class="form-select" name="client_id">
                    <option value="">All Clients</option>
                    <?php foreach ($clients as $c): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo $filters['client_id'] == $c['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['client_code'] . ' - ' . $c['full_name']); ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Invoice #</th>
                        <th>Client</th>
                        <th>Plan</th>
                        <th>Period</th>
                        <th>Due Date</th>
                        <th>Amount</th>
                        <th>Paid</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($invoices as $inv): ?>
                    <tr>
                        <td><strong><?php echo htmlspecialchars($inv['invoice_number']); ?></strong></td>
                        <td><?php echo htmlspecialchars($inv['client_name'] ?? 'N/A'); ?><br><small class="text-muted"><?php echo htmlspecialchars($inv['client_code'] ?? ''); ?></small></td>
                        <td><?php echo htmlspecialchars($inv['plan_name'] ?? 'N/A'); ?></td>
                        <td>
                            <small><?php echo Helper::formatDate($inv['billing_period_start'], 'M d') . ' - ' . Helper::formatDate($inv['billing_period_end'], 'M d, Y'); ?></small>
                        </td>
                        <td><?php echo Helper::formatDate($inv['due_date']); ?></td>
                        <td><strong><?php echo Helper::formatCurrency($inv['total_amount']); ?></strong></td>
                        <td><?php echo Helper::formatCurrency($inv['paid_amount']); ?></td>
                        <td>
                            <?php
                            $status_class = [
                                'paid' => 'success',
                                'pending' => 'warning',
                                'overdue' => 'danger',
                                'partial' => 'info'
                            ];
                            $class = $status_class[$inv['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($inv['status']); ?></span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="invoice-view.php?id=<?php echo $inv['id']; ?>" class="btn btn-info" title="View">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="invoice-print.php?id=<?php echo $inv['id']; ?>" class="btn btn-secondary" title="Print" target="_blank">
                                    <i class="fas fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($invoices)): ?>
                    <tr>
                        <td colspan="9" class="text-center text-muted">No invoices found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

