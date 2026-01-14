<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Generate Invoice';

$client_obj = new Client();
$invoice = new Invoice();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $client_id = $_POST['client_id'] ?? 0;
    $billing_date = $_POST['billing_date'] ?? date('Y-m-d');
    
    $result = $invoice->generateMonthlyInvoice($client_id, $billing_date);
    
    if ($result['success']) {
        Helper::redirect('invoice-view.php?id=' . $result['invoice_id'], 'Invoice generated successfully');
    } else {
        $error = $result['message'];
    }
}

// Get clients for dropdown
$clients_result = $client_obj->getAll(1, 1000, '', 'active');
$clients = $clients_result['data'];

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-file-invoice-dollar"></i> Generate Invoice</h5>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="client_id" class="form-label">Client <span class="text-danger">*</span></label>
                        <select class="form-select" id="client_id" name="client_id" required>
                            <option value="">Select Client</option>
                            <?php foreach ($clients as $c): ?>
                            <option value="<?php echo $c['id']; ?>" <?php echo (isset($_GET['client_id']) && $_GET['client_id'] == $c['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($c['client_code'] . ' - ' . $c['full_name']); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">Only active clients with assigned plans are shown</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="billing_date" class="form-label">Billing Date</label>
                        <input type="date" class="form-control" id="billing_date" name="billing_date" value="<?php echo date('Y-m-d'); ?>" required>
                        <small class="text-muted">Invoice will be generated for the billing period that includes this date</small>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> <strong>Note:</strong> The system will automatically calculate the billing period based on the client's plan billing cycle (monthly, quarterly, or yearly).
                    </div>
                    
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-file-invoice"></i> Generate Invoice</button>
                        <a href="invoices.php" class="btn btn-secondary">Cancel</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

