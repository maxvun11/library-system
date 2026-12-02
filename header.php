<?php
// Expects $pageTitle; config.php must be loaded first (session + e()).
$currentPage = basename($_SERVER['PHP_SELF']);
$navLinks = ['index.php' => 'Home', 'itemListPage.php' => 'Books'] + (currentUserId()
    ? ['userPage.php' => 'Profile', 'productCartPage.php' => 'Cart', 'logout.php' => 'Log out']
    : ['login.php' => 'Login', 'register.php' => 'Register']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo e($pageTitle); ?> · Best Books Catalogue</title>
  <link rel="stylesheet" href="styles.css">
  <script>
    // Runs before first paint so a saved light theme doesn't flash dark.
    try { var savedTheme = localStorage.getItem('theme'); if (savedTheme) document.documentElement.dataset.theme = savedTheme; } catch (err) {}
    function toggleTheme() {
      var root = document.documentElement, next = root.dataset.theme === 'light' ? 'dark' : 'light';
      root.dataset.theme = next;
      try { localStorage.setItem('theme', next); } catch (err) {}
    }
  </script>
</head>
<body>
<header class="topbar">
  <a class="brand" href="index.php">
    <span class="logo">
      <img src="bookopening.png" alt="" class="static-logo">
      <img src="bookopening.gif" alt="" class="animated-logo">
    </span>
    <span>Best Books Catalogue</span>
  </a>
  <nav aria-label="Main">
    <ul>
      <?php foreach ($navLinks as $href => $label): ?>
        <li><a href="<?php echo $href; ?>"<?php echo $href === $currentPage ? ' aria-current="page"' : ''; ?>><?php echo $label; ?></a></li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <button class="theme-toggle" type="button" onclick="toggleTheme()" aria-label="Toggle light and dark mode" title="Toggle light and dark mode">
    <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="12" cy="12" r="4.5" fill="currentColor"/><path d="M12 2v2.5M12 19.5V22M2 12h2.5M19.5 12H22M4.9 4.9l1.8 1.8M17.3 17.3l1.8 1.8M4.9 19.1l1.8-1.8M17.3 6.7l1.8-1.8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
    <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z" fill="currentColor"/></svg>
  </button>
</header>
