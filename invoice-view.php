<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$id = $_GET['id'] ?? 0;

$invoice_obj = new Invoice();
$invoice = $invoice_obj->getById($id);

if (!$invoice) {
    Helper::redirect('invoices.php', 'Invoice not found', 'danger');
}

$page_title = 'Invoice: ' . $invoice['invoice_number'];

require_once 'includes/header.php';
?>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Invoice Details</h5>
                <div>
                    <a href="invoice-print.php?id=<?php echo $id; ?>" class="btn btn-sm btn-secondary" target="_blank"><i class="fas fa-print"></i> Print</a>
                    <a href="invoice-payment.php?id=<?php echo $id; ?>" class="btn btn-sm btn-success"><i class="fas fa-money-bill-wave"></i> Record Payment</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h6>Bill To:</h6>
                        <strong><?php echo htmlspecialchars($invoice['client_name']); ?></strong><br>
                        <?php if ($invoice['client_code']): ?>
                        <small class="text-muted">Code: <?php echo htmlspecialchars($invoice['client_code']); ?></small><br>
                        <?php endif; ?>
                        <?php if ($invoice['client_address']): ?>
                        <?php echo nl2br(htmlspecialchars($invoice['client_address'])); ?><br>
                        <?php endif; ?>
                        <?php if ($invoice['client_phone']): ?>
                        Phone: <?php echo htmlspecialchars($invoice['client_phone']); ?><br>
                        <?php endif; ?>
                        <?php if ($invoice['client_email']): ?>
                        Email: <?php echo htmlspecialchars($invoice['client_email']); ?>
                        <?php endif; ?>
                    </div>
                    <div class="col-md-6 text-end">
                        <h6>Invoice Information</h6>
                        <strong>Invoice #:</strong> <?php echo htmlspecialchars($invoice['invoice_number']); ?><br>
                        <strong>Date:</strong> <?php echo Helper::formatDate($invoice['created_at'], 'M d, Y'); ?><br>
                        <strong>Due Date:</strong> <?php echo Helper::formatDate($invoice['due_date']); ?><br>
                        <strong>Period:</strong> <?php echo Helper::formatDate($invoice['billing_period_start'], 'M d, Y') . ' - ' . Helper::formatDate($invoice['billing_period_end'], 'M d, Y'); ?>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Description</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($invoice['plan_name'] ?? 'Internet Service'); ?></strong><br>
                                <small class="text-muted">
                                    Period: <?php echo Helper::formatDate($invoice['billing_period_start'], 'M d, Y') . ' - ' . Helper::formatDate($invoice['billing_period_end'], 'M d, Y'); ?>
                                </small>
                            </td>
                            <td class="text-end"><?php echo Helper::formatCurrency($invoice['amount']); ?></td>
                        </tr>
                        <?php if ($invoice['discount'] > 0): ?>
                        <tr>
                            <td>Discount</td>
                            <td class="text-end text-success">-<?php echo Helper::formatCurrency($invoice['discount']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <?php if ($invoice['penalty'] > 0): ?>
                        <tr>
                            <td>Late Payment Penalty</td>
                            <td class="text-end text-danger"><?php echo Helper::formatCurrency($invoice['penalty']); ?></td>
                        </tr>
                        <?php endif; ?>
                        <tr class="table-active">
                            <td><strong>Total Amount</strong></td>
                            <td class="text-end"><strong><?php echo Helper::formatCurrency($invoice['total_amount']); ?></strong></td>
                        </tr>
                        <tr>
                            <td>Paid Amount</td>
                            <td class="text-end text-success"><?php echo Helper::formatCurrency($invoice['paid_amount']); ?></td>
                        </tr>
                        <tr class="table-warning">
                            <td><strong>Balance</strong></td>
                            <td class="text-end"><strong><?php echo Helper::formatCurrency($invoice['total_amount'] - $invoice['paid_amount']); ?></strong></td>
                        </tr>
                    </tbody>
                </table>

                <div class="mb-3">
                    <strong>Status:</strong>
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
                </div>

                <?php if (!empty($invoice['notes'])): ?>
                <div class="alert alert-info">
                    <strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($invoice['notes'])); ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Payment History</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($invoice['payments'])): ?>
                <div class="list-group">
                    <?php foreach ($invoice['payments'] as $payment): ?>
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <div>
                                <strong><?php echo Helper::formatCurrency($payment['amount']); ?></strong><br>
                                <small class="text-muted"><?php echo Helper::formatDate($payment['payment_date']); ?></small><br>
                                <small><?php echo ucfirst(str_replace('_', ' ', $payment['payment_method'])); ?></small>
                            </div>
                        </div>
                        <?php if ($payment['reference_number']): ?>
                        <small class="text-muted">Ref: <?php echo htmlspecialchars($payment['reference_number']); ?></small>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php else: ?>
                <p class="text-muted text-center">No payments recorded</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

