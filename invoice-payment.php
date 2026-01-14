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

$page_title = 'Record Payment';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $payment_data = [
        'payment_date' => $_POST['payment_date'],
        'amount' => (float)$_POST['amount'],
        'payment_method' => $_POST['payment_method'],
        'reference_number' => $_POST['reference_number'] ?? null,
        'notes' => $_POST['notes'] ?? null
    ];

    $result = $invoice_obj->recordPayment($id, $payment_data);
    
    if ($result['success']) {
        Helper::redirect('invoice-view.php?id=' . $id, 'Payment recorded successfully');
    } else {
        $error = $result['message'];
    }
    
    // Refresh invoice data
    $invoice = $invoice_obj->getById($id);
}

$balance = $invoice['total_amount'] - $invoice['paid_amount'];

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Record Payment - Invoice #<?php echo htmlspecialchars($invoice['invoice_number']); ?></h5>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="row mb-4">
            <div class="col-md-6">
                <strong>Client:</strong> <?php echo htmlspecialchars($invoice['client_name']); ?><br>
                <strong>Invoice Amount:</strong> <?php echo Helper::formatCurrency($invoice['total_amount']); ?><br>
                <strong>Paid Amount:</strong> <?php echo Helper::formatCurrency($invoice['paid_amount']); ?><br>
                <strong>Balance:</strong> <span class="text-danger"><?php echo Helper::formatCurrency($balance); ?></span>
            </div>
        </div>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" id="payment_date" name="payment_date" required value="<?php echo date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Payment Amount <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="amount" name="amount" required step="0.01" min="0.01" max="<?php echo $balance; ?>" value="<?php echo $balance; ?>">
                        <small class="text-muted">Maximum: <?php echo Helper::formatCurrency($balance); ?></small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
                        <select class="form-select" id="payment_method" name="payment_method" required>
                            <option value="cash" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'cash') ? 'selected' : ''; ?>>Cash</option>
                            <option value="bank_transfer" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'bank_transfer') ? 'selected' : ''; ?>>Bank Transfer</option>
                            <option value="gcash" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'gcash') ? 'selected' : ''; ?>>GCash</option>
                            <option value="paypal" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'paypal') ? 'selected' : ''; ?>>PayPal</option>
                            <option value="paymaya" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'paymaya') ? 'selected' : ''; ?>>PayMaya</option>
                            <option value="check" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'check') ? 'selected' : ''; ?>>Check</option>
                            <option value="other" <?php echo (isset($_POST['payment_method']) && $_POST['payment_method'] === 'other') ? 'selected' : ''; ?>>Other</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="reference_number" class="form-label">Reference Number</label>
                        <input type="text" class="form-control" id="reference_number" name="reference_number" placeholder="Transaction ID, Check #, etc." value="<?php echo htmlspecialchars($_POST['reference_number'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($_POST['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Record Payment</button>
                        <a href="invoice-view.php?id=<?php echo $id; ?>" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

