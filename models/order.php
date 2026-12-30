<?php
class order
{
    public function __construct(private mysqli $conn) {}

    public function all(): array
    {
        $res = $this->conn->query("SELECT * FROM orders ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function filter(string $status = "", string $payment = "", string $orderDate = ""): array
    {
        $sql = "SELECT * FROM orders";
        $where = [];
        $types = "";
        $params = [];

        if ($status !== "") {
            $where[] = "status = ?";
            $types .= "s";
            $params[] = $status;
        }
        if ($payment !== "") {
            $where[] = "payment_method = ?";
            $types .= "s";
            $params[] = $payment;
        }
        if ($orderDate !== "") {
            $where[] = "DATE(order_date) = ?";
            $types .= "s";
            $params[] = $orderDate;
        }

        if ($where) {
            $sql .= " WHERE " . implode(" AND ", $where);
        }
        $sql .= " ORDER BY id DESC";

        $st = $this->conn->prepare($sql);
        if ($types !== "") {
            $st->bind_param($types, ...$params);
        }
        $st->execute();
        return $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }
}
