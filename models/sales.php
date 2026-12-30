<?php
class sales
{
    public function __construct(private mysqli $conn) {}

    public function report(string $from = '', string $to = ''): array
    {
        $sql = "SELECT food, COALESCE(SUM(quantity), 0) AS sold, COALESCE(SUM(total), 0) AS revenue
                FROM orders";
        $types = '';
        $params = [];

        if ($from !== '' && $to !== '') {
            $sql .= " WHERE order_date BETWEEN ? AND ?";
            $types = 'ss';
            $params = [$from, $to];
        } elseif ($from !== '') {
            $sql .= " WHERE order_date >= ?";
            $types = 's';
            $params = [$from];
        } elseif ($to !== '') {
            $sql .= " WHERE order_date <= ?";
            $types = 's';
            $params = [$to];
        }

        $sql .= " GROUP BY food ORDER BY sold DESC";

        $st = $this->conn->prepare($sql);
        if ($types !== '') {
            $st->bind_param($types, ...$params);
        }
        $st->execute();
        return $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function totalOrders(string $from = '', string $to = ''): int
    {
        $sql = "SELECT COUNT(*) FROM orders";
        $types = '';
        $params = [];

        if ($from !== '' && $to !== '') {
            $sql .= " WHERE order_date BETWEEN ? AND ?";
            $types = 'ss';
            $params = [$from, $to];
        } elseif ($from !== '') {
            $sql .= " WHERE order_date >= ?";
            $types = 's';
            $params = [$from];
        } elseif ($to !== '') {
            $sql .= " WHERE order_date <= ?";
            $types = 's';
            $params = [$to];
        }

        $st = $this->conn->prepare($sql);
        if ($types !== '') {
            $st->bind_param($types, ...$params);
        }
        $st->execute();
        $row = $st->get_result()->fetch_row();
        return (int) ($row[0] ?? 0);
    }

    public function summary(string $from = '', string $to = ''): array
    {
        $rows = $this->report($from, $to);
        $totalSales = 0.0;
        foreach ($rows as $r) {
            $totalSales += (float) $r['revenue'];
        }

        return [
            'total_sales'  => $totalSales,
            'total_orders' => $this->totalOrders($from, $to),
            'best_seller'  => $rows[0]['food'] ?? 'N/A',
            'rows'         => $rows,
        ];
    }
}
