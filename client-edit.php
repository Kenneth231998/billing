<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Edit Client';

$client_obj = new Client();
$plan = new Plan();
$plans = $plan->getAll('active');

$id = $_GET['id'] ?? 0;
$client = $client_obj->getById($id);

if (!$client) {
    Helper::redirect('clients.php', 'Client not found', 'danger');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'full_name' => $_POST['full_name'],
        'email' => $_POST['email'] ?? null,
        'phone' => $_POST['phone'] ?? null,
        'address' => $_POST['address'] ?? null,
        'city' => $_POST['city'] ?? null,
        'state' => $_POST['state'] ?? null,
        'zip_code' => $_POST['zip_code'] ?? null,
        'ip_address' => $_POST['ip_address'] ?? null,
        'mac_address' => $_POST['mac_address'] ?? null,
        'ip_type' => $_POST['ip_type'] ?? 'dynamic',
        'plan_id' => $_POST['plan_id'] ? (int)$_POST['plan_id'] : null,
        'connection_date' => $_POST['connection_date'] ?? null,
        'expiration_date' => $_POST['expiration_date'] ?? null,
        'status' => $_POST['status'] ?? 'active',
        'username' => $_POST['username'] ?? null,
        'notes' => $_POST['notes'] ?? null
    ];

    if (!empty($_POST['password'])) {
        $data['password'] = $_POST['password'];
    }

    $result = $client_obj->update($id, $data);
    
    if ($result['success']) {
        Helper::redirect('clients.php', 'Client updated successfully');
    } else {
        $error = $result['message'];
    }
    
    // Refresh client data
    $client = $client_obj->getById($id);
}

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-user-edit"></i> Edit Client: <?php echo htmlspecialchars($client['client_code']); ?></h5>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Basic Information</h6>
                    
                    <div class="mb-3">
                        <label class="form-label">Client Code</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($client['client_code']); ?>" disabled>
                    </div>
                    
                    <div class="mb-3">
                        <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="full_name" name="full_name" required value="<?php echo htmlspecialchars($client['full_name']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($client['email'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($client['phone'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea class="form-control" id="address" name="address" rows="2"><?php echo htmlspecialchars($client['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="city" class="form-label">City</label>
                                <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($client['city'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="state" class="form-label">State/Province</label>
                                <input type="text" class="form-control" id="state" name="state" value="<?php echo htmlspecialchars($client['state'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="zip_code" class="form-label">Zip Code</label>
                        <input type="text" class="form-control" id="zip_code" name="zip_code" value="<?php echo htmlspecialchars($client['zip_code'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="col-md-6">
                    <h6 class="border-bottom pb-2 mb-3">Service Information</h6>
                    
                    <div class="mb-3">
                        <label for="plan_id" class="form-label">Plan</label>
                        <select class="form-select" id="plan_id" name="plan_id">
                            <option value="">Select Plan</option>
                            <?php foreach ($plans as $p): ?>
                            <option value="<?php echo $p['id']; ?>" <?php echo ($client['plan_id'] == $p['id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($p['plan_name'] . ' - ' . Helper::formatCurrency($p['price'])); ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="connection_date" class="form-label">Connection Date</label>
                        <input type="date" class="form-control" id="connection_date" name="connection_date" value="<?php echo $client['connection_date'] ?? date('Y-m-d'); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="expiration_date" class="form-label">Expiration Date</label>
                        <input type="date" class="form-control" id="expiration_date" name="expiration_date" value="<?php echo $client['expiration_date'] ?? ''; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo ($client['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($client['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                            <option value="suspended" <?php echo ($client['status'] === 'suspended') ? 'selected' : ''; ?>>Suspended</option>
                            <option value="expired" <?php echo ($client['status'] === 'expired') ? 'selected' : ''; ?>>Expired</option>
                        </select>
                    </div>
                    
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Network Information</h6>
                    
                    <div class="mb-3">
                        <label for="ip_type" class="form-label">IP Type</label>
                        <select class="form-select" id="ip_type" name="ip_type">
                            <option value="dynamic" <?php echo ($client['ip_type'] === 'dynamic') ? 'selected' : ''; ?>>Dynamic</option>
                            <option value="static" <?php echo ($client['ip_type'] === 'static') ? 'selected' : ''; ?>>Static</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="ip_address" class="form-label">IP Address</label>
                        <input type="text" class="form-control" id="ip_address" name="ip_address" placeholder="e.g., 192.168.1.100" value="<?php echo htmlspecialchars($client['ip_address'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="mac_address" class="form-label">MAC Address</label>
                        <input type="text" class="form-control" id="mac_address" name="mac_address" placeholder="e.g., 00:11:22:33:44:55" value="<?php echo htmlspecialchars($client['mac_address'] ?? ''); ?>">
                    </div>
                    
                    <h6 class="border-bottom pb-2 mb-3 mt-4">Client Portal Access</h6>
                    
                    <div class="mb-3">
                        <label for="username" class="form-label">Username (for client portal)</label>
                        <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($client['username'] ?? ''); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password (leave empty to keep current)</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Enter new password to change">
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Notes</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"><?php echo htmlspecialchars($client['notes'] ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Client</button>
                <a href="client-view.php?id=<?php echo $id; ?>" class="btn btn-info"><i class="fas fa-eye"></i> View Client</a>
                <a href="clients.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

