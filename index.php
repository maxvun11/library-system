<?php
require 'config.php';

$pageTitle = 'Home';
include 'header.php';
?>
<main class="main">
  <section class="card hero">
    <div>
      <h1>Trade your books easily</h1>
      <p>Find the books you want and exchange them with others.</p>
      <div class="hero-actions">
        <a class="btn" href="itemListPage.php">Browse books</a>
        <a class="btn btn-secondary" href="userPage.php">List a book</a>
      </div>
    </div>
    <img class="home-picture" src="bookopening.png" alt="Illustration of two books">
  </section>
</main>
<?php include 'footer.php'; ?>
