<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');

if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Not authenticated']);
    exit;
}

$admin_user_id = $_SESSION['admin_id'];
$passwordRaw = isset($_POST['password']) ? $_POST['password'] : '';
$passwordHashed = salt($passwordRaw);

$query = "SELECT id FROM admin WHERE id = '" . intval($admin_user_id) . "' AND password = '" . mysqli_real_escape_string($connection_database, $passwordHashed) . "'";
$res = mysqli_query($connection_database, $query);

if ($res && mysqli_num_rows($res) >= 1) {
    echo json_encode(['status' => 'ok']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid password']);
}
?>


