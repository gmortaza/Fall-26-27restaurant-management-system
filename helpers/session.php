<?php
require_once __DIR__ . "/../config/database.php";
require_once __DIR__ . "/../models/user.php";

function startSession(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    session_name("RMS_SESSION");
    session_set_cookie_params([
        "lifetime" => 0,
        "path"     => "/",
        "secure"   => ($_SERVER["HTTPS"] ?? "off") !== "off",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
    session_start();
}

function isLoggedIn(): bool
{
    return isset($_SESSION["user_id"]);
}

function currentUserId(): int
{
    return (int) ($_SESSION["user_id"] ?? 0);
}

function loginUser(array $user): void
{
    session_regenerate_id(true);
    $uid  = (int) ($user["id"] ?? $user["user_id"] ?? 0);
    $role = strtolower((string) ($user["role"] ?? "customer"));

    $_SESSION["user_id"] = $uid;
    $_SESSION["name"]    = (string) ($user["name"] ?? $user["full_name"] ?? "");
    $_SESSION["email"]   = (string) ($user["email"] ?? "");
    $_SESSION["role"]    = $role;
    $_SESSION["user"]    = [
        "id"    => $uid,
        "name"  => $_SESSION["name"],
        "email" => $_SESSION["email"],
        "role"  => $role,
    ];
    $_SESSION["csrf"]    = bin2hex(random_bytes(32));
}

function logoutUser(): void
{
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), "", [
            "expires"  => time() - 3600,
            "path"     => $params["path"] ?: "/",
            "httponly" => true,
            "samesite" => "Lax",
        ]);
    }
    session_destroy();

    startSession();
    session_regenerate_id(true);
}

function currentUser(): ?array
{
    if (!isLoggedIn()) {
        return null;
    }

    global $conn;
    $db = ($conn instanceof mysqli)
        ? $conn
        : (function_exists("getConnection") ? getConnection() : null);

    if (!($db instanceof mysqli)) {
        return is_array($_SESSION["user"] ?? null) ? $_SESSION["user"] : null;
    }

    $userModel = new user($db);
    $user = method_exists($userModel, "findById")
        ? $userModel->findById(currentUserId())
        : null;

    if (!is_array($user)) {
        return is_array($_SESSION["user"] ?? null) ? $_SESSION["user"] : null;
    }

    if (isset($user["status"]) && strtolower((string) $user["status"]) !== "active") {
        logoutUser();
        return null;
    }

    return $user;
}

function requireLogin(): void
{
    if (currentUser() === null) {
        setMessage("Please log in first.", "info");
        redirect("login");
    }
}

function requireRole(string $role): void
{
    requireLogin();

    $currentRole = strtolower((string) ($_SESSION["role"] ?? ""));
    $expected    = strtolower($role);

    if ($currentRole !== $expected) {
        showErrorPage(
            403,
            "This page is not for your account",
            "You are logged in as " . $currentRole . ". This page is for the role " . $expected . "."
        );
    }
}

function csrfToken(): string
{
    if (!isset($_SESSION["csrf"])) {
        $_SESSION["csrf"] = bin2hex(random_bytes(32));
    }
    return $_SESSION["csrf"];
}

function isValidCsrf($token): bool
{
    return is_string($token) && hash_equals(csrfToken(), $token);
}

function setMessage(string $text, string $type = "success"): void
{
    $_SESSION["msg"]      = $text;
    $_SESSION["msg_type"] = $type;
}

function takeMessage(): ?array
{
    if (!isset($_SESSION["msg"])) {
        return null;
    }
    $msg = [
        "text" => $_SESSION["msg"],
        "type" => $_SESSION["msg_type"] ?? "info",
    ];
    unset($_SESSION["msg"], $_SESSION["msg_type"]);
    return $msg;
}

function rememberUsername(string $username): void
{
    setcookie("remember_username", $username, [
        "expires"  => time() + 86400 * 30,
        "path"     => "/",
        "httponly" => true,
        "samesite" => "Lax",
    ]);
}

function forgetUsername(): void
{
    setcookie("remember_username", "", ["expires" => time() - 3600, "path" => "/"]);
}

function rememberedUsername(): string
{
    $username = $_COOKIE["remember_username"] ?? "";
    return is_string($username) ? $username : "";
}

startSession();
