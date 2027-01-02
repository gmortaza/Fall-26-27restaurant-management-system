<?php /* views/rms/customer.php - customer.html er PHP version. $view diye kon section dekhabe thik hoy */ ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurant Management System - Customer Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.CSS?v=<?= filemtime(__DIR__ . "/../../assets/css/style.CSS") ?>">
</head>
<body class="customer">
    <header>
        <h1>Restaurant Management System</h1>
        <p>Customer Dashboard</p>
    </header>

    <?php $page = $_GET["action"] ?? "customer"; ?>
    <nav>
        <?php foreach (["customer" => "Menu & Orders", "customer_cart" => "Cart & Bill",
                        "customer_tracking" => "Order Tracking", "customer_reservation" => "Table Reservation"] as $name => $text): ?>
            <a href="index.php?action=<?= $name ?>"<?= $page === $name ? ' class="active"' : '' ?>><?= htmlspecialchars($text) ?></a>
        <?php endforeach; ?>
        <a href="index.php?action=logout">Logout</a>
    </nav>

    <main>
        <div class="card" id="welcomeBox">
            <h2>Welcome, <span><?= htmlspecialchars($customer["name"]) ?></span></h2>
            <p>Customer ID: <span>U-<?= (int) $customer["id"] ?></span></p>
            <p>Total orders: <span><?= $totalOrders ?></span> | Pending orders: <span><?= $pendingOrders ?></span></p>
        </div>

        <?php if ($message !== null): ?>
            <p class="flash <?= htmlspecialchars($message["type"]) ?>"><?= htmlspecialchars($message["text"]) ?></p>
        <?php endif; ?>

<?php if ($view === "menu"): ?>
<section class="section">
    <h2>Menu &amp; My Orders</h2>

    <h3>Our Menu</h3>
    <p>Choose a category or search for a food. To order, use the Place an Order form below.</p>

    <div id="categoryTabs">
        <button type="button" class="tab active" data-category="">All</button>
        <?php foreach (CUSTOMER_CATEGORIES as $category): ?>
            <button type="button" class="tab" data-category="<?= $category ?>">
                <img src="assets/Image/<?= strtolower($category) ?>.png" alt="" width="40" height="40"> <?= $category ?>
            </button>
        <?php endforeach; ?>
    </div>

    <p>
        <label for="menuSearch">Search menu:</label>
        <input type="text" id="menuSearch" placeholder="Search by name or category">
    </p>
    <p id="menuCount">Loading menu...</p>
    <div id="menuGrid"></div>

    <h3><?= $editId > 0 ? "Edit Order O-" . $editId : "Place an Order" ?></h3>
    <form id="orderForm" method="post" action="index.php?action=customer&amp;edit=<?= $editId ?>"
          onsubmit="return validateOrder()" novalidate>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <fieldset>
            <legend>Place / Update Order</legend>
            <table>
                <tr>
                    <td><label for="food_id">Food Item:</label></td>
                    <td>
                        <select id="food_id" name="food_id">
                            <option value="">-- Select an item --</option>
                            <?php foreach ($foods as $food): ?>
                                <option value="<?= (int) $food["id"] ?>"<?= $order["food_id"] == $food["id"] ? " selected" : "" ?>>
                                    <?= htmlspecialchars($food["name"] . " (" . $food["category"] . ") - " . (float) $food["price"] . " Tk") ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error" id="food_idError"><?= $errors["food_id"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="qty">Quantity:</label></td>
                    <td>
                        <input type="number" id="qty" name="qty" min="1" max="<?= MAX_QTY ?>" value="<?= htmlspecialchars((string) $order["qty"]) ?>">
                        <span class="error" id="qtyError"><?= $errors["qty"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td>Order Type:</td>
                    <td>
                        <?php foreach (ORDER_TYPES as $i => $type): ?>
                            <input type="radio" id="type<?= $i ?>" name="order_type" value="<?= $type ?>"<?= $order["order_type"] === $type ? " checked" : "" ?>>
                            <label for="type<?= $i ?>"><?= $type === "Delivery" ? "Home Delivery" : $type ?></label>
                        <?php endforeach; ?>
                        <span class="error" id="order_typeError"><?= $errors["order_type"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="address">Delivery Address:</label></td>
                    <td>
                        <textarea id="address" name="address" rows="2" placeholder="House, road, area (needed for Home Delivery)"><?= htmlspecialchars($order["address"]) ?></textarea>
                        <span class="error" id="addressError"><?= $errors["address"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="phone">Phone:</label></td>
                    <td>
                        <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($order["phone"]) ?>">
                        <span class="error" id="phoneError"><?= $errors["phone"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="payment">Payment Method:</label></td>
                    <td>
                        <select id="payment" name="payment">
                            <option value="">-- Select --</option>
                            <?php foreach (ORDER_PAYMENTS as $payment): ?>
                                <option value="<?= $payment ?>"<?= $order["payment"] === $payment ? " selected" : "" ?>><?= $payment === "Cash" ? "Cash on Delivery" : $payment ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error" id="paymentError"><?= $errors["payment"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td><label for="note">Special Note:</label></td>
                    <td>
                        <textarea id="note" name="note" rows="2" placeholder="Extra cheese, less spicy, no ice, etc."><?= htmlspecialchars($order["note"]) ?></textarea>
                        <span class="error" id="noteError"><?= $errors["note"] ?? "" ?></span>
                    </td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <input type="submit" value="<?= $editId > 0 ? "Update Order" : "Place Order" ?>">
                        <a href="index.php?action=customer">Clear</a>
                    </td>
                </tr>
            </table>
        </fieldset>
    </form>

    <h3>My Orders</h3>
    <p>Only <b>Pending</b> orders can be edited or cancelled.</p>
    <input type="text" id="orderSearch" placeholder="Search by item, type, payment or status...">
    <p id="orderCount">Loading your orders...</p>
    <table border="1">
        <thead>
            <tr><th>Order ID</th><th>Item</th><th>Qty</th><th>Type</th><th>Payment</th><th>Total (Tk)</th><th>Date</th><th>Status</th><th>Actions</th></tr>
        </thead>
        <tbody id="ordersTableBody"></tbody>
    </table>

    <form id="deleteForm" class="hidden" method="post" action="index.php?action=customer">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="form" value="delete">
        <input type="hidden" name="order_id" id="deleteOrderId">
    </form>
</section>
<?php elseif ($view === "cart"): ?>
<section class="section">
    <h2>Cart &amp; Bill Calculator</h2>

    <h3>Your Cart</h3>
    <table border="1">
        <thead><tr><th>Order ID</th><th>Item</th><th>Price (Tk)</th><th>Qty</th><th>Subtotal (Tk)</th></tr></thead>
        <tbody>
            <?php foreach ($items as $item): ?>
                <tr>
                    <td>O-<?= (int) $item["id"] ?></td>
                    <td><?= htmlspecialchars($item["food"]) ?></td>
                    <td><?= (float) $item["unit_price"] ?></td>
                    <td><?= (int) $item["quantity"] ?></td>
                    <td><?= $item["total"] - $item["vat"] - $item["delivery_charge"] ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($items) === 0): ?>
                <tr><td colspan="5">You have not ordered anything yet.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <h3>Bill Summary</h3>
    <table border="1" id="billTable">
        <tr><td>Sub Total</td><td><?= $bill["sub"] ?> Tk</td></tr>
        <tr><td>VAT (<?= VAT_PERCENT ?>%)</td><td><?= $bill["vat"] ?> Tk</td></tr>
        <tr><td>Delivery Charge</td><td><?= $bill["delivery"] ?> Tk</td></tr>
        <tr><td><b>Grand Total</b></td><td><b><?= $bill["total"] ?> Tk</b></td></tr>
    </table>
</section>
<?php elseif ($view === "tracking"): ?>
<?php
$steps = ["Pending", "Confirmed", "Preparing", "Ready", "On the way", "Delivered"];
$messages = [
    "Pending"    => "We have received your order and are waiting to confirm it.",
    "Confirmed"  => "Your order is confirmed. The kitchen will start soon.",
    "Preparing"  => "Our chefs are preparing your food.",
    "Ready"      => "Your food is ready.",
    "On the way" => "Your food has left the restaurant.",
    "Delivered"  => "Delivered. Enjoy your meal!",
    "Cancelled"  => "This order was cancelled.",
];
?>
<section class="section">
    <h2>Order Tracking</h2>
    <p>Choose one of your orders to see where it is right now.</p>

    <form method="get" action="index.php" onsubmit="return validateTracking()">
        <input type="hidden" name="action" value="customer_tracking">
        <fieldset>
            <legend>Track an Order</legend>
            <label for="id">Order ID:</label>
            <select id="id" name="id">
                <option value="">-- Select an order --</option>
                <?php foreach ($orders as $o): ?>
                    <option value="<?= (int) $o["id"] ?>"<?= $orderId === (int) $o["id"] ? " selected" : "" ?>>
                        <?= htmlspecialchars("O-" . $o["id"] . " - " . $o["food"]) ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <input type="submit" value="Track">
            <span class="error" id="idError"><?= $orderId > 0 && $selected === null ? "Order not found." : "" ?></span>
        </fieldset>
    </form>

    <?php if ($selected !== null): ?>
        <?php $current = array_search($selected["status"], $steps, true); ?>
        <div id="trackResult">
            <h3>Order O-<?= (int) $selected["id"] ?> - <?= htmlspecialchars($selected["food"]) ?></h3>
            <p>Placed on <?= $selected["order_date"] ?> | <?= $selected["order_type"] ?> | Total: <?= (float) $selected["total"] ?> Tk</p>
            <?php if ($current !== false): ?>
                <progress value="<?= $current + 1 ?>" max="<?= count($steps) ?>"></progress>
                <?php foreach ($steps as $i => $step): ?>
                    <div class="step <?= $i < $current ? "done" : ($i === $current ? "now" : "") ?>"><?= $step ?></div>
                <?php endforeach; ?>
            <?php endif; ?>
            <p><b><?= $messages[$selected["status"]] ?></b></p>
        </div>
    <?php endif; ?>

    <h3>All My Orders at a Glance</h3>
    <div id="trackingCards">
        <?php foreach ($orders as $o): ?>
            <div>
                <b>O-<?= (int) $o["id"] ?></b> - <?= htmlspecialchars($o["food"]) ?> (x<?= (int) $o["quantity"] ?>)<br>
                Status: <b><?= $o["status"] ?></b> | <?= $o["order_type"] ?> | <?= (float) $o["total"] ?> Tk | <?= $o["order_date"] ?>
            </div>
        <?php endforeach; ?>
    </div>
    <?php if (count($orders) === 0): ?><p>You have no orders yet.</p><?php endif; ?>
</section>
<?php elseif ($view === "reservation"): ?>
<section class="section">
    <h2>Table Reservation</h2>
    <p>Book a table for dine-in. Each time slot has a limit of <b><?= SEAT_LIMIT ?> guests</b>.</p>

    <form method="post" action="index.php?action=customer_reservation" onsubmit="return validateReservation()" novalidate>
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <fieldset>
            <legend>Reserve a Table</legend>
            <table>
                <tr>
                    <td><label for="res_name">Name:</label></td>
                    <td><input type="text" id="res_name" name="res_name" value="<?= htmlspecialchars($res["res_name"]) ?>">
                        <span class="error" id="res_nameError"><?= $errors["res_name"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td><label for="res_phone">Phone:</label></td>
                    <td><input type="tel" id="res_phone" name="res_phone" placeholder="01XXXXXXXXX" value="<?= htmlspecialchars($res["res_phone"]) ?>">
                        <span class="error" id="res_phoneError"><?= $errors["res_phone"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td><label for="res_date">Date:</label></td>
                    <td><input type="date" id="res_date" name="res_date" min="<?= date("Y-m-d") ?>" max="<?= date("Y-m-d", strtotime("+30 days")) ?>" value="<?= htmlspecialchars($res["res_date"]) ?>">
                        <span class="error" id="res_dateError"><?= $errors["res_date"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td><label for="res_time">Time:</label></td>
                    <td><input type="time" id="res_time" name="res_time" min="11:00" max="22:00" value="<?= htmlspecialchars($res["res_time"]) ?>">
                        <span class="error" id="res_timeError"><?= $errors["res_time"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td><label for="guests">Number of Guests:</label></td>
                    <td><input type="number" id="guests" name="guests" min="1" max="12" value="<?= htmlspecialchars($res["guests"]) ?>">
                        <span class="error" id="guestsError"><?= $errors["guests"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td><label for="seating">Seating Area:</label></td>
                    <td><select id="seating" name="seating">
                            <option value="">-- Select --</option>
                            <?php foreach (SEATING_AREAS as $area): ?>
                                <option value="<?= $area ?>"<?= $res["seating"] === $area ? " selected" : "" ?>><?= $area ?></option>
                            <?php endforeach; ?>
                        </select>
                        <span class="error" id="seatingError"><?= $errors["seating"] ?? "" ?></span></td>
                </tr>
                <tr>
                    <td>Occasion:</td>
                    <td>
                        <?php foreach (OCCASIONS as $i => $occasion): ?>
                            <input type="checkbox" id="occ<?= $i ?>" name="occasion[]" value="<?= $occasion ?>"<?= in_array($occasion, $res["occasion"], true) ? " checked" : "" ?>>
                            <label for="occ<?= $i ?>"><?= $occasion ?></label>
                        <?php endforeach; ?>
                    </td>
                </tr>
                <tr>
                    <td><label for="res_note">Special Request:</label></td>
                    <td><textarea id="res_note" name="res_note" rows="2"><?= htmlspecialchars($res["res_note"]) ?></textarea></td>
                </tr>
                <tr>
                    <td></td>
                    <td><input type="submit" value="Reserve Table"> <input type="reset" value="Clear"></td>
                </tr>
            </table>
        </fieldset>
    </form>

    <h3>My Reservations</h3>
    <table border="1">
        <thead><tr><th>ID</th><th>Date</th><th>Time</th><th>Guests</th><th>Seating</th><th>Occasion</th><th>Status</th><th>Action</th></tr></thead>
        <tbody>
            <?php foreach ($reservations as $r): ?>
                <?php $status = $r["status"] === "Booked" && $r["res_date"] < date("Y-m-d") ? "Completed" : $r["status"]; ?>
                <tr>
                    <td>R-<?= (int) $r["id"] ?></td>
                    <td><?= $r["res_date"] ?></td>
                    <td><?= substr($r["res_time"], 0, 5) ?></td>
                    <td><?= (int) $r["guests"] ?></td>
                    <td><?= $r["seating"] ?></td>
                    <td><?= htmlspecialchars($r["occasion"] ?: "None") ?></td>
                    <td><b><?= $status ?></b></td>
                    <td>
                        <?php if ($status === "Booked"): ?>
                            <button type="button" onclick="cancelReservation(<?= (int) $r["id"] ?>)">Cancel</button>
                        <?php else: ?>-<?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (count($reservations) === 0): ?>
                <tr><td colspan="8">You have no reservations.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>

    <form id="cancelForm" class="hidden" method="post" action="index.php?action=customer_reservation">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="form" value="cancel">
        <input type="hidden" name="reservation_id" id="cancelId">
    </form>
</section>
<?php endif; ?>

    </main>

    <footer>
        <p>&copy; <?= date("Y") ?> Restaurant Management System</p>
    </footer>

    <!-- ?v= dile browser purono file cache theke ney na -->
    <script src="assets/js/customer.js?v=<?= filemtime(__DIR__ . "/../../assets/js/customer.js") ?>"></script>
</body>
</html>