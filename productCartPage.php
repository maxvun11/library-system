<?php
require 'config.php';

$userId = requireLogin();
$cart = $_SESSION['cart'] ?? [];

if (isset($_POST['removeItem'])) {
    $_SESSION['cart'] = array_values(array_diff($cart, [(int) $_POST['removeItem']]));
    redirect('productCartPage.php');
}

$purchased = [];
$unavailableCount = 0;

if (isset($_POST['purchase'])) {
    $select = $conn->prepare(
        "SELECT book_title, book_price FROM book
         WHERE book_id = ? AND upload_status = 'accomplished' AND user_id <> ?"
    );
    // The status check makes this a no-op if someone else bought the book first.
    $markSold = $conn->prepare(
        "UPDATE book SET upload_status = 'sold'
         WHERE book_id = ? AND upload_status = 'accomplished' AND user_id <> ?"
    );
    $clearRequests = $conn->prepare('DELETE FROM book_exchange WHERE book_id = ? OR offered_book_id = ?');

    foreach ($cart as $bookId) {
        $select->bind_param('ii', $bookId, $userId);
        $select->execute();
        $book = $select->get_result()->fetch_assoc();

        $markSold->bind_param('ii', $bookId, $userId);
        if ($book && $markSold->execute() && $markSold->affected_rows === 1) {
            $clearRequests->bind_param('ii', $bookId, $bookId);
            $clearRequests->execute();
            $purchased[] = $book;
        } else {
            $unavailableCount++;
        }
    }
    $_SESSION['cart'] = $cart = [];
}

$books = [];
if ($cart) {
    $ids = implode(',', array_map('intval', $cart));
    $statement = $conn->prepare(
        "SELECT book_id, book_title, book_price FROM book
         WHERE book_id IN ($ids) AND upload_status = 'accomplished' AND user_id <> ?"
    );
    $statement->bind_param('i', $userId);
    $statement->execute();
    $books = array_column($statement->get_result()->fetch_all(MYSQLI_ASSOC), null, 'book_id');
}

$pageTitle = 'Your cart';
include 'header.php';
?>
<main class="main">
  <h1>Your cart</h1>

  <?php if ($purchased): ?>
    <section class="card">
      <h2>Thanks for your purchase</h2>
      <?php foreach ($purchased as $book): ?>
        <div class="list-row">
          <p><?php echo e($book['book_title']); ?></p>
          <p>RM <?php echo e($book['book_price']); ?></p>
        </div>
      <?php endforeach; ?>
      <div class="total">
        <span>Total paid</span>
        <span>RM <?php echo number_format(array_sum(array_column($purchased, 'book_price')), 2); ?></span>
      </div>
    </section>
  <?php endif; ?>
  <?php if ($unavailableCount): ?>
    <p class="message error"><?php echo $unavailableCount; ?> book(s) were no longer available and were not purchased.</p>
  <?php endif; ?>

  <section class="card">
    <?php if (!$cart): ?>
      <p class="muted">Your cart is empty. <a href="itemListPage.php">Browse books</a></p>
    <?php else: ?>
      <?php foreach ($cart as $bookId): ?>
        <div class="list-row">
          <?php if (isset($books[$bookId])): ?>
            <div>
              <h3><?php echo e($books[$bookId]['book_title']); ?></h3>
              <p class="muted">RM <?php echo e($books[$bookId]['book_price']); ?></p>
            </div>
          <?php else: ?>
            <p class="muted">This book is no longer available.</p>
          <?php endif; ?>
          <form method="post">
            <button class="btn-danger" type="submit" name="removeItem" value="<?php echo (int) $bookId; ?>">Remove</button>
          </form>
        </div>
      <?php endforeach; ?>
      <form class="total" method="post">
        <span>Total: RM <?php echo number_format(array_sum(array_column($books, 'book_price')), 2); ?></span>
        <input type="submit" name="purchase" value="Purchase">
      </form>
    <?php endif; ?>
  </section>
</main>
<?php include 'footer.php'; ?>
