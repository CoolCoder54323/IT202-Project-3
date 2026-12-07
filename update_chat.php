<?php
if (!isset($_POST["username"], $_POST["password"], $_POST["message"])
    || !is_string($_POST["username"]) || !is_string($_POST["password"])
    || !is_string($_POST["message"])) {
    http_response_code(400);
    exit("Enter your username and password. No rows updated.");
}

$user = trim($_POST["username"]);
$pass = $_POST["password"];
$message = $_POST["message"];

if ($user === "" || $pass === "" || strlen($pass) > 72 || strlen($message) > 16000) {
    http_response_code(400);
    exit("Check your username, password, and message length. No rows updated.");
}

require "db_config.php";

$sql = "SELECT password FROM chat WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    exit("Could not check the username and password.");
}

mysqli_stmt_bind_param($stmt, "s", $user);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit("Could not check the username and password.");
}

mysqli_stmt_bind_result($stmt, $savedPass);
$found = mysqli_stmt_fetch($stmt);
mysqli_stmt_close($stmt);

if ($found === false) {
    http_response_code(500);
    exit("Could not check the username and password.");
}
if (!$found || !password_verify($pass, $savedPass)) {
    http_response_code(403);
    exit("Wrong username or password. No rows updated.");
}

$sql = "UPDATE chat SET message = ? WHERE username = ? AND password = ?";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    http_response_code(500);
    exit("Could not save the chat.");
}

mysqli_stmt_bind_param($stmt, "sss", $message, $user, $savedPass);
if (!mysqli_stmt_execute($stmt)) {
    http_response_code(500);
    exit("Could not save the chat.");
}

$rows = mysqli_stmt_affected_rows($stmt);
if ($rows === 0) {
    echo "No rows updated.";
} else {
    echo "Chat updated.";
}
