<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$id = $_GET['id'] ?? 0;

$plan = new Plan();
$result = $plan->delete($id);

if ($result['success']) {
    Helper::redirect('plans.php', 'Plan deleted successfully');
} else {
    Helper::redirect('plans.php', $result['message'], 'danger');
}

