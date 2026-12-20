<?php
require_once "../model/userModel.php";
require_once "validation.php";

$role = $username = "";
$roleErr = $usernameErr = $passwordErr = $loginErr = "";
$wrongAttempts = 0;
$lockUntil = 0;

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = test_input($_POST["role"] ?? "");
    $username = test_input($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $wrongAttempts = (int) ($_POST["wrong_attempts"] ?? 0);
    $lockUntil = (int) ($_POST["lock_until"] ?? 0);

    if (time() < $lockUntil) {
        $loginErr = "Login is locked. Try again after 1 minute.";
    } elseif ($role === "") {
        $roleErr = "Please select who you are.";
    } elseif ($role !== "Traveller" && $role !== "Hotel Manager" && $role !== "Admin") {
        $roleErr = "Invalid account type.";
    }

    if ($username === "") {
        $usernameErr = "Username is required.";
    } elseif (strlen($username) < 3) {
        $usernameErr = "Username must be at least 3 characters.";
    }

    if ($password === "") {
        $passwordErr = "Password is required.";
    } elseif (strlen($password) < 6) {
        $passwordErr = "Password must be at least 6 characters.";
    }

    if ($loginErr === "" && $roleErr === "" && $usernameErr === "" && $passwordErr === "") {

        if (checkLogin($username, $password, $role)) {

            if ($role === "Traveller") {
                header("Location: ../Traveller%20dashboard/traveller.php?user=" . urlencode($username));
            } elseif ($role === "Hotel Manager") {
                header("Location: hotel-dashboard.php?id=" . urlencode($username));
            } else {
                header("Location: ../admin%20dashboard/admin.html");
            }
            exit();

        } else {

            $wrongAttempts++;
            $loginErr = "Wrong username or password! Attempt " . $wrongAttempts . " of 3.";

            if ($wrongAttempts >= 3) {
                $wrongAttempts = 0;
                $lockUntil = time() + 60;
                $loginErr = "Too many wrong attempts, locked for 1 minute.";
            }
        }
    }
}
?>
