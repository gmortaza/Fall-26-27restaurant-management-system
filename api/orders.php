<?php
session_start();
require_once "../config/database.php";
require_once "../models/order.php";
require_once "../helpers/api.php";

$orderModel = new order($conn);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    json_response(['ok' => false, 'message' => 'Order status update is not available yet'], 501);
}
$status = trim($_GET['status'] ?? '');
if ($status === 'Select a Status') {
    $status = '';
}
$payment = trim($_GET['payment'] ?? '');
$date = trim($_GET['order_date'] ?? '');

$orders = $orderModel->filter($status, $payment, $date);
json_response(['ok' => true, 'data' => $orders]);
