<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Dashboard';

$dashboard = new Dashboard();
$stats = $dashboard->getStatistics();
$recent_invoices = $dashboard->getRecentInvoices(5);
$recent_payments = $dashboard->getRecentPayments(5);
$expiring_clients = $dashboard->getExpiringClients(7, 5);
$monthly_revenue = $dashboard->getMonthlyRevenue(6);

require_once 'includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Active Clients</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['active_clients'] ?? 0); ?></h3>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-info">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Pending Invoices</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['pending_invoices'] ?? 0); ?></h3>
                    </div>
                    <div class="text-info">
                        <i class="fas fa-file-invoice fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Overdue</h6>
                        <h3 class="mb-0"><?php echo number_format($stats['overdue_invoices'] ?? 0); ?></h3>
                    </div>
                    <div class="text-danger">
                        <i class="fas fa-exclamation-triangle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stat-card stat-success">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-muted mb-1">Monthly Revenue</h6>
                        <h3 class="mb-0"><?php echo Helper::formatCurrency($stats['monthly_revenue'] ?? 0); ?></h3>
                    </div>
                    <div class="text-success">
                        <i class="fas fa-dollar-sign fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-chart-line"></i> Monthly Revenue</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="80"></canvas>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-info-circle"></i> Summary</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <td>Total Clients</td>
                        <td class="text-end"><strong><?php echo number_format($stats['total_clients'] ?? 0); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Active Plans</td>
                        <td class="text-end"><strong><?php echo number_format($stats['total_plans'] ?? 0); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Total Revenue</td>
                        <td class="text-end"><strong><?php echo Helper::formatCurrency($stats['total_revenue'] ?? 0); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Pending Amount</td>
                        <td class="text-end"><strong class="text-warning"><?php echo Helper::formatCurrency($stats['pending_amount'] ?? 0); ?></strong></td>
                    </tr>
                    <tr>
                        <td>Paid Invoices</td>
                        <td class="text-end"><strong><?php echo number_format($stats['paid_invoices'] ?? 0); ?></strong></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-file-invoice"></i> Recent Invoices</h5>
                <a href="invoices.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_invoices as $invoice): ?>
                            <tr>
                                <td><a href="invoice-view.php?id=<?php echo $invoice['id']; ?>"><?php echo htmlspecialchars($invoice['invoice_number']); ?></a></td>
                                <td><?php echo htmlspecialchars($invoice['client_name'] ?? 'N/A'); ?></td>
                                <td><?php echo Helper::formatCurrency($invoice['total_amount']); ?></td>
                                <td>
                                    <?php
                                    $status_class = [
                                        'paid' => 'success',
                                        'pending' => 'warning',
                                        'overdue' => 'danger',
                                        'partial' => 'info'
                                    ];
                                    $class = $status_class[$invoice['status']] ?? 'secondary';
                                    ?>
                                    <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($invoice['status']); ?></span>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_invoices)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No invoices found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Recent Payments</h5>
                <a href="payments.php" class="btn btn-sm btn-primary">View All</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Client</th>
                                <th>Amount</th>
                                <th>Method</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recent_payments as $payment): ?>
                            <tr>
                                <td><?php echo Helper::formatDate($payment['payment_date'], 'M d, Y'); ?></td>
                                <td><?php echo htmlspecialchars($payment['client_name'] ?? 'N/A'); ?></td>
                                <td><?php echo Helper::formatCurrency($payment['amount']); ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($recent_payments)): ?>
                            <tr>
                                <td colspan="4" class="text-center text-muted">No payments found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php if (!empty($expiring_clients)): ?>
<div class="row mt-4">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0"><i class="fas fa-exclamation-triangle text-warning"></i> Clients Expiring Soon (Next 7 Days)</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Client Code</th>
                                <th>Name</th>
                                <th>Expiration Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expiring_clients as $client): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($client['client_code']); ?></td>
                                <td><?php echo htmlspecialchars($client['full_name']); ?></td>
                                <td><?php echo Helper::formatDate($client['expiration_date'], 'M d, Y'); ?></td>
                                <td><span class="badge bg-warning">Expiring Soon</span></td>
                                <td><a href="client-edit.php?id=<?php echo $client['id']; ?>" class="btn btn-sm btn-primary">View</a></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<!-- Chart.js -->
<script src="<?php echo BASE_URL; ?>assets/chartjs/chart.umd.min.js"></script>
<script>
// Revenue Chart
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [<?php echo implode(',', array_map(function($r) { return "'" . date('M Y', strtotime($r['month'] . '-01')) . "'"; }, $monthly_revenue)); ?>],
        datasets: [{
            label: 'Revenue',
            data: [<?php echo implode(',', array_column($monthly_revenue, 'revenue')); ?>],
            borderColor: 'rgb(13, 110, 253)',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: false
            }
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

