<?php
require 'config.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || trim($password) === '') {
        $error = 'Please fill in a username and a password.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $statement = $conn->prepare('INSERT INTO user (username, password) VALUES (?, ?)');
        $statement->bind_param('ss', $username, $hash);
        try {
            $statement->execute();
            session_regenerate_id(true);
            $_SESSION['userId'] = $conn->insert_id;
            $_SESSION['username'] = $username;
            redirect('userPage.php');
        } catch (mysqli_sql_exception $exception) {
            if ($exception->getCode() !== 1062) { // 1062 = duplicate key
                throw $exception;
            }
            $error = 'That username is already registered.';
        }
    }
}

$pageTitle = 'Register';
include 'header.php';
?>
<main class="main">
  <h1 class="center">Register</h1>
  <form class="card form" method="post">
    <?php if ($error !== ''): ?>
      <p class="message error" role="alert"><?php echo e($error); ?></p>
    <?php endif; ?>
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?php echo e($username); ?>" maxlength="100" autocomplete="username" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="new-password" required>
    </div>
    <input type="submit" value="Register">
  </form>
  <p class="center muted">Already have an account? <a href="login.php">Log in</a></p>
</main>
<?php include 'footer.php'; ?>
