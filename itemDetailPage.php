<?php
require 'config.php';

$id = (int) ($_GET['id'] ?? 0);
$userId = currentUserId();

$statement = $conn->prepare('SELECT * FROM book WHERE book_id = ?');
$statement->bind_param('i', $id);
$statement->execute();
$book = $statement->get_result()->fetch_assoc();

if (!$book) {
    http_response_code(404);
    $pageTitle = 'Book not found';
    include 'header.php';
    echo '<main class="main"><h1>Book not found</h1><p><a href="itemListPage.php">Back to all books</a></p></main>';
    include 'footer.php';
    exit;
}

$isOwner = $userId === (int) $book['user_id'];
$isListed = $book['upload_status'] === 'accomplished';
$canTrade = $userId && !$isOwner && $isListed;
$inCart = in_array($id, $_SESSION['cart'] ?? [], true);
$hasRequest = false;
$offerBooks = [];

if ($canTrade) {
    $statement = $conn->prepare('SELECT 1 FROM book_exchange WHERE book_id = ? AND user_id = ?');
    $statement->bind_param('ii', $id, $userId);
    $statement->execute();
    $hasRequest = $statement->get_result()->num_rows > 0;

    $statement = $conn->prepare(
        "SELECT book_id, book_title FROM book
         WHERE user_id = ? AND upload_status = 'accomplished'
         ORDER BY book_title"
    );
    $statement->bind_param('i', $userId);
    $statement->execute();
    $offerBooks = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $offeredBookId = (int) ($_POST['offeredBookId'] ?? 0);
    if (!$canTrade) {
        flash('This book is not available to you.');
    } elseif (isset($_POST['addCart'])) {
        if (!$inCart) {
            $_SESSION['cart'][] = $id;
        }
        flash('Added to your cart.');
    } elseif ($hasRequest) {
        flash('You have already requested this book.');
    } elseif (!in_array($offeredBookId, array_column($offerBooks, 'book_id'))) {
        flash('Choose one of your listed books to offer.');
    } else {
        $statement = $conn->prepare('INSERT INTO book_exchange (book_id, user_id, offered_book_id) VALUES (?, ?, ?)');
        $statement->bind_param('iii', $id, $userId, $offeredBookId);
        $statement->execute();
        flash('Exchange request sent.');
    }
    redirect("itemDetailPage.php?id=$id");
}

$message = flash();
$pageTitle = $book['book_title'];
include 'header.php';
?>
<main class="main">
  <article class="card">
    <h1><?php echo e($book['book_title']); ?></h1>
    <p><?php echo nl2br(e($book['book_summary'])); ?></p>
    <?php if ($message !== ''): ?>
      <p class="message"><?php echo e($message); ?></p>
    <?php endif; ?>

    <dl class="details">
      <div><dt>Author</dt><dd><?php echo e($book['book_author']); ?></dd></div>
      <div><dt>Condition</dt><dd><?php echo e($book['book_condition'] ?? 'Not specified'); ?></dd></div>
      <div><dt>Age</dt><dd><?php echo e($book['book_age']); ?> years</dd></div>
      <div><dt>Price</dt><dd>RM <?php echo e($book['book_price']); ?></dd></div>
    </dl>

    <div class="actions">
      <?php if (!$userId): ?>
        <a class="btn" href="login.php">Log in to swap or buy</a>
      <?php elseif ($isOwner): ?>
        <p class="message">This is your book.</p>
      <?php elseif (!$isListed): ?>
        <p class="message">This book is no longer available.</p>
      <?php else: ?>
        <?php if ($hasRequest): ?>
          <p class="message">Exchange request is pending.</p>
        <?php elseif (!$offerBooks): ?>
          <p class="message">List a book of your own to request an exchange.</p>
        <?php else: ?>
          <form method="post">
            <label for="offeredBookId">Choose one of your books to offer:</label>
            <select id="offeredBookId" name="offeredBookId" required>
              <option value="">Choose a book</option>
              <?php foreach ($offerBooks as $offer): ?>
                <option value="<?php echo (int) $offer['book_id']; ?>"><?php echo e($offer['book_title']); ?></option>
              <?php endforeach; ?>
            </select>
            <button type="submit">Request exchange</button>
          </form>
        <?php endif; ?>

        <?php if ($inCart): ?>
          <a class="btn btn-secondary" href="productCartPage.php">In your cart</a>
        <?php else: ?>
          <form method="post">
            <button type="submit" name="addCart" value="1">Add to cart</button>
          </form>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </article>
</main>
<?php include 'footer.php'; ?>
