<?php
require 'config.php';

$sortOptions = [
    'title' => ['Title', 'b.book_title'],
    'age' => ['Book age', 'CAST(b.book_age AS UNSIGNED)'],
    'condition' => ['Condition', 'b.book_condition'],
    'price' => ['Price', 'b.book_price'],
];
$title = trim($_GET['title'] ?? '');
$author = trim($_GET['author'] ?? '');
$sort = isset($sortOptions[$_GET['sort'] ?? '']) ? $_GET['sort'] : 'title';

// ORDER BY comes from the whitelist above, never from user input.
$statement = $conn->prepare(
    "SELECT b.*, u.username AS uploader
     FROM book b
     JOIN user u ON u.user_id = b.user_id
     WHERE b.upload_status = 'accomplished'
       AND b.book_title LIKE ?
       AND COALESCE(b.book_author, '') LIKE ?
     ORDER BY {$sortOptions[$sort][1]}, b.book_title"
);
$titlePattern = "%$title%";
$authorPattern = "%$author%";
$statement->bind_param('ss', $titlePattern, $authorPattern);
$statement->execute();
$books = $statement->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Browse books';
include 'header.php';
?>
<main class="main">
  <h1>Browse books</h1>
  <form class="card toolbar" method="get">
    <input type="search" name="title" value="<?php echo e($title); ?>" placeholder="Title" aria-label="Search by title">
    <input type="search" name="author" value="<?php echo e($author); ?>" placeholder="Author" aria-label="Search by author">
    <select name="sort" aria-label="Sort by">
      <?php foreach ($sortOptions as $value => [$label]): ?>
        <option value="<?php echo $value; ?>"<?php echo $value === $sort ? ' selected' : ''; ?>>Sort: <?php echo $label; ?></option>
      <?php endforeach; ?>
    </select>
    <input type="submit" value="Search">
  </form>

  <?php if (!$books): ?>
    <p class="message">No books found.</p>
  <?php endif; ?>
  <div class="book-list">
    <?php foreach ($books as $book): ?>
      <a class="book-card-link" href="itemDetailPage.php?id=<?php echo (int) $book['book_id']; ?>">
        <article class="card">
          <h2><?php echo e($book['book_title']); ?></h2>
          <p>Author: <?php echo e($book['book_author']); ?></p>
          <p>Uploaded by: <?php echo e($book['uploader']); ?></p>
          <p>Age: <?php echo e($book['book_age']); ?> years</p>
          <p>Condition: <?php echo e($book['book_condition'] ?? 'Not specified'); ?></p>
          <p>Price: RM <?php echo e($book['book_price']); ?></p>
        </article>
      </a>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'footer.php'; ?>
