<?php
require_once "db.php";

function checkLogin($username, $password, $role)
{
    $conn = connectDB();
    $stmt = mysqli_prepare($conn, "SELECT password FROM users WHERE username = ? AND role = ?");
    mysqli_stmt_bind_param($stmt, "ss", $username, $role);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);
    mysqli_close($conn);
    return $row && password_verify($password, $row["password"]);
}
?>
