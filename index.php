<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);

$configFile = __DIR__ . "/config/config.php";
if (is_file($configFile)) {
    require_once $configFile;
}

require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/helpers/navigation.php";
require_once __DIR__ . "/helpers/session.php";
require_once __DIR__ . "/controllers/AuthController.php";
require_once __DIR__ . "/controllers/AdminController.php";

startSession();

$conn = getConnection();
$auth  = new AuthController($conn);
$admin = new AdminController($conn);

$action = $_GET["action"] ?? "home";

switch ($action) {
    case "login":
        $auth->login();
        exit;

    case "register":
        $auth->register();
        exit;

    case "logout":
        $auth->logout();
        exit;

    case "admin":
        $admin->index();
        exit;

    case "save_food":
        $admin->saveFood();
        exit;

    case "search":
        $admin->search();
        exit;

    case "customer":
        require __DIR__ . "/views/rms/customer.php";
        exit;

    case "chef":
        require __DIR__ . "/views/rms/chef.php";
        exit;

    case "delivery":
        require __DIR__ . "/views/rms/delivery.php";
        exit;

    case "home":
        require __DIR__ . "/views/rms/index.php";
        exit;

    default:
        showErrorPage(404, "Page not found", "Invalid action requested.");
}

