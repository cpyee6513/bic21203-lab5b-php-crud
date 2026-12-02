
<?php
require "auth.php";
require "db.php";

$matric = $_GET["matric"] ?? $_POST["matric"] ?? "";
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (!hash_equals($_SESSION["csrf_token"],
        $_POST["csrf_token"] ?? "")) {
        exit("Invalid request.");
    }

    $name = trim($_POST["name"]);
    $role = $_POST["role"];

    if ($name == "" || strlen($name) > 100 ||
        !in_array($role, ["student", "lecturer"], true)) {

        $message = "Please enter valid information.";

    } else {

        $stmt = $conn->prepare(
            "UPDATE users SET name = ?, role = ?
             WHERE matric = ?"
        );

        $stmt->bind_param("sss", $name, $role, $matric);
        $stmt->execute();
        $stmt->close();

        if ($matric === $_SESSION["matric"]) {
            $_SESSION["name"] = $name;
            $_SESSION["role"] = $role;
        }

        header("Location: users.php?status=updated");
        exit();
    }
}

$stmt = $conn->prepare(
    "SELECT matric, name, role FROM users
     WHERE matric = ?"
);

$stmt->bind_param("s", $matric);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    exit("User not found.");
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

<h2>Update User</h2>

<p style="color:red;">
    <?php echo $message; ?>
</p>

<form method="POST" action="update.php">

    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

    <label>Matric:</label>
    <input type="text" name="matric"
           value="<?php echo htmlspecialchars($user["matric"]); ?>"
           readonly>
    <br><br>

    <label>Name:</label>
    <input type="text" name="name"
           value="<?php echo htmlspecialchars($user["name"]); ?>"
           maxlength="100" required>
    <br><br>

    <label>Access Level:</label>

    <select name="role" required>

        <option value="student"
            <?php if ($user["role"] == "student")
                echo "selected"; ?>>
            student
        </option>

        <option value="lecturer"
            <?php if ($user["role"] == "lecturer")
                echo "selected"; ?>>
            lecturer
        </option>

    </select>

    <br><br>

    <button type="submit">Update</button>

    <a href="users.php">Cancel</a>

</form>

</body>
</html>
