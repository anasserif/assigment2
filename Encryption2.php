<?php
$password = "";
$hashedPassword = "";
$result = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (isset($_POST["password"])) {
        $password = $_POST["password"];
    }

    if (isset($_POST["hash"])) {
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
    }

    if (isset($_POST["verify"])) {
        if (isset($_POST["stored_hash"])) {
            $hashedPassword = $_POST["stored_hash"];

            if (password_verify($password, $hashedPassword)) {
                $result = "match";
            } else {
                $result = "no match";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>PHP Password Hashing</title>
</head>
<body>

<h2>PHP Password Hashing Assignment</h2>

<form method="post">

    <label>Enter Password:</label><br>
    <input type="text" name="password" value="<?php echo htmlspecialchars($password); ?>"><br><br>

    <input type="submit" name="hash" value="Hashing">
    <input type="submit" name="verify" value="Verify"><br><br>

    <label>Hashed Password:</label><br>
    <input type="text" name="stored_hash" size="80"
           value="<?php echo htmlspecialchars($hashedPassword); ?>"><br><br>

</form>

<?php if ($hashedPassword != ""): ?>
    <p><strong>Hashed Password:</strong></p>
    <p><?php echo htmlspecialchars($hashedPassword); ?></p>
<?php endif; ?>

<?php if ($result != ""): ?>
    <p><strong>Verification Result:</strong> <?php echo $result; ?></p>
<?php endif; ?>

</body>
</html>
