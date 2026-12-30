<?php
session_start();
require_once "../config/database.php";
require_once "../models/sales.php";
require_once "../helpers/api.php";

$saleModel = new sales($conn);
$from = trim($_GET['from_date'] ?? '');
$to = trim($_GET['to_date'] ?? '');

$report = $saleModel->summary($from, $to);
json_response(['ok' => true, 'data' => $report]);


