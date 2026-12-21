<?php
session_start();
require_once "../model/userModel.php";
require_once "validation.php";

$role = $username = "";
$roleErr = $usernameErr = $passwordErr = $loginErr = "";
if (($_GET["action"] ?? "") === "logout") {
    $_SESSION = [];
    session_destroy();
    header("Location: login.php");
    exit();
}

if (!isset($_SESSION["wrong_attempts"])) {
    $_SESSION["wrong_attempts"] = 0;
}
if (!isset($_SESSION["lock_until"])) {
    $_SESSION["lock_until"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $role = test_input($_POST["role"] ?? "");
    $username = test_input($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (time() < $_SESSION["lock_until"]) {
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

            $_SESSION["wrong_attempts"] = 0;
            $_SESSION["username"] = $username;
            $_SESSION["role"] = $role;

            if ($role === "Traveller") {
                header("Location: ../Traveller%20dashboard/traveller.php?user=" . urlencode($username));
            } elseif ($role === "Hotel Manager") {
                header("Location: hotel-dashboard.php");
            } else {
                header("Location: ../admin%20dashboard/admin.html");
            }
            exit();

        } else {

            $_SESSION["wrong_attempts"]++;
            $loginErr = "Wrong username or password! Attempt " . $_SESSION["wrong_attempts"] . " of 3.";

            if ($_SESSION["wrong_attempts"] >= 3) {
                $_SESSION["wrong_attempts"] = 0;
                $_SESSION["lock_until"] = time() + 60;
                $loginErr = "Too many wrong attempts, locked for 1 minute.";
            }
        }
    }
}
?>
