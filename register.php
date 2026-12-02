
<?php
require "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $matric = trim($_POST["matric"]);
    $name = trim($_POST["name"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    if ($matric == "" || $name == "" ||
        $_POST["password"] == "" ||
        !in_array($role, ["student", "lecturer"], true)) {

        $message = "Please complete all fields correctly.";

    } else {

        $check = $conn->prepare(
            "SELECT matric FROM users WHERE matric = ?"
        );

        $check->bind_param("s", $matric);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {

            $message = "Matric number already exists.";

        } else {

            $stmt = $conn->prepare(
                "INSERT INTO users (matric, name, password, role)
                 VALUES (?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "ssss", $matric, $name, $password, $role
            );

            if ($stmt->execute()) {
                $message = "Registration successful!";
            } else {
                $message = "Registration failed.";
            }

            $stmt->close();
        }

        $check->close();
    }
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

<h2>User Registration</h2>

<form method="POST" action="">

    <label>Matric:</label>
    <input type="text" name="matric"
           maxlength="10" required>
    <br><br>

    <label>Name:</label>
    <input type="text" name="name"
           maxlength="100" required>
    <br><br>

    <label>Password:</label>
    <input type="password" name="password" required>
    <br><br>

    <label>Role:</label>
    <select name="role" required>
        <option value="">Please select</option>
        <option value="student">Student</option>
        <option value="lecturer">Lecturer</option>
    </select>
    <br><br>

    <button type="submit">Submit</button>

</form>

<p><?php echo $message; ?></p>

<p>
    Already have an account?
    <a href="login.php">Login here</a>
</p>

</body>
</html>
