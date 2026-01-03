<?php
include "db.php";
session_start();

if (isset($_POST['login'])) {
    $student_id = $_POST['student_id'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM students WHERE student_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "s", $student_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $stored_hash);

    if (mysqli_stmt_fetch($stmt)) {
        if (password_verify($password, $stored_hash)) {
            $_SESSION['logged_in'] = true;
            header("Location: dashboard.php");
        } else {
            echo "Invalid password";
        }
    } else {
        echo "Student not found";
    }
}
?>

<form method="POST">
    Student ID: <input type="text" name="student_id" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit" name="login">Login</button>
</form>
