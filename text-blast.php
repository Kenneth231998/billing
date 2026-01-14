<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Text Blast - Due Dates';

$invoice = new Invoice();
$sms = new SMS();

// Get clients with due dates
$days_ahead = $_GET['days'] ?? 7;
$clients_with_due = $invoice->getClientsWithDueDates($days_ahead);

$message = '';
$results = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_blast'])) {
    $selected_clients = $_POST['clients'] ?? [];
    $custom_message = $_POST['message'] ?? '';
    
    if (empty($selected_clients)) {
        $error = 'Please select at least one client';
    } elseif (empty($custom_message)) {
        $error = 'Please enter a message to send';
    } else {
        // Get selected clients' phone numbers and send personalized messages
        $recipients = [];
        $sent_results = ['success' => 0, 'failed' => 0, 'details' => []];
        
        foreach ($selected_clients as $client_data) {
            $data = json_decode(base64_decode($client_data), true);
            if ($data && !empty($data['phone'])) {
                // Replace placeholders in message for each client
                $personalized_message = str_replace(
                    ['{name}', '{invoice_number}', '{due_date}', '{balance}', '{client_code}'],
                    [$data['name'], $data['invoice_number'], $data['due_date'], $data['balance'], $data['client_code']],
                    $custom_message
                );
                
                // Send SMS to this client
                $result = $sms->send($data['phone'], $personalized_message);
                
                if ($result['success']) {
                    $sent_results['success']++;
                } else {
                    $sent_results['failed']++;
                }
                
                $sent_results['details'][] = [
                    'phone' => $data['phone'],
                    'name' => $data['name'],
                    'success' => $result['success'],
                    'message' => $result['message'] ?? ''
                ];
            }
        }
        
        $results = $sent_results;
        
        if ($results['success'] > 0) {
            $message = "Successfully sent {$results['success']} message(s). " . ($results['failed'] > 0 ? "Failed: {$results['failed']}" : "");
        } else {
            $error = "Failed to send messages. Please check your SMS configuration.";
        }
    }
}

// Generate default message template
$default_message = Helper::getSetting('sms_due_date_template', '');
if (empty($default_message)) {
    $default_message = "Hi {name}, your invoice {invoice_number} with balance {balance} is due on {due_date}. Please settle to avoid service interruption. Thank you!";
}

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-sms"></i> Text Blast - Due Dates</h5>
        <div>
            <form method="GET" class="d-inline">
                <select name="days" class="form-select form-select-sm d-inline-block" style="width: auto;" onchange="this.form.submit()">
                    <option value="3" <?php echo $days_ahead == 3 ? 'selected' : ''; ?>>Next 3 Days</option>
                    <option value="7" <?php echo $days_ahead == 7 ? 'selected' : ''; ?>>Next 7 Days</option>
                    <option value="14" <?php echo $days_ahead == 14 ? 'selected' : ''; ?>>Next 14 Days</option>
                    <option value="30" <?php echo $days_ahead == 30 ? 'selected' : ''; ?>>Next 30 Days</option>
                </select>
            </form>
        </div>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        
        <?php if ($message): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>
        
        <?php if ($results && !empty($results['details'])): ?>
        <div class="alert alert-info">
            <strong>Send Results:</strong>
            <ul class="mb-0 mt-2">
                <?php foreach ($results['details'] as $detail): ?>
                <li>
                    <?php echo htmlspecialchars($detail['phone']); ?>: 
                    <?php if ($detail['success']): ?>
                        <span class="text-success">Success</span>
                    <?php else: ?>
                        <span class="text-danger">Failed - <?php echo htmlspecialchars($detail['message']); ?></span>
                    <?php endif; ?>
                </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endif; ?>

        <?php if (empty($clients_with_due)): ?>
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> No clients found with due dates in the next <?php echo $days_ahead; ?> days.
        </div>
        <?php else: ?>
        
        <form method="POST" id="blastForm">
            <div class="row mb-4">
                <div class="col-md-12">
                    <label class="form-label"><strong>Message Template</strong></label>
                    <textarea class="form-control" id="message" name="message" rows="4" required><?php echo htmlspecialchars($default_message); ?></textarea>
                    <small class="text-muted">
                        Available placeholders: {name}, {invoice_number}, {due_date}, {balance}, {client_code}
                    </small>
                </div>
            </div>

            <div class="mb-3">
                <button type="button" class="btn btn-sm btn-secondary" onclick="selectAll()">Select All</button>
                <button type="button" class="btn btn-sm btn-secondary" onclick="deselectAll()">Deselect All</button>
                <span class="ms-3 text-muted" id="selectedCount">0 selected</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th width="50">
                                <input type="checkbox" id="selectAllCheckbox" onchange="toggleAll(this)">
                            </th>
                            <th>Client</th>
                            <th>Invoice #</th>
                            <th>Due Date</th>
                            <th>Balance</th>
                            <th>Status</th>
                            <th>Phone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($clients_with_due as $client): 
                            $balance = $client['total_amount'] - $client['paid_amount'];
                            $due_date_formatted = Helper::formatDate($client['due_date'], 'M d, Y');
                            $days_until_due = (strtotime($client['due_date']) - strtotime(date('Y-m-d'))) / (60 * 60 * 24);
                            
                            // Prepare client data for encoding
                            $client_data = base64_encode(json_encode([
                                'phone' => $client['phone'],
                                'name' => $client['full_name'],
                                'invoice_number' => $client['invoice_number'],
                                'due_date' => $due_date_formatted,
                                'balance' => Helper::formatCurrency($balance),
                                'client_code' => $client['client_code']
                            ]));
                            
                            // Replace placeholders in message
                            $preview_message = str_replace(
                                ['{name}', '{invoice_number}', '{due_date}', '{balance}', '{client_code}'],
                                [$client['full_name'], $client['invoice_number'], $due_date_formatted, Helper::formatCurrency($balance), $client['client_code']],
                                $default_message
                            );
                        ?>
                        <tr>
                            <td>
                                <input type="checkbox" name="clients[]" value="<?php echo htmlspecialchars($client_data); ?>" 
                                       class="client-checkbox" onchange="updateSelectedCount()"
                                       data-name="<?php echo htmlspecialchars($client['full_name']); ?>"
                                       data-phone="<?php echo htmlspecialchars($client['phone']); ?>">
                            </td>
                            <td>
                                <strong><?php echo htmlspecialchars($client['full_name']); ?></strong><br>
                                <small class="text-muted"><?php echo htmlspecialchars($client['client_code']); ?></small>
                            </td>
                            <td><?php echo htmlspecialchars($client['invoice_number']); ?></td>
                            <td>
                                <?php echo $due_date_formatted; ?>
                                <?php if ($days_until_due < 0): ?>
                                    <span class="badge bg-danger ms-1">Overdue</span>
                                <?php elseif ($days_until_due <= 3): ?>
                                    <span class="badge bg-warning ms-1">Soon</span>
                                <?php endif; ?>
                            </td>
                            <td><strong><?php echo Helper::formatCurrency($balance); ?></strong></td>
                            <td>
                                <?php
                                $status_class = [
                                    'paid' => 'success',
                                    'pending' => 'warning',
                                    'overdue' => 'danger',
                                    'partial' => 'info'
                                ];
                                $class = $status_class[$client['status']] ?? 'secondary';
                                ?>
                                <span class="badge bg-<?php echo $class; ?>"><?php echo ucfirst($client['status']); ?></span>
                            </td>
                            <td><?php echo htmlspecialchars($client['phone']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                <button type="submit" name="send_blast" class="btn btn-primary btn-lg" onclick="return confirm('Are you sure you want to send text messages to selected clients?');">
                    <i class="fas fa-paper-plane"></i> Send Text Blast to Selected Clients
                </button>
                <a href="text-blast.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<script>
function toggleAll(checkbox) {
    var checkboxes = document.querySelectorAll('.client-checkbox');
    checkboxes.forEach(function(cb) {
        cb.checked = checkbox.checked;
    });
    updateSelectedCount();
}

function selectAll() {
    var checkboxes = document.querySelectorAll('.client-checkbox');
    checkboxes.forEach(function(cb) {
        cb.checked = true;
    });
    document.getElementById('selectAllCheckbox').checked = true;
    updateSelectedCount();
}

function deselectAll() {
    var checkboxes = document.querySelectorAll('.client-checkbox');
    checkboxes.forEach(function(cb) {
        cb.checked = false;
    });
    document.getElementById('selectAllCheckbox').checked = false;
    updateSelectedCount();
}

function updateSelectedCount() {
    var checked = document.querySelectorAll('.client-checkbox:checked').length;
    document.getElementById('selectedCount').textContent = checked + ' selected';
}

// Auto-replace placeholders when message template changes
document.getElementById('message').addEventListener('input', function() {
    // Update preview if needed
});
</script>

<?php require_once 'includes/footer.php'; ?>

