<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Reports';

$dashboard = new Dashboard();
$stats = $dashboard->getStatistics();
$monthly_revenue = $dashboard->getMonthlyRevenue(12);

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Reports</h5>
    </div>
    <div class="card-body">
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card stat-card stat-success">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Total Revenue</h6>
                        <h3><?php echo Helper::formatCurrency($stats['total_revenue'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card stat-info">
                    <div class="card-body text-center">
                        <h6 class="text-muted">This Month</h6>
                        <h3><?php echo Helper::formatCurrency($stats['monthly_revenue'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card stat-warning">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Pending Amount</h6>
                        <h3><?php echo Helper::formatCurrency($stats['pending_amount'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card stat-card stat-danger">
                    <div class="card-body text-center">
                        <h6 class="text-muted">Overdue</h6>
                        <h3><?php echo number_format($stats['overdue_invoices'] ?? 0); ?></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Monthly Revenue Chart</h5>
            </div>
            <div class="card-body">
                <canvas id="revenueChart" height="60"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="<?php echo BASE_URL; ?>assets/chartjs/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: [<?php echo implode(',', array_map(function($r) { return "'" . date('M Y', strtotime($r['month'] . '-01')) . "'"; }, $monthly_revenue)); ?>],
        datasets: [{
            label: 'Revenue',
            data: [<?php echo implode(',', array_column($monthly_revenue, 'revenue')); ?>],
            backgroundColor: 'rgba(13, 110, 253, 0.8)',
            borderColor: 'rgb(13, 110, 253)',
            borderWidth: 1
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
        }
    }
});
</script>

<?php require_once 'includes/footer.php'; ?>

