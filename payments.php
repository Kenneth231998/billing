<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Payments';

$database = new Database();
$conn = $database->getConnection();

$page = $_GET['page'] ?? 1;
$per_page = RECORDS_PER_PAGE;
$offset = ($page - 1) * $per_page;
$search = $_GET['search'] ?? '';

$where = "1=1";
$params = [];

if (!empty($search)) {
    $where .= " AND (c.full_name LIKE ? OR c.client_code LIKE ? OR inv.invoice_number LIKE ?)";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param];
}

try {
    // Get total count
    $count_stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM payments p 
        LEFT JOIN clients c ON p.client_id = c.id 
        LEFT JOIN invoices inv ON p.invoice_id = inv.id
        WHERE $where
    ");
    $count_stmt->execute($params);
    $total = $count_stmt->fetch()['total'];

    // Get payments
    $stmt = $conn->prepare("
        SELECT p.*, c.full_name as client_name, c.client_code, inv.invoice_number 
        FROM payments p 
        LEFT JOIN clients c ON p.client_id = c.id 
        LEFT JOIN invoices inv ON p.invoice_id = inv.id
        WHERE $where 
        ORDER BY p.payment_date DESC, p.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    $params[] = $per_page;
    $params[] = $offset;
    $stmt->execute($params);
    $payments = $stmt->fetchAll();

    $total_pages = ceil($total / $per_page);
} catch(PDOException $e) {
    error_log("Get payments error: " . $e->getMessage());
    $payments = [];
    $total_pages = 0;
}

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Payment History</h5>
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3 mb-3">
            <div class="col-md-10">
                <input type="text" class="form-control" name="search" placeholder="Search by client name, code, invoice #..." value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search"></i> Search</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover data-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Client</th>
                        <th>Invoice #</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Reference</th>
                        <th>Notes</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($payments as $payment): ?>
                    <tr>
                        <td><?php echo Helper::formatDate($payment['payment_date'], 'M d, Y'); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($payment['client_name'] ?? 'N/A'); ?></strong><br>
                            <small class="text-muted"><?php echo htmlspecialchars($payment['client_code'] ?? ''); ?></small>
                        </td>
                        <td>
                            <?php if ($payment['invoice_number']): ?>
                            <a href="invoice-view.php?id=<?php echo $payment['invoice_id']; ?>"><?php echo htmlspecialchars($payment['invoice_number']); ?></a>
                            <?php else: ?>
                            -
                            <?php endif; ?>
                        </td>
                        <td><strong><?php echo Helper::formatCurrency($payment['amount']); ?></strong></td>
                        <td><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></td>
                        <td><?php echo htmlspecialchars($payment['reference_number'] ?? '-'); ?></td>
                        <td><?php echo htmlspecialchars($payment['notes'] ?? '-'); ?></td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($payments)): ?>
                    <tr>
                        <td colspan="7" class="text-center text-muted">No payments found</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

