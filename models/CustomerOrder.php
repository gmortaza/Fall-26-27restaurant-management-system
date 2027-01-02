<?php


const CUSTOMER_CATEGORIES = ["Pizza", "Pasta", "Burger", "Drinks"];
const ORDER_TYPES = ["Delivery", "Pickup", "Dine-in"];
const ORDER_PAYMENTS = ["Cash", "bKash", "Nagad", "Card"];
const VAT_PERCENT = 5;
const DELIVERY_CHARGE = 30;
const MAX_QTY = 20;


function searchMenu(string $keyword, string $category): array
{
    $conn = getConnection();
    $like = "%" . addcslashes($keyword, "%_\\") . "%";
    $sql = "SELECT f.id, f.name, f.price, f.image, c.name AS category
            FROM foods f
            JOIN categories c ON c.id = f.category_id
            WHERE f.is_available = 1
              AND (f.name LIKE ? OR c.name LIKE ?)
              AND (? = '' OR c.name = ?)
            ORDER BY c.id, f.id";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssss", $like, $like, $category, $category);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function findMenuItem(int $foodId): ?array
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "SELECT id, name, price FROM foods WHERE id = ? AND is_available = 1");
    mysqli_stmt_bind_param($stmt, "i", $foodId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}

function validateOrder(array $order): array
{
    $errors = [];
    if (findMenuItem((int) $order["food_id"]) === null) {
        $errors["food_id"] = "Please select a food item.";
    }
    if (filter_var($order["qty"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => MAX_QTY]]) === false) {
        $errors["qty"] = "Quantity must be between 1 and " . MAX_QTY . ".";
    }
    if (!in_array($order["order_type"], ORDER_TYPES, true)) {
        $errors["order_type"] = "Please choose an order type.";
    }
    if ($order["order_type"] === "Delivery" && (mb_strlen($order["address"]) < 10 || mb_strlen($order["address"]) > 255)) {
        $errors["address"] = "Delivery address must be 10 to 255 characters.";
    }
    if (!preg_match('/^01\d{9}$/', $order["phone"])) {
        $errors["phone"] = "Enter an 11 digit phone number starting with 01.";
    }
    if (!in_array($order["payment"], ORDER_PAYMENTS, true)) {
        $errors["payment"] = "Please select a payment method.";
    }
    if (mb_strlen($order["note"]) > 200) {
        $errors["note"] = "Note can be at most 200 characters.";
    }
    return $errors;
}

// Price always database theke ashe, browser theke na
function calculateOrder(float $price, int $qty, string $type): array
{
    $subTotal = $price * $qty;
    $vat = round($subTotal * VAT_PERCENT / 100);
    $delivery = $type === "Delivery" ? DELIVERY_CHARGE : 0;
    return ["vat" => $vat, "delivery" => $delivery, "total" => $subTotal + $vat + $delivery];
}

// CREATE: orders + order_items ek shathe (transaction)
function addOrder(int $customerId, array $order): int
{
    $conn = getConnection();
    $food = findMenuItem((int) $order["food_id"]);
    $qty = (int) $order["qty"];
    $bill = calculateOrder((float) $food["price"], $qty, $order["order_type"]);
    $address = $order["order_type"] === "Delivery" ? $order["address"] : "-";

    mysqli_begin_transaction($conn);
    $sql = "INSERT INTO orders (food, quantity, order_date, customer_id, order_type, payment_method,
                                delivery_address, phone, note, vat, delivery_charge, total)
            VALUES (?, ?, CURDATE(), ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siisssssddd", $food["name"], $qty, $customerId, $order["order_type"],
        $order["payment"], $address, $order["phone"], $order["note"],
        $bill["vat"], $bill["delivery"], $bill["total"]);
    mysqli_stmt_execute($stmt);
    $orderId = mysqli_insert_id($conn);

    $stmt = mysqli_prepare($conn, "INSERT INTO order_items (order_id, food_id, quantity, unit_price) VALUES (?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, "iiid", $orderId, $food["id"], $qty, $food["price"]);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    return $orderId;
}


function searchOrders(int $customerId, string $keyword = ""): array
{
    $conn = getConnection();
    $like = "%" . addcslashes($keyword, "%_\\") . "%";
    $sql = "SELECT o.id, o.food, o.quantity, o.order_type, o.payment_method, o.status, o.vat,
                   o.delivery_charge, o.total, o.order_date, i.unit_price
            FROM orders o
            LEFT JOIN order_items i ON i.order_id = o.id
            WHERE o.customer_id = ?
              AND (o.food LIKE ? OR o.order_type LIKE ? OR o.payment_method LIKE ?
                   OR o.status LIKE ? OR CONCAT('O-', o.id) LIKE ?)
            ORDER BY o.id DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "isssss", $customerId, $like, $like, $like, $like, $like);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}


function findOrder(int $orderId, int $customerId): ?array
{
    $conn = getConnection();
    $sql = "SELECT o.*, i.food_id FROM orders o
            LEFT JOIN order_items i ON i.order_id = o.id
            WHERE o.id = ? AND o.customer_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $orderId, $customerId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
}


function updateOrder(int $orderId, int $customerId, array $order): bool
{
    $conn = getConnection();
    $food = findMenuItem((int) $order["food_id"]);
    $qty = (int) $order["qty"];
    $bill = calculateOrder((float) $food["price"], $qty, $order["order_type"]);
    $address = $order["order_type"] === "Delivery" ? $order["address"] : "-";

    mysqli_begin_transaction($conn);
    // row ta lock kora, jate ei shomoy status change na hoy
    $stmt = mysqli_prepare($conn, "SELECT status FROM orders WHERE id = ? AND customer_id = ? FOR UPDATE");
    mysqli_stmt_bind_param($stmt, "ii", $orderId, $customerId);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($row === null || $row["status"] !== "Pending") {
        mysqli_rollback($conn);
        return false;
    }

    $sql = "UPDATE orders SET food = ?, quantity = ?, order_type = ?, payment_method = ?,
                   delivery_address = ?, phone = ?, note = ?, vat = ?, delivery_charge = ?, total = ?
            WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sisssssdddi", $food["name"], $qty, $order["order_type"], $order["payment"],
        $address, $order["phone"], $order["note"], $bill["vat"], $bill["delivery"], $bill["total"], $orderId);
    mysqli_stmt_execute($stmt);

    $stmt = mysqli_prepare($conn, "UPDATE order_items SET food_id = ?, quantity = ?, unit_price = ? WHERE order_id = ?");
    mysqli_stmt_bind_param($stmt, "iidi", $food["id"], $qty, $food["price"], $orderId);
    mysqli_stmt_execute($stmt);
    mysqli_commit($conn);
    return true;
}


function deleteOrder(int $orderId, int $customerId): bool
{
    $conn = getConnection();
    $stmt = mysqli_prepare($conn, "DELETE FROM orders WHERE id = ? AND customer_id = ? AND status = 'Pending'");
    mysqli_stmt_bind_param($stmt, "ii", $orderId, $customerId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) === 1;
}
