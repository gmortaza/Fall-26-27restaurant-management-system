<?php


const SEATING_AREAS = ["Indoor", "Outdoor", "Family Cabin", "Rooftop"];
const OCCASIONS = ["Birthday", "Anniversary", "Business Meeting"];
const SEAT_LIMIT = 20;

function bookedSeats(string $date, string $time): int
{
    $conn = getConnection();
    $sql = "SELECT COALESCE(SUM(guests), 0) AS total FROM reservations
            WHERE res_date = ? AND res_time = ? AND status = 'Booked'";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $date, $time);
    mysqli_stmt_execute($stmt);
    return (int) mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["total"];
}

function validateReservation(array $r): array
{
    $errors = [];
    $today = date("Y-m-d");
    $last = date("Y-m-d", strtotime("+30 days"));

    if (mb_strlen($r["res_name"]) < 3 || mb_strlen($r["res_name"]) > 100) {
        $errors["res_name"] = "Name must be 3 to 100 characters.";
    }
    if (!preg_match('/^01\d{9}$/', $r["res_phone"])) {
        $errors["res_phone"] = "Enter an 11 digit phone number starting with 01.";
    }
    if (clean_date($r["res_date"]) === "" || $r["res_date"] < $today || $r["res_date"] > $last) {
        $errors["res_date"] = "Choose a date from today to 30 days ahead.";
    }
    if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $r["res_time"]) || $r["res_time"] < "11:00" || $r["res_time"] > "22:00") {
        $errors["res_time"] = "We are open from 11:00 AM to 10:00 PM.";
    } elseif ($r["res_date"] === $today && $r["res_time"] <= date("H:i")) {
        $errors["res_time"] = "This time has already passed.";
    }
    if (filter_var($r["guests"], FILTER_VALIDATE_INT, ["options" => ["min_range" => 1, "max_range" => 12]]) === false) {
        $errors["guests"] = "Guests must be between 1 and 12.";
    }
    if (!in_array($r["seating"], SEATING_AREAS, true)) {
        $errors["seating"] = "Please select a seating area.";
    }
    // Baki shob thik thakle seat limit check
    if (count($errors) === 0) {
        $left = max(0, SEAT_LIMIT - bookedSeats($r["res_date"], $r["res_time"]));
        if ((int) $r["guests"] > $left) {
            $errors["guests"] = "Only " . $left . " seats are left for this time slot.";
        }
    }
    return $errors;
}

function addReservation(int $customerId, array $r): int
{
    $conn = getConnection();
    $guests = (int) $r["guests"];
    $occasion = implode(",", $r["occasion"]);   // SET column, comma diye
    $sql = "INSERT INTO reservations (customer_id, name, phone, res_date, res_time, guests, seating, occasion, note)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "issssisss", $customerId, $r["res_name"], $r["res_phone"], $r["res_date"],
        $r["res_time"], $guests, $r["seating"], $occasion, $r["res_note"]);
    mysqli_stmt_execute($stmt);
    return mysqli_insert_id($conn);
}

function getReservations(int $customerId): array
{
    $conn = getConnection();
    $sql = "SELECT id, res_date, res_time, guests, seating, occasion, status
            FROM reservations WHERE customer_id = ? ORDER BY res_date DESC, res_time DESC";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $customerId);
    mysqli_stmt_execute($stmt);
    return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
}

function cancelReservationById(int $id, int $customerId): bool
{
    $conn = getConnection();
    $sql = "UPDATE reservations SET status = 'Cancelled'
            WHERE id = ? AND customer_id = ? AND status = 'Booked' AND res_date >= CURDATE()";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ii", $id, $customerId);
    mysqli_stmt_execute($stmt);
    return mysqli_stmt_affected_rows($stmt) === 1;
}
