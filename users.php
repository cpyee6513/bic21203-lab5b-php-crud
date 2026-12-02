
<?php
require "auth.php";
require "db.php";

$sql = "SELECT matric, name, role FROM users
        ORDER BY matric ASC";

$result = $conn->query($sql);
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

<h2>User List</h2>

<p>
    Welcome,
    <?php echo htmlspecialchars($_SESSION["name"]); ?>
</p>

<?php if (isset($_GET["status"])) { ?>

    <?php if ($_GET["status"] == "updated") { ?>
        <p style="color:green;">
            User updated successfully!
        </p>
    <?php } elseif ($_GET["status"] == "deleted") { ?>
        <p style="color:green;">
            User deleted successfully!
        </p>
    <?php } ?>

<?php } ?>

<table border="1" cellpadding="10">

    <tr>
        <th>Matric</th>
        <th>Name</th>
        <th>Level</th>
        <th colspan="2">Action</th>
    </tr>

    <?php while ($row = $result->fetch_assoc()) { ?>

        <tr>
            <td>
                <?php echo htmlspecialchars($row["matric"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["name"]); ?>
            </td>

            <td>
                <?php echo htmlspecialchars($row["role"]); ?>
            </td>

            <td>
                <a href="update.php?matric=<?php
                    echo urlencode($row["matric"]); ?>">
                    Update
                </a>
            </td>

            <td>
                <form method="POST" action="delete.php"
                      onsubmit="return confirm('Are you sure you want to delete this user?');">

                    <input type="hidden" name="matric"
                           value="<?php echo htmlspecialchars($row["matric"]); ?>">

                    <input type="hidden" name="csrf_token"
                           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                    <button type="submit">Delete</button>

                </form>
            </td>
        </tr>

    <?php } ?>

</table>

<br>

<a href="register.php">Register New User</a>

<br><br>

<form method="POST" action="logout.php" class="logout-form">
    <input type="hidden" name="csrf_token"
           value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

    <button type="submit" class="logout-btn">
        Logout
    </button>
</form>

</body>
</html>

<?php
$conn->close();
?>
