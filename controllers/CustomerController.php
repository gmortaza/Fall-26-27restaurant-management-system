<?php
require_once __DIR__ . "/../models/user.php";
require_once __DIR__ . "/../models/CustomerOrder.php";
require_once __DIR__ . "/../models/Reservation.php";
require_once __DIR__ . "/../helpers/dates.php";

date_default_timezone_set("Asia/Dhaka");


function loggedInCustomer(): ?array
{
    $email = $_SESSION["user"] ?? "";
    if (is_array($email)) {
        $email = $email["email"] ?? "";
    }
    if ($email === "" || strtolower($_SESSION["role"] ?? "") !== "customer") {
        return null;
    }
    $users = new user(getConnection());   // partner er user model
    return $users->findByEmail($email);
}


function requireCustomer(): array
{
    $customer = loggedInCustomer();
    if ($customer === null) {
        redirect("login");
    }
    return $customer;
}

function customerPost(string $name): string
{
    $value = $_POST[$name] ?? "";
    return is_string($value) ? trim($value) : "";
}

// POST form e CSRF token thik ache kina
function checkCustomerCsrf(): void
{
    if ($_SERVER["REQUEST_METHOD"] === "POST" && !isValidCsrf($_POST["csrf"] ?? "")) {
        showErrorPage(403, "This form has expired", "Go back, reload the page and try again.");
    }
}

// Welcome box er jonno + view load
function showCustomerView(string $view, array $customer, array $data = []): void
{
    $all = searchOrders((int) $customer["id"]);
    $totalOrders = count($all);
    $pendingOrders = count(array_filter($all, fn($o) => $o["status"] === "Pending"));
    $message = takeMessage();
    extract($data);
    require __DIR__ . "/../views/rms/customer.php";
}

// Feature 1: Menu & My Orders (CRUD + Search)
function customerMenu(): void
{
    $customer = requireCustomer();
    checkCustomerCsrf();
    $customerId = (int) $customer["id"];
    $editId = (int) ($_GET["edit"] ?? 0);
    $errors = [];
    $order = ["food_id" => "", "qty" => "1", "order_type" => "Delivery", "address" => $customer["address"] ?? "",
              "phone" => $customer["phone"] ?? "", "payment" => "", "note" => ""];

    if ($_SERVER["REQUEST_METHOD"] === "POST" && customerPost("form") === "delete") {
        $id = (int) customerPost("order_id");
        if (deleteOrder($id, $customerId)) {
            setMessage("Order O-" . $id . " cancelled.");
        } else {
            setMessage("Only your Pending orders can be cancelled.", "error");
        }
        redirect("customer");
    }

    if ($editId > 0) {
        $old = findOrder($editId, $customerId);
        if ($old === null || $old["status"] !== "Pending") {
            setMessage("Only your Pending orders can be edited.", "error");
            redirect("customer");
        }
        $order = ["food_id" => $old["food_id"], "qty" => $old["quantity"], "order_type" => $old["order_type"],
                  "address" => $old["delivery_address"] === "-" ? "" : $old["delivery_address"],
                  "phone" => $old["phone"], "payment" => $old["payment_method"], "note" => $old["note"] ?? ""];
    }

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        foreach (array_keys($order) as $field) {
            $order[$field] = customerPost($field);
        }
        $errors = validateOrder($order);
        if (count($errors) === 0) {
            if ($editId === 0) {
                $id = addOrder($customerId, $order);
                setMessage("Order O-" . $id . " placed successfully.");
            } elseif (updateOrder($editId, $customerId, $order)) {
                setMessage("Order O-" . $editId . " updated.");
            } else {
                setMessage("This order is no longer Pending.", "error");
            }
            redirect("customer");    // refresh dile abar order hobe na
        }
    }

    showCustomerView("menu", $customer, [
        "order" => $order, "errors" => $errors, "editId" => $editId, "foods" => searchMenu("", ""),
    ]);
}

// Feature 2: Cart & Bill
function customerCart(): void
{
    $customer = requireCustomer();
    $items = array_filter(searchOrders((int) $customer["id"]), fn($o) => $o["status"] !== "Cancelled");
    $bill = ["sub" => 0, "vat" => 0, "delivery" => 0, "total" => 0];
    foreach ($items as $item) {
        $bill["sub"] += $item["total"] - $item["vat"] - $item["delivery_charge"];
        $bill["vat"] += $item["vat"];
        $bill["delivery"] += $item["delivery_charge"];
        $bill["total"] += $item["total"];
    }
    showCustomerView("cart", $customer, ["items" => $items, "bill" => $bill]);
}

// Feature 3: Order Tracking
function customerTracking(): void
{
    $customer = requireCustomer();
    $customerId = (int) $customer["id"];
    $orderId = (int) ($_GET["id"] ?? 0);
    $selected = $orderId > 0 ? findOrder($orderId, $customerId) : null;
    showCustomerView("tracking", $customer, [
        "orders" => searchOrders($customerId), "selected" => $selected, "orderId" => $orderId,
    ]);
}

// Feature 4: Table Reservation
function customerReservation(): void
{
    $customer = requireCustomer();
    checkCustomerCsrf();
    $customerId = (int) $customer["id"];
    $errors = [];
    $res = ["res_name" => $customer["name"], "res_phone" => $customer["phone"] ?? "", "res_date" => "",
            "res_time" => "", "guests" => "2", "seating" => "", "res_note" => "", "occasion" => []];

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (customerPost("form") === "cancel") {
            $id = (int) customerPost("reservation_id");
            if (cancelReservationById($id, $customerId)) {
                setMessage("Reservation R-" . $id . " cancelled.");
            } else {
                setMessage("This reservation cannot be cancelled.", "error");
            }
            redirect("customer_reservation");
        }
        foreach (["res_name", "res_phone", "res_date", "res_time", "guests", "seating", "res_note"] as $field) {
            $res[$field] = customerPost($field);
        }
        $ticked = $_POST["occasion"] ?? [];
        $res["occasion"] = is_array($ticked) ? array_values(array_intersect(OCCASIONS, $ticked)) : [];
        $errors = validateReservation($res);
        if (count($errors) === 0) {
            $id = addReservation($customerId, $res);
            setMessage("Table reserved. Your reservation ID is R-" . $id . ".");
            redirect("customer_reservation");
        }
    }

    showCustomerView("reservation", $customer, [
        "res" => $res, "errors" => $errors, "reservations" => getReservations($customerId),
    ]);
}
