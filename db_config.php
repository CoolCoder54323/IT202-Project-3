<?php
mysqli_report(MYSQLI_REPORT_OFF);

$host = "sql1.njit.edu";
$dbUser = "nqd";
$dbName = "nqd";
$dbPass = "";

$conn = mysqli_connect($host, $dbUser, $dbPass, $dbName);
if (!$conn || !mysqli_set_charset($conn, "utf8mb4")) {
    http_response_code(503);
    exit("Could not connect to the chat database.");
}
