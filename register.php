<?php
session_start();
require_once 'config.php';

$usernameErr = $passwordErr = "";
$username = $password = "";
$registrationError = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($username === "") {
        $usernameErr = "Please fill in your username.";
    }

    if (trim($password) === "") {
        $passwordErr = "Password is required.";
    }

    if (isset($_POST["Register"]) && $usernameErr === "" && $passwordErr === "") {
        $statement = mysqli_prepare($conn, "INSERT INTO user (username, password) VALUES (?, ?)");
        if (!$statement) {
            die("Registration failed: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($statement, "ss", $username, $password);
        if (mysqli_stmt_execute($statement)) {
            $_SESSION["username"] = $username;
            $_SESSION["userId"] = mysqli_insert_id($conn);
            mysqli_stmt_close($statement);
            mysqli_close($conn);
            header("Location: userPage.php");
            exit;
        }

        if (mysqli_errno($conn) === 1062) {
            $registrationError = "That username is already registered.";
        } else {
            $registrationError = "Registration failed: " . mysqli_stmt_error($statement);
        }
        mysqli_stmt_close($statement);
    }
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Register an Account</title>
  <link rel="stylesheet" href="styles.css">
  <style>
    .error { color: #ff0000; }
  </style>
</head>
<body>
  <?php include 'header.php'; ?>
  <?php include 'nav.php'; ?>

  <h1 class="Register">Register</h1>
  <div class="container">
    <form method="post" action="register.php">
      <div class="row">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>" required>
        <span class="error"><?php echo htmlspecialchars($usernameErr, ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <div class="row">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
        <span class="error"><?php echo htmlspecialchars($passwordErr, ENT_QUOTES, 'UTF-8'); ?></span>
      </div>
      <div class="row">
        <input type="submit" name="Register" value="Register">
      </div>
    </form>
  </div>
  <p class="existing-account">Already have an account? <a class="login-button" href="login.php">Log in</a></p>

  <?php if ($registrationError !== ""): ?>
    <div class="error" role="alert"><?php echo htmlspecialchars($registrationError, ENT_QUOTES, 'UTF-8'); ?></div>
  <?php endif; ?>

  <?php include 'footer.php'; ?>
</body>
</html>
