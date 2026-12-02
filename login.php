
<?php
session_start();
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST["matric"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE matric = ?"
    );

    $stmt->bind_param("s", $matric);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify(
        $password, $user["password"]
    )) {

        session_regenerate_id(true);

        $_SESSION["matric"] = $user["matric"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        header("Location: users.php");
        exit();

    } else {

        $message = "Invalid username or password, try login again.";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>User Login</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<h2>User Login</h2>

<form method="POST" action="">

    <label>Matric:</label>
    <input type="text" name="matric" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <button type="submit">Login</button>

</form>

<p style="color:red;">
    <?php echo $message; ?>
</p>

<br>

<a href="register.php">Register</a> here if you have not.

</body>
</html>
