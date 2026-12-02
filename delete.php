
<?php
require "auth.php";
require "db.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: users.php");
    exit();
}

if (!hash_equals($_SESSION["csrf_token"],
    $_POST["csrf_token"] ?? "")) {
    exit("Invalid request.");
}

$matric = $_POST["matric"] ?? "";

if ($matric === $_SESSION["matric"]) {
    exit("You cannot delete your own account.
          <a href='users.php'>Go back</a>");
}

$stmt = $conn->prepare(
    "DELETE FROM users WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: users.php?status=deleted");
exit();
