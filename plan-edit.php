<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$page_title = 'Edit Plan';

$plan_obj = new Plan();
$id = $_GET['id'] ?? 0;
$plan_data = $plan_obj->getById($id);

if (!$plan_data) {
    Helper::redirect('plans.php', 'Plan not found', 'danger');
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data = [
        'plan_name' => $_POST['plan_name'],
        'description' => $_POST['description'] ?? null,
        'upload_speed' => (int)$_POST['upload_speed'],
        'download_speed' => (int)$_POST['download_speed'],
        'price' => (float)$_POST['price'],
        'billing_cycle' => $_POST['billing_cycle'] ?? 'monthly',
        'status' => $_POST['status'] ?? 'active'
    ];

    $result = $plan_obj->update($id, $data);
    
    if ($result['success']) {
        Helper::redirect('plans.php', 'Plan updated successfully');
    } else {
        $error = $result['message'];
    }
    
    // Refresh plan data
    $plan_data = $plan_obj->getById($id);
}

require_once 'includes/header.php';
?>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0"><i class="fas fa-box"></i> Edit Plan: <?php echo htmlspecialchars($plan_data['plan_name']); ?></h5>
    </div>
    <div class="card-body">
        <?php if (isset($error)): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="plan_name" class="form-label">Plan Name <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="plan_name" name="plan_name" required value="<?php echo htmlspecialchars($plan_data['plan_name']); ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"><?php echo htmlspecialchars($plan_data['description'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="upload_speed" class="form-label">Upload Speed (Mbps) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="upload_speed" name="upload_speed" required min="1" value="<?php echo $plan_data['upload_speed']; ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="download_speed" class="form-label">Download Speed (Mbps) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="download_speed" name="download_speed" required min="1" value="<?php echo $plan_data['download_speed']; ?>">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Price <span class="text-danger">*</span></label>
                        <input type="number" class="form-control" id="price" name="price" required step="0.01" min="0" value="<?php echo $plan_data['price']; ?>">
                    </div>
                    
                    <div class="mb-3">
                        <label for="billing_cycle" class="form-label">Billing Cycle <span class="text-danger">*</span></label>
                        <select class="form-select" id="billing_cycle" name="billing_cycle" required>
                            <option value="monthly" <?php echo ($plan_data['billing_cycle'] === 'monthly') ? 'selected' : ''; ?>>Monthly</option>
                            <option value="quarterly" <?php echo ($plan_data['billing_cycle'] === 'quarterly') ? 'selected' : ''; ?>>Quarterly</option>
                            <option value="yearly" <?php echo ($plan_data['billing_cycle'] === 'yearly') ? 'selected' : ''; ?>>Yearly</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status">
                            <option value="active" <?php echo ($plan_data['status'] === 'active') ? 'selected' : ''; ?>>Active</option>
                            <option value="inactive" <?php echo ($plan_data['status'] === 'inactive') ? 'selected' : ''; ?>>Inactive</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Plan</button>
                <a href="plans.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>

