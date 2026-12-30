<?php

function getMenu(string $role): array
{
    switch (strtolower(trim($role))) {
        case "admin":
            return [
                "admin"  => "Dashboard",
                "foods"  => "Manage Foods",
                "orders" => "Manage Orders",
                "users"  => "Manage Users",
                "sales"  => "Sales Report",
            ];
        case "chef":
        case "delivery":
        case "customer":
        default:
            return [];
    }
}
function dashboardPage(string $role): string
{
    return array_key_first(getMenu($role)) ?? "login";
}

function redirect(string $action): void
{
    header("Location: index.php?action=" . $action);
    exit;
}

function showErrorPage(int $status, string $heading, string $text): void
{
    http_response_code($status);
    $title = $heading;
    $errorPath = __DIR__ . "/../views/errors/error.php";
    if (is_file($errorPath)) {
        require_once $errorPath;
    } else {
        echo "<h1>{$status} - " . htmlspecialchars($heading, ENT_QUOTES, "UTF-8") . "</h1>";
        echo "<p>" . htmlspecialchars($text, ENT_QUOTES, "UTF-8") . "</p>";
    }
    exit;
}

function currentPage(): string
{
    $action = $_GET["action"] ?? "login";
    return is_string($action) ? $action : "login";
}
