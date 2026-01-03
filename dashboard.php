<?php
session_start();

if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

$theme = "light";
if (isset($_COOKIE['theme'])) {
    $theme = $_COOKIE['theme'];
}
?>

<!DOCTYPE html>
<html>
<body style="
    background-color: <?php echo ($theme == 'dark') ? 'black' : 'white'; ?>;
    color: <?php echo ($theme == 'dark') ? 'white' : 'black'; ?>;
">

<h2>Welcome to Dashboard</h2>

<a href="preference.php">Change Theme</a><br><br>
<a href="logout.php">Logout</a>

</body>
</html>
