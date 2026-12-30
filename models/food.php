<?php
class food
{
    public function __construct(private mysqli $conn) {}

    public function all(): array
    {
        $res = $this->conn->query("SELECT * FROM foods ORDER BY id DESC");
        return $res ? $res->fetch_all(MYSQLI_ASSOC) : [];
    }
    public function save(array $data): bool
    {
        $name      = (string) ($data["food_name"] ?? $data["name"] ?? "");
        $category  = (string) ($data["category"] ?? "");
        $price     = (int) ($data["price"] ?? 0);
        $stock     = (int) ($data["stock"] ?? 0);
        $available = (($data["available"] ?? "yes") === "no" || ($data["available"] ?? 1) === 0) ? 0 : 1;

        if (!empty($data["id"])) {
            $id = (int) $data["id"];
            $st = $this->conn->prepare(
                "UPDATE foods SET name = ?, category = ?, price = ?, stock = ?, available = ? WHERE id = ?"
            );
            $st->bind_param("ssiiii", $name, $category, $price, $stock, $available, $id);
            return $st->execute();
        }

        $st = $this->conn->prepare(
            "INSERT INTO foods (name, category, price, stock, available) VALUES (?, ?, ?, ?, ?)"
        );
        $st->bind_param("ssiii", $name, $category, $price, $stock, $available);
        return $st->execute();
    }

    public function delete(int $id): bool
    {
        $st = $this->conn->prepare("DELETE FROM foods WHERE id = ?");
        $st->bind_param("i", $id);
        return $st->execute();
    }
}
