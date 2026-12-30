<?php
require_once __DIR__ . "/../models/user.php";
require_once __DIR__ . "/../models/order.php";
require_once __DIR__ . "/../models/sales.php";
require_once __DIR__ . "/../models/food.php";
require_once __DIR__ . "/../models/ActivityLog.php";

class AdminController
{
    private user $users;
    private order $orders;
    private sales $sales;
    private food $foods;
    private ActivityLog $log;

    public function __construct(mysqli $conn)
    {
        $this->users  = new user($conn);
        $this->orders = new order($conn);
        $this->sales  = new sales($conn);
        $this->foods  = new food($conn);
        $this->log    = new ActivityLog();
    }

    public function index(array $errors = []): void
    {
        $users = $this->users->search("name", "");

        $payments = ["cod" => "Cash On Delivery", "bkash" => "Bkash", "nagad" => "Nagad"];
        $status = $_GET["status"] ?? "";
        if ($status === "Select a Status") $status = "";
        $orders = $this->orders->filter($status, $payments[$_GET["payment"] ?? ""] ?? "", $_GET["order_date"] ?? "");

        $from = ($_GET["from_date"] ?? "") ?: "2000-01-01";
        $to = ($_GET["to_date"] ?? "") ?: "2100-12-31";
        $reportError = $to < $from ? "To date must be after From date." : "";
        $sales = $this->sales->report($from, $to);
        $totalSales = array_sum(array_column($sales, "revenue"));
        $totalOrders = $this->sales->totalOrders($from, $to);

        $foods = $this->foods->all();
        $foodError = implode(" ", $errors);
        $activity = $this->log->latest(5);
        $message = $_SESSION["message"] ?? "";
        unset($_SESSION["message"]);
        require __DIR__ . "/../views/rms/admin.php";
    }

    public function saveFood(): void
    {
        [$data, $errors] = $this->validate($_POST);
        if ($_SERVER["REQUEST_METHOD"] === "POST" && count($errors) === 0) {
            $this->foods->save($data);
            $actor = is_array($_SESSION["user"] ?? null)
                ? ($_SESSION["user"]["email"] ?? "admin")
                : ($_SESSION["user"] ?? "admin");
            $this->log->write((string) $actor, "saved food " . $data["food_name"]);
            $_SESSION["message"] = "Food saved.";
            header("Location: index.php#food");
            exit;
        }
        $this->index($errors);
    }

    public function search(): void
    {
        header("Content-Type: application/json");
        $column = strtolower($_GET["search_by"] ?? "");
        echo json_encode($this->users->search($column, trim($_GET["search_text"] ?? "")));
    }

    private function validate(array $in): array
    {
        $d = [
            "food_name" => trim($in["food_name"] ?? ""),
            "category" => $in["category"] ?? "",
            "price" => trim($in["price"] ?? ""),
            "stock" => trim($in["stock"] ?? ""),
            "available" => ($in["available"] ?? "") === "no" ? "no" : "yes",
        ];
        $e = [];
        if (!preg_match("/^[a-zA-Z0-9 .]{2,100}$/", $d["food_name"])) $e["food_name"] = "Enter a valid food name.";
        if (!in_array($d["category"], ["Fast Food", "Rice", "Drinks"], true)) $e["category"] = "Choose a category.";
        if (filter_var($d["price"], FILTER_VALIDATE_INT) === false || $d["price"] <= 0) $e["price"] = "Price must be more than 0.";
        if (filter_var($d["stock"], FILTER_VALIDATE_INT) === false || $d["stock"] < 0) $e["stock"] = "Stock cannot be negative.";
        return [$d, $e];
    }
}
