<?php
$configPath = __DIR__ . "/config.php";
if (is_file($configPath)) {
    require_once $configPath;
}

function getConnection(): mysqli
{
    static $conn = null;

    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $conn = mysqli_connect(DB_HOST, DB_USER, DB_PASS, DB_NAME);
        mysqli_set_charset($conn, "utf8mb4");
        mysqli_query($conn, "SET time_zone = '+06:00'");
    }

    return $conn;
}
