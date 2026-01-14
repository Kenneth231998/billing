<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireRole('admin');

$page_title = 'Settings';

$database = new Database();
$conn = $database->getConnection();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $settings = [
        'company_name' => $_POST['company_name'] ?? '',
        'company_address' => $_POST['company_address'] ?? '',
        'company_phone' => $_POST['company_phone'] ?? '',
        'company_email' => $_POST['company_email'] ?? '',
        'late_payment_penalty' => $_POST['late_payment_penalty'] ?? '50.00',
        'penalty_days' => $_POST['penalty_days'] ?? '7',
        'currency' => $_POST['currency'] ?? 'USD',
        'invoice_prefix' => $_POST['invoice_prefix'] ?? 'INV',
        'tax_rate' => $_POST['tax_rate'] ?? '0.00',
        'sms_provider' => $_POST['sms_provider'] ?? 'twilio',
        'sms_api_key' => $_POST['sms_api_key'] ?? '',
        'sms_api_secret' => $_POST['sms_api_secret'] ?? '',
        'sms_sender_id' => $_POST['sms_sender_id'] ?? '',
        'sms_country_code' => $_POST['sms_country_code'] ?? '+1',
        'sms_api_url' => $_POST['sms_api_url'] ?? '',
        'sms_due_date_template' => $_POST['sms_due_date_template'] ?? ''
    ];

    foreach ($settings as $key => $value) {
        Helper::updateSetting($key, $value);
    }

    Helper::redirect('settings.php', 'Settings updated successfully');
}

// Get current settings
$current_settings = [];
$stmt = $conn->query("SELECT setting_key, setting_value FROM settings");
$rows = $stmt->fetchAll();
foreach ($rows as $row) {
    $current_settings[$row['setting_key']] = $row['setting_value'];
}

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-cog"></i> System Settings</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Company Information</h6>
                    
                    <div class="mb-3">
                        <label for="company_name" class="form-label">Company Name</label>
                        <input type="text" class="form-control" id="company_name" name="company_name" value="<?php echo htmlspecialchars($current_settings['company_name'] ?? 'ISP Billing System'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="company_address" class="form-label">Company Address</label>
                        <textarea class="form-control" id="company_address" name="company_address" rows="3"><?php echo htmlspecialchars($current_settings['company_address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="company_phone" class="form-label">Company Phone</label>
                        <input type="text" class="form-control" id="company_phone" name="company_phone" value="<?php echo htmlspecialchars($current_settings['company_phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="company_email" class="form-label">Company Email</label>
                        <input type="email" class="form-control" id="company_email" name="company_email" value="<?php echo htmlspecialchars($current_settings['company_email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Billing Settings</h6>
                    
                    <div class="mb-3">
                        <label for="currency" class="form-label">Currency</label>
                        <select class="form-select" id="currency" name="currency">
                            <option value="USD" <?php echo ($current_settings['currency'] ?? 'USD') === 'USD' ? 'selected' : ''; ?>>USD ($)</option>
                            <option value="PHP" <?php echo ($current_settings['currency'] ?? '') === 'PHP' ? 'selected' : ''; ?>>PHP (₱)</option>
                            <option value="EUR" <?php echo ($current_settings['currency'] ?? '') === 'EUR' ? 'selected' : ''; ?>>EUR (€)</option>
                            <option value="GBP" <?php echo ($current_settings['currency'] ?? '') === 'GBP' ? 'selected' : ''; ?>>GBP (£)</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="invoice_prefix" class="form-label">Invoice Prefix</label>
                        <input type="text" class="form-control" id="invoice_prefix" name="invoice_prefix" value="<?php echo htmlspecialchars($current_settings['invoice_prefix'] ?? 'INV'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="late_payment_penalty" class="form-label">Late Payment Penalty Amount</label>
                        <input type="number" class="form-control" id="late_payment_penalty" name="late_payment_penalty" step="0.01" min="0" value="<?php echo htmlspecialchars($current_settings['late_payment_penalty'] ?? '50.00'); ?>" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="penalty_days" class="form-label">Days Before Penalty Applied</label>
                        <input type="number" class="form-control" id="penalty_days" name="penalty_days" min="0" value="<?php echo htmlspecialchars($current_settings['penalty_days'] ?? '7'); ?>" required>
                        <small class="text-muted">Number of days after due date before penalty is applied</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="tax_rate" class="form-label">Tax Rate (%)</label>
                        <input type="number" class="form-control" id="tax_rate" name="tax_rate" step="0.01" min="0" max="100" value="<?php echo htmlspecialchars($current_settings['tax_rate'] ?? '0.00'); ?>" required>
                        <small class="text-muted">Tax rate percentage (0-100)</small>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12">
                    <h6 class="border-bottom pb-2 mb-3">SMS/Text Blast Settings</h6>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sms_provider" class="form-label">SMS Provider</label>
                        <select class="form-select" id="sms_provider" name="sms_provider">
                            <option value="twilio" <?php echo ($current_settings['sms_provider'] ?? 'twilio') === 'twilio' ? 'selected' : ''; ?>>Twilio</option>
                            <option value="nexmo" <?php echo ($current_settings['sms_provider'] ?? '') === 'nexmo' ? 'selected' : ''; ?>>Nexmo/Vonage</option>
                            <option value="semaphore" <?php echo ($current_settings['sms_provider'] ?? '') === 'semaphore' ? 'selected' : ''; ?>>Semaphore (Philippines)</option>
                            <option value="custom" <?php echo ($current_settings['sms_provider'] ?? '') === 'custom' ? 'selected' : ''; ?>>Custom API</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="sms_api_key" class="form-label">API Key / Account SID</label>
                        <input type="text" class="form-control" id="sms_api_key" name="sms_api_key" value="<?php echo htmlspecialchars($current_settings['sms_api_key'] ?? ''); ?>" placeholder="Your SMS API Key">
                        <small class="text-muted">For Twilio: Account SID | For Nexmo/Semaphore: API Key</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="sms_api_secret" class="form-label">API Secret / Auth Token</label>
                        <input type="password" class="form-control" id="sms_api_secret" name="sms_api_secret" value="<?php echo htmlspecialchars($current_settings['sms_api_secret'] ?? ''); ?>" placeholder="Your SMS API Secret">
                        <small class="text-muted">For Twilio: Auth Token | For Nexmo/Semaphore: API Secret</small>
                    </div>
                </div>
                
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="sms_sender_id" class="form-label">Sender ID / From Number</label>
                        <input type="text" class="form-control" id="sms_sender_id" name="sms_sender_id" value="<?php echo htmlspecialchars($current_settings['sms_sender_id'] ?? ''); ?>" placeholder="Your phone number or sender name">
                        <small class="text-muted">The number or name that appears as sender</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="sms_country_code" class="form-label">Default Country Code</label>
                        <input type="text" class="form-control" id="sms_country_code" name="sms_country_code" value="<?php echo htmlspecialchars($current_settings['sms_country_code'] ?? '+1'); ?>" placeholder="+1">
                        <small class="text-muted">Country code prefix for phone numbers (e.g., +1 for US, +63 for PH)</small>
                    </div>
                    
                    <div class="mb-3" id="custom_api_url_group" style="<?php echo ($current_settings['sms_provider'] ?? 'twilio') !== 'custom' ? 'display:none;' : ''; ?>">
                        <label for="sms_api_url" class="form-label">Custom API URL</label>
                        <input type="url" class="form-control" id="sms_api_url" name="sms_api_url" value="<?php echo htmlspecialchars($current_settings['sms_api_url'] ?? ''); ?>" placeholder="https://api.example.com/sms">
                        <small class="text-muted">URL endpoint for custom SMS API</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="sms_due_date_template" class="form-label">Due Date Message Template</label>
                        <textarea class="form-control" id="sms_due_date_template" name="sms_due_date_template" rows="3" placeholder="Hi {name}, your invoice {invoice_number} with balance {balance} is due on {due_date}..."><?php echo htmlspecialchars($current_settings['sms_due_date_template'] ?? ''); ?></textarea>
                        <small class="text-muted">Placeholders: {name}, {invoice_number}, {due_date}, {balance}, {client_code}</small>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Settings</button>
            </div>
        </form>
        
        <script>
            document.getElementById('sms_provider').addEventListener('change', function() {
                var customUrlGroup = document.getElementById('custom_api_url_group');
                if (this.value === 'custom') {
                    customUrlGroup.style.display = 'block';
                } else {
                    customUrlGroup.style.display = 'none';
                }
            });
        </script>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

