<?php
require 'config.php';

$username = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $statement = $conn->prepare('SELECT user_id, password FROM user WHERE username = ?');
    $statement->bind_param('s', $username);
    $statement->execute();
    $user = $statement->get_result()->fetch_assoc();
    $stored = $user['password'] ?? '';

    // Accounts made before password hashing store plain text; accept them once and upgrade below.
    $isPlainText = $stored !== '' && password_get_info($stored)['algo'] === null;
    $valid = $isPlainText ? hash_equals($stored, $password) : password_verify($password, $stored);

    if ($user && $valid) {
        if (password_needs_rehash($stored, PASSWORD_DEFAULT)) {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update = $conn->prepare('UPDATE user SET password = ? WHERE user_id = ?');
            $update->bind_param('si', $hash, $user['user_id']);
            $update->execute();
        }
        session_regenerate_id(true);
        $_SESSION['userId'] = (int) $user['user_id'];
        $_SESSION['username'] = $username;
        redirect('index.php');
    }
    $error = 'Login failed. Check your username and password.';
}

$pageTitle = 'Login';
include 'header.php';
?>
<main class="main">
  <h1 class="center">Login</h1>
  <form class="card form" method="post">
    <?php if ($error !== ''): ?>
      <p class="message error" role="alert"><?php echo e($error); ?></p>
    <?php endif; ?>
    <div class="field">
      <label for="username">Username</label>
      <input type="text" id="username" name="username" value="<?php echo e($username); ?>" autocomplete="username" required>
    </div>
    <div class="field">
      <label for="password">Password</label>
      <input type="password" id="password" name="password" autocomplete="current-password" required>
    </div>
    <input type="submit" value="Login">
  </form>
  <p class="center muted">No account yet? <a href="register.php">Register</a></p>
</main>
<?php include 'footer.php'; ?>
