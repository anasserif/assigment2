<?php
session_start();



$role = $_SESSION['role'] ?? 'user';

$type = $_GET['type'] ?? 'user';
$allowed = ['user', 'admin'];

if (!in_array($type, $allowed, true)) {
    http_response_code(400);
    exit("Bad Request");
}

if ($type === 'admin' && $role !== 'admin') {
    http_response_code(403);
    exit("Forbidden");
}

if ($type === 'admin') {
    include "reports/admin_report.php";
} else {
    include "reports/user_report.php";
}
