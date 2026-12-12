<?php
session_start();
require_once "config.php";

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

$role = $username = "";
$roleErr = $usernameErr = $passwordErr = $loginErr = "";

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
    } else {

        if ($role === "") {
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

        if ($roleErr === "" && $usernameErr === "" && $passwordErr === "") {

            $stmt = $conn->prepare("SELECT id, username, password, full_name FROM users WHERE username = ? AND role = ?");
            $stmt->bind_param("ss", $username, $role);
            $stmt->execute();
            $result = $stmt->get_result();
            $user = $result->fetch_assoc();
            $stmt->close();

            if ($user && password_verify($password, $user["password"])) {

                $_SESSION["wrong_attempts"] = 0;
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["username"] = $user["username"];
                $_SESSION["full_name"] = $user["full_name"];
                $_SESSION["role"] = $role;

                if ($role === "Traveller") {
                    header("Location: Traveller%20dashboard/traveller.html");
                } elseif ($role === "Hotel Manager") {
                    header("Location: hotel-dashboard.php");
                } else {
                    header("Location: admin%20dashboard/admin.html");
                }
                exit();

            } else {

                $_SESSION["wrong_attempts"]++;
                $loginErr = "Wrong username or password! Attempt " . $_SESSION["wrong_attempts"] . " of 3.";

                if ($_SESSION["wrong_attempts"] >= 3) {
                    $_SESSION["lock_until"] = time() + 60;
                    $_SESSION["wrong_attempts"] = 0;
                    $loginErr = "Too many wrong attempts, locked for 1 minute.";
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - Bhromon Sathi</title>
  <link rel="stylesheet" href="login.css">
</head>
<body>

  <div class="page">

    <div class="left-side">
      <h1 class="logo">Bhromon Sathi</h1>
      <div class="left-text">
        <p>Cox's Bazar, Chattogram</p>
        <h2>Explore Bangladesh with us.</h2>
      </div>
    </div>

    <div class="right-side">
      <div class="container">
        <h2>Welcome back</h2>
        <p class="sub-text">Log in to your account</p>

        <form id="loginForm" method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" novalidate>

          <div class="form-group">
            <label>Login as</label>
            <div class="options">
              <label><input type="radio" name="role" value="Traveller" <?php if ($role == "Traveller") echo "checked"; ?>> Traveller</label>
              <label><input type="radio" name="role" value="Hotel Manager" <?php if ($role == "Hotel Manager") echo "checked"; ?>> Hotel Manager</label>
              <label><input type="radio" name="role" value="Admin" <?php if ($role == "Admin") echo "checked"; ?>> Admin</label>
            </div>
            <span class="error" id="roleError"><?php echo $roleErr; ?></span>
          </div>

          <div class="form-group">
            <label for="username">Username / Email / Hotel ID</label>
            <input type="text" id="username" name="username" placeholder="Enter your username" value="<?php echo htmlspecialchars($username); ?>">
            <span class="error" id="usernameError"><?php echo $usernameErr; ?></span>
          </div>

          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter your password">
            <span class="error" id="passwordError"><?php echo $passwordErr; ?></span>
          </div>

          <div class="form-group">
            <label class="show-pass"><input type="checkbox" id="showPassword"> Show password</label>
          </div>

          <span class="error login-error" id="loginError"><?php echo $loginErr; ?></span>

          <button type="submit">Log In</button>
        </form>

        <p class="bottom-text">Don't have an account? <a href="register.html">Create new account</a></p>
      </div>
    </div>

  </div>

  <script src="login.js"></script>
</body>
</html>
