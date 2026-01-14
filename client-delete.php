<?php
require_once 'config/config.php';

$auth = new Auth();
$auth->requireLogin();

$id = $_GET['id'] ?? 0;

$client = new Client();
$result = $client->delete($id);

if ($result['success']) {
    Helper::redirect('clients.php', 'Client deleted successfully');
} else {
    Helper::redirect('clients.php', $result['message'], 'danger');
}

