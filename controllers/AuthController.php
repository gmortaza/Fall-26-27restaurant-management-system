<?php
require_once __DIR__ . "/../models/user.php";
require_once __DIR__ . "/../models/ActivityLog.php";

class AuthController
{
    private user $users;
    private ActivityLog $log;

    public function __construct(mysqli $conn)
    {
        $this->users = new user($conn);
        $this->log   = new ActivityLog();
    }

    public function login(): void
    {
        $errors = [];
        $email = $_COOKIE["remember_user"] ?? "";

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $email = trim($_POST["email"] ?? "");
            $password = $_POST["password"] ?? "";

            if ($email === "" || $password === "") {
                $errors["password"] = "Both fields are required";
            } elseif ($user = $this->users->check($email, $password)) {
                session_regenerate_id(true);
                $_SESSION["user"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                if (isset($_POST["remember"])) {
                    setcookie("remember_user", $user["email"], time() + 86400 * 30, "/");
                } else {
                    setcookie("remember_user", "", time() - 3600, "/");
                }

                $this->log->write($user["email"], "logged in");

                $role = strtolower(trim($user["role"] ?? "customer"));
                $routes = [
                    "admin"    => "index.php?action=admin",
                    "chef"     => "index.php?action=chef",
                    "delivery" => "index.php?action=delivery",
                    "customer" => "index.php?action=customer",
                ];

                header("Location: " . ($routes[$role] ?? "index.php"));
                exit;
            } else {
                $errors["password"] = "Wrong email or password";
            }
        }
        require __DIR__ . "/../views/auth/login.php";
    }

    public function register(): void
    {
        $old = [
            "name"  => trim($_POST["name"] ?? ""),
            "email" => trim($_POST["email"] ?? ""),
            "phone" => trim($_POST["phone"] ?? ""),
        ];
        $password = $_POST["password"] ?? "";
        $errors = [];

        if (!preg_match("/^[a-zA-Z .]{3,100}$/", $old["name"])) {
            $errors["name"] = "Letters, spaces and dots only (3 to 100)";
        }
        if (!filter_var($old["email"], FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Enter a valid email";
        } elseif ($this->users->findByEmail($old["email"])) {
            $errors["email"] = "This email already exists";
        }
        if (strlen($password) < 6) {
            $errors["password"] = "Password must be at least 6 characters";
        }
        if (!preg_match("/^01\d{9}$/", $old["phone"])) {
            $errors["phone"] = "Phone must be 11 digits";
        }

        if (count($errors) === 0) {
            $this->users->create($old["name"], $old["email"], $password, $old["phone"]);
            $_SESSION["message"] = "Account created. Please login.";
            header("Location: index.php?action=login");
            exit;
        }

        $email = "";
        require __DIR__ . "/../views/auth/login.php";
    }

    public function logout(): void
    {
        if (isset($_SESSION["user"])) {
            $actor = is_array($_SESSION["user"])
                ? ($_SESSION["user"]["email"] ?? "unknown")
                : $_SESSION["user"];
            $this->log->write((string) $actor, "logged out");
        }
        session_unset();
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
