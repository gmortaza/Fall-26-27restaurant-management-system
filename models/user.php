<?php
class user
{
    public function __construct(private mysqli $conn) {}

    public function findById(int $id): ?array
    {
        $st = $this->conn->prepare(
            "SELECT id, name, email, phone, address, role, status FROM users WHERE id = ? LIMIT 1"
        );
        if (!$st) {
            return null;
        }
        $st->bind_param("i", $id);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $st = $this->conn->prepare("SELECT * FROM users WHERE email = ? LIMIT 1");
        $st->bind_param("s", $email);
        $st->execute();
        $row = $st->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function check(string $email, string $password): ?array
    {
        $user = $this->findByEmail($email);
        if (!$user) {
            return null;
        }

        $stored = (string) ($user["password"] ?? "");
        if (password_verify($password, $stored) || hash_equals($stored, $password)) {
            return $user;
        }
        return null;
    }

    public function create(string $name, string $email, string $password, string $phone, string $address = "", string $role = "customer"): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $st = $this->conn->prepare(
            "INSERT INTO users (name, email, phone, address, password, role) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $st->bind_param("ssssss", $name, $email, $phone, $address, $hash, $role);
        return $st->execute();
    }

    public function search(string $searchBy = "name", string $searchText = ""): array
    {
        $colMap = [
            "name"  => "name",
            "email" => "email",
            "phone" => "phone",
        ];
        $col = $colMap[strtolower($searchBy)] ?? "name";

        if ($searchText !== "") {
            $like = "%" . $searchText . "%";
            $st = $this->conn->prepare(
                "SELECT id, name, email, phone, address, role FROM users WHERE {$col} LIKE ? ORDER BY id DESC"
            );
            $st->bind_param("s", $like);
        } else {
            $st = $this->conn->prepare(
                "SELECT id, name, email, phone, address, role FROM users ORDER BY id DESC"
            );
        }

        $st->execute();
        return $st->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function delete(int $id): bool
    {
        $st = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $st->bind_param("i", $id);
        return $st->execute();
    }
}
