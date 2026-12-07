<?php
header("Content-Type: text/plain");
header("Cache-Control: no-store");
header("X-Content-Type-Options: nosniff");

if (!isset($_GET["username"]) || !is_string($_GET["username"]) || trim($_GET["username"]) === "") {
    http_response_code(400);
    exit("Enter a username to listen to.");
}

$name = trim($_GET["username"]);
require "db_config.php";

$sql = "SELECT message FROM chat WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    exit("Could not read the chat.");
}

mysqli_stmt_bind_param($stmt, "s", $name);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit("Could not read the chat.");
}

mysqli_stmt_bind_result($stmt, $message);
$found = mysqli_stmt_fetch($stmt);
if ($found === false) {
    http_response_code(500);
    exit("Could not read the chat.");
}
if (!$found) {
    http_response_code(404);
    exit("User not found.");
}

echo $message;
