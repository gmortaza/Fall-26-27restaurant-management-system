<?php
session_start();
require_once "../helpers/api.php";

if (!isset($_SESSION['user'])) {
    json_response(['ok' => false, 'logged_in' => false, 'message' => 'Unauthorized'], 401);
}

json_response([
    'ok' => true,
    'logged_in' => true,
    'user' => $_SESSION['user']
]);

