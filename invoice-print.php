<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$id = $_GET['id'] ?? 0;

$invoice_obj = new Invoice();
$invoice = $invoice_obj->getById($id);

if (!$invoice) {
    die('Invoice not found');
}

$company_name = Helper::getSetting('company_name', 'ISP Billing System');
$company_address = Helper::getSetting('company_address', '');
$company_phone = Helper::getSetting('company_phone', '');
$company_email = Helper::getSetting('company_email', '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #<?php echo htmlspecialchars($invoice['invoice_number']); ?></title>
    <link href="<?php echo BASE_URL; ?>assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
        body {
            font-size: 12pt;
            padding: 20px;
        }
        .invoice-header {
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        .invoice-footer {
            border-top: 2px solid #000;
            padding-top: 20px;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <div class="no-print text-end mb-3">
        <button onclick="window.print()" class="btn btn-primary"><i class="fas fa-print"></i> Print</button>
        <a href="invoice-view.php?id=<?php echo $id; ?>" class="btn btn-secondary">Back</a>
    </div>

    <div class="invoice-header">
        <div class="row">
            <div class="col-md-6">
                <h2><?php echo htmlspecialchars($company_name); ?></h2>
                <?php if ($company_address): ?>
                <p><?php echo nl2br(htmlspecialchars($company_address)); ?></p>
                <?php endif; ?>
                <?php if ($company_phone): ?>
                <p>Phone: <?php echo htmlspecialchars($company_phone); ?></p>
                <?php endif; ?>
                <?php if ($company_email): ?>
                <p>Email: <?php echo htmlspecialchars($company_email); ?></p>
                <?php endif; ?>
            </div>
            <div class="col-md-6 text-end">
                <h3>INVOICE</h3>
                <p><strong>Invoice #:</strong> <?php echo htmlspecialchars($invoice['invoice_number']); ?></p>
                <p><strong>Date:</strong> <?php echo Helper::formatDate($invoice['created_at'], 'M d, Y'); ?></p>
                <p><strong>Due Date:</strong> <?php echo Helper::formatDate($invoice['due_date']); ?></p>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <h5>Bill To:</h5>
            <strong><?php echo htmlspecialchars($invoice['client_name']); ?></strong><br>
            <?php if ($invoice['client_code']): ?>
            <small>Code: <?php echo htmlspecialchars($invoice['client_code']); ?></small><br>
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
                    <small>
                        Period: <?php echo Helper::formatDate($invoice['billing_period_start'], 'M d, Y') . ' - ' . Helper::formatDate($invoice['billing_period_end'], 'M d, Y'); ?>
                    </small>
                </td>
                <td class="text-end"><?php echo Helper::formatCurrency($invoice['amount']); ?></td>
            </tr>
            <?php if ($invoice['discount'] > 0): ?>
            <tr>
                <td>Discount</td>
                <td class="text-end">-<?php echo Helper::formatCurrency($invoice['discount']); ?></td>
            </tr>
            <?php endif; ?>
            <?php if ($invoice['penalty'] > 0): ?>
            <tr>
                <td>Late Payment Penalty</td>
                <td class="text-end"><?php echo Helper::formatCurrency($invoice['penalty']); ?></td>
            </tr>
            <?php endif; ?>
            <tr class="table-active">
                <td><strong>Total Amount</strong></td>
                <td class="text-end"><strong><?php echo Helper::formatCurrency($invoice['total_amount']); ?></strong></td>
            </tr>
            <tr>
                <td>Paid Amount</td>
                <td class="text-end"><?php echo Helper::formatCurrency($invoice['paid_amount']); ?></td>
            </tr>
            <tr class="table-warning">
                <td><strong>Balance</strong></td>
                <td class="text-end"><strong><?php echo Helper::formatCurrency($invoice['total_amount'] - $invoice['paid_amount']); ?></strong></td>
            </tr>
        </tbody>
    </table>

    <div class="invoice-footer">
        <p><strong>Status:</strong> <?php echo ucfirst($invoice['status']); ?></p>
        <?php if (!empty($invoice['notes'])): ?>
        <p><strong>Notes:</strong> <?php echo nl2br(htmlspecialchars($invoice['notes'])); ?></p>
        <?php endif; ?>
        <p class="text-muted text-center"><small>Thank you for your business!</small></p>
    </div>

    <script src="<?php echo BASE_URL; ?>assets/jquery/jquery-3.7.0.min.js"></script>
    <script src="<?php echo BASE_URL; ?>assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>

