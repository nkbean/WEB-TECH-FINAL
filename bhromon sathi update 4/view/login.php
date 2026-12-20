<?php
require_once "../model/db.php";

$conn = connectDB();

function test_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    return $data;
}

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

        $stmt = mysqli_prepare($conn, "SELECT id, username, password FROM users WHERE username = ? AND role = ?");
        mysqli_stmt_bind_param($stmt, "ss", $username, $role);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if ($user && password_verify($password, $user["password"])) {

            if ($role === "Traveller") {
                header("Location: ../Traveller%20dashboard/traveller.php?user=" . urlencode($user["username"]));
            } elseif ($role === "Hotel Manager") {
                header("Location: hotel-dashboard.php?id=" . urlencode($user["username"]));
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

          <input type="hidden" name="wrong_attempts" value="<?php echo $wrongAttempts; ?>">
          <input type="hidden" name="lock_until" value="<?php echo $lockUntil; ?>">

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
