<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../helpers/navigation.php";
require_once __DIR__ . "/../helpers/session.php";
require_once __DIR__ . "/../helpers/api.php";
require_once __DIR__ . "/../controllers/CustomerController.php";

$customer = loggedInCustomer();
if ($customer === null) {
    json_response(["error" => "Please log in"], 401);
}
$q = is_string($_GET["q"] ?? "") ? trim($_GET["q"] ?? "") : "";
json_response(["orders" => searchOrders((int) $customer["id"], $q)]);
