<?php
// db.php
// Every file in the api folder includes this file.
// It starts the session, connects to MySQL and has a few helper functions.

// database settings (these are the XAMPP defaults, change them if your MySQL is different)
$db_host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "wordle";

// don't print PHP errors, they would break the JSON we send back
ini_set("display_errors", 0);

// make the session cookie safer: JavaScript can't read it and other sites can't use it
ini_set("session.cookie_httponly", 1);
ini_set("session.cookie_samesite", "Strict");
ini_set("session.use_strict_mode", 1);   // don't accept session ids that the server didn't create
// on a real HTTPS server, only send the cookie over HTTPS (XAMPP on localhost uses plain HTTP, so it is off there)
if (!empty($_SERVER["HTTPS"]) && $_SERVER["HTTPS"] != "off") {
    ini_set("session.cookie_secure", 1);
}
session_start();

// all the api files send back JSON
header("Content-Type: application/json");

// sends $data back to the browser as JSON and stops the script
function send($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// reads the JSON that the browser sent and turns it into a PHP array
function get_input() {
    $input = json_decode(file_get_contents("php://input"), true);
    if (!is_array($input)) {
        send(["error" => "Invalid JSON"], 400);
    }
    return $input;
}

// stops with a 401 error if nobody is logged in, otherwise returns the user's id
function require_login() {
    if (!isset($_SESSION["user_id"])) {
        send(["error" => "You must be logged in"], 401);
    }
    return $_SESSION["user_id"];
}

// if anything goes wrong with the database, send a simple error instead of crashing
set_exception_handler(function ($e) {
    error_log($e->getMessage());   // the real error goes in the Apache error log
    send(["error" => "Server error, please try again later"], 500);
});

// connect to MySQL (if it fails, an exception is thrown and the handler above sends the error)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name);
