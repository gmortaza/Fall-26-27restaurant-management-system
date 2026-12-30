<?php
session_start();
require_once "../config/database.php";
require_once "../models/user.php";
require_once "../helpers/api.php";

$userModel = new user($conn);
$by = trim($_GET['search_by'] ?? 'name');
$text = trim($_GET['search_text'] ?? '');

$users = $userModel->search($by, $text);
json_response(['ok' => true, 'data' => $users]);

