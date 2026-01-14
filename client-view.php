<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$id = $_GET['id'] ?? 0;

$client_obj = new Client();
$client = $client_obj->getById($id);

if (!$client) {
    Helper::redirect('clients.php', 'Client not found', 'danger');
}

$page_title = 'Client: ' . $client['client_code'];

$invoices = $client_obj->getInvoices($id);
$payments = $client_obj->getPayments($id);

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Client Information</h5>
                <a href="client-edit.php?id=<?php echo $id; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="40%">Client Code:</th>
                        <td><strong><?php echo htmlspecialchars($client['client_code']); ?></strong></td>
                    </tr>
                    <tr>
                        <th>Name:</th>
                        <td><?php echo htmlspecialchars($client['full_name']); ?></td>
                    </tr>
                    <tr>
                        <th>Email:</th>
                        <td><?php echo htmlspecialchars($client['email'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Phone:</th>
                        <td><?php echo htmlspecialchars($client['phone'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Address:</th>
                        <td><?php echo htmlspecialchars($client['address'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>Status:</th>
                        <td>
                            <?php
                            $status_class = [
                                'active' => 'success',
                                'inactive' => 'secondary',
                                'suspended' => 'warning',
                                'expired' => 'danger'
                            ];
                            $class = $status_class[$client['status']] ?? 'secondary';
                            ?>
                            <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($client['status']); ?></span>
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Service Information</h5>
            </div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr>
                        <th width="40%">Plan:</th>
                        <td><?php echo htmlspecialchars($client['plan_name'] ?? 'No Plan'); ?></td>
                    </tr>
                    <?php if ($client['plan_name']): ?>
                    <tr>
                        <th>Speed:</th>
                        <td><?php echo $client['download_speed']; ?> Mbps / <?php echo $client['upload_speed']; ?> Mbps</td>
                    </tr>
                    <tr>
                        <th>Price:</th>
                        <td><?php echo Helper::formatCurrency($client['plan_price']); ?></td>
                    </tr>
                    <?php endif; ?>
                    <tr>
                        <th>Connection Date:</th>
                        <td><?php echo Helper::formatDate($client['connection_date']); ?></td>
                    </tr>
                    <tr>
                        <th>Expiration Date:</th>
                        <td><?php echo Helper::formatDate($client['expiration_date']); ?></td>
                    </tr>
                    <tr>
                        <th>IP Type:</th>
                        <td><?php echo ucfirst($client['ip_type']); ?></td>
                    </tr>
                    <tr>
                        <th>IP Address:</th>
                        <td><?php echo htmlspecialchars($client['ip_address'] ?? '-'); ?></td>
                    </tr>
                    <tr>
                        <th>MAC Address:</th>
                        <td><?php echo htmlspecialchars($client['mac_address'] ?? '-'); ?></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoices</h5>
                <a href="invoice-generate.php?client_id=<?php echo $id; ?>" class="btn btn-sm btn-primary"><i class="fas fa-plus"></i> Generate Invoice</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Invoice #</th>
                                <th>Period</th>
                                <th>Due Date</th>
                                <th>Amount</th>
                                <th>Paid</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($invoices as $invoice): ?>
                            <tr>
                                <td><a href="invoice-view.php?id=<?php echo $invoice['id']; ?>"><?php echo htmlspecialchars($invoice['invoice_number']); ?></a></td>
                                <td><?php echo Helper::formatDate($invoice['billing_period_start'], 'M d') . ' - ' . Helper::formatDate($invoice['billing_period_end'], 'M d, Y'); ?></td>
                                <td><?php echo Helper::formatDate($invoice['due_date']); ?></td>
                                <td><?php echo Helper::formatCurrency($invoice['total_amount']); ?></td>
                                <td><?php echo Helper::formatCurrency($invoice['paid_amount']); ?></td>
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
                                <td>
                                    <a href="invoice-view.php?id=<?php echo $invoice['id']; ?>" class="btn btn-sm btn-info"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($invoices)): ?>
                            <tr>
                                <td colspan="7" class="text-center text-muted">No invoices found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header">
                <h5 class="mb-0">Payment History</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Invoice #</th>
                                <th>Amount</th>
                                <th>Method</th>
                                <th>Reference</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($payments as $payment): ?>
                            <tr>
                                <td><?php echo Helper::formatDate($payment['payment_date']); ?></td>
                                <td><?php echo htmlspecialchars($payment['invoice_number'] ?? '-'); ?></td>
                                <td><?php echo Helper::formatCurrency($payment['amount']); ?></td>
                                <td><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></td>
                                <td><?php echo htmlspecialchars($payment['reference_number'] ?? '-'); ?></td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($payments)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-muted">No payments found</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

