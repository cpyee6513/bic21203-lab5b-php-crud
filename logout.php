
<?php
require "auth.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: users.php");
    exit();
}

if (!hash_equals($_SESSION["csrf_token"],
    $_POST["csrf_token"] ?? "")) {
    exit("Invalid request.");
}

session_unset();
session_destroy();

header("Location: login.php");
exit();
