<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit;
}

if (!isset($_SESSION["booking_token"]) ||
    !is_string($_POST["token"] ?? null) ||
    !hash_equals($_SESSION["booking_token"], $_POST["token"])) {
    exit("Invalid request. Please return to Events and try again.");
}

// Remove the stored login details and end the session.
$_SESSION = [];
session_destroy();

header("Location: index.php");
exit;