<?php

session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}

require_once __DIR__ . '/../src/config/connection.php';
require_once __DIR__ . '/../src/Models/AuthModel.php';
require_once __DIR__ . '/../src/Controllers/AuthController.php';

$model = new AuthModel($conn);
$controller = new AuthController($model);


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_login'])) {
    $controller->login();
} else {
    
    include __DIR__ . '/../src/Views/login.php';
    
    if (isset($_SESSION['msg'])) {
        unset($_SESSION['msg']);
        unset($_SESSION['msg_type']);
    }
}