<?php
$config = require_once __DIR__ . "/config.php";
require_once __DIR__ . "/database.php";
require_once __DIR__ . "/../helpers/validation.php";
require_once __DIR__ . "/../helpers/dates.php";
require_once __DIR__ . "/../helpers/session.php";
require_once __DIR__ . "/../helpers/navigation.php";
require_once __DIR__ . "/../models/user.php";
require_once __DIR__ . "/../models/ActivityLog.php";

date_default_timezone_set("Asia/Dhaka");

if (!defined("SHOW_ERRORS")) {
    define("SHOW_ERRORS", is_array($config) ? (bool) ($config["show_errors"] ?? false) : true);
}

error_reporting(E_ALL);
ini_set("display_errors", SHOW_ERRORS ? "1" : "0");
ini_set("log_errors", "1");
ini_set("error_log", __DIR__ . "/../logs/error.log");

function handleError(Throwable $error): void
{
    $line = date("Y-m-d H:i:s") . " | " . $error->getMessage() . " | " .
            $error->getFile() . " line " . $error->getLine() . "\n";
    @file_put_contents(__DIR__ . "/../logs/error.log", $line, FILE_APPEND);

    http_response_code(500);

    if (defined("IS_API")) {
        header("Content-Type: application/json");
        echo json_encode(["error" => "Something went wrong on the server"]);
        exit;
    }

    $details = SHOW_ERRORS ? $error->getMessage() : "";
    require __DIR__ . "/../views/errors/500.php";
    exit;
}
set_exception_handler("handleError");

startSession();

