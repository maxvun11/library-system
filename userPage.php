<?php
require 'config.php';

$userId = requireLogin();
$conditions = ['Excellent', 'Good', 'Poor'];
$statusLabels = ['accomplished' => 'Listed', 'sold' => 'Sold', 'pending' => 'Pending'];

// Exchange requests for my books; can_accept is the single rule for whether a swap can go ahead.
$statement = $conn->prepare(
    "SELECT e.exchange_id, e.book_id, e.user_id AS requester_id, e.offered_book_id,
            requester.username AS requester_name,
            requested.book_title, offered.book_title AS offered_title,
            (requested.upload_status = 'accomplished'
             AND offered.upload_status = 'accomplished'
             AND offered.user_id = e.user_id) AS can_accept
     FROM book_exchange e
     JOIN book requested ON requested.book_id = e.book_id
     JOIN user requester ON requester.user_id = e.user_id
     LEFT JOIN book offered ON offered.book_id = e.offered_book_id
     WHERE requested.user_id = ?
     ORDER BY e.exchange_id"
);
$statement->bind_param('i', $userId);
$statement->execute();
$requests = array_column($statement->get_result()->fetch_all(MYSQLI_ASSOC), null, 'exchange_id');

if (isset($_POST['exchangeAction'])) {
    $request = $requests[(int) ($_POST['exchangeId'] ?? 0)] ?? null;

    if (!$request) {
        flash('This exchange request is no longer available.');
    } elseif ($_POST['exchangeAction'] === 'decline') {
        $statement = $conn->prepare('DELETE FROM book_exchange WHERE exchange_id = ?');
        $statement->bind_param('i', $request['exchange_id']);
        $statement->execute();
        flash('Exchange request declined.');
    } elseif ($request['can_accept']) {
        // Remove both books and every request for them; ownership is re-checked in the WHERE.
        $statement = $conn->prepare(
            "DELETE b, e FROM book b
             LEFT JOIN book_exchange e ON e.book_id = b.book_id
             WHERE (b.book_id = ? AND b.user_id = ?) OR (b.book_id = ? AND b.user_id = ?)"
        );
        $statement->bind_param('iiii', $request['book_id'], $userId, $request['offered_book_id'], $request['requester_id']);
        $statement->execute();
        flash('Exchange completed. Both books are no longer listed.');
    } else {
        flash('The offered book is no longer available, so this request cannot be accepted.');
    }
    redirect('userPage.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $summary = trim($_POST['summary'] ?? '');
    $age = (string) (int) ($_POST['age'] ?? 0);
    $price = (float) ($_POST['price'] ?? 0);
    $condition = $_POST['condition'] ?? '';

    if ($title === '' || $author === '' || $summary === '' || $price < 0 || !in_array($condition, $conditions, true)) {
        flash('Please fill in every field to list a book.');
    } else {
        $statement = $conn->prepare(
            "INSERT INTO book (book_title, book_author, book_age, book_price, book_summary, book_condition, upload_status, user_id)
             VALUES (?, ?, ?, ?, ?, ?, 'accomplished', ?)"
        );
        $statement->bind_param('sssdssi', $title, $author, $age, $price, $summary, $condition, $userId);
        $statement->execute();
        flash('Book uploaded and listed.');
    }
    redirect('userPage.php');
}

$statement = $conn->prepare('SELECT * FROM book WHERE user_id = ? ORDER BY book_title');
$statement->bind_param('i', $userId);
$statement->execute();
$myBooks = $statement->get_result()->fetch_all(MYSQLI_ASSOC);

$message = flash();
$pageTitle = 'Profile';
include 'header.php';
?>
<main class="main">
  <h1>Hi, <?php echo e($_SESSION['username']); ?></h1>
  <?php if ($message !== ''): ?>
    <p class="message"><?php echo e($message); ?></p>
  <?php endif; ?>

  <section class="card">
    <h2>Exchange requests</h2>
    <?php if (!$requests): ?>
      <p class="muted">No exchange requests yet.</p>
    <?php endif; ?>
    <?php foreach ($requests as $request): ?>
      <div class="list-row">
        <p>
          <?php echo e($request['requester_name']); ?> offers
          <strong><?php echo e($request['offered_title'] ?? 'an unavailable book'); ?></strong>
          for your <strong><?php echo e($request['book_title']); ?></strong>
        </p>
        <form class="row-actions" method="post">
          <input type="hidden" name="exchangeId" value="<?php echo (int) $request['exchange_id']; ?>">
          <?php if ($request['can_accept']): ?>
            <button type="submit" name="exchangeAction" value="accept">Accept</button>
          <?php else: ?>
            <span class="muted">Offer unavailable</span>
          <?php endif; ?>
          <button class="btn-danger" type="submit" name="exchangeAction" value="decline">Decline</button>
        </form>
      </div>
    <?php endforeach; ?>
  </section>

  <form class="card" method="post">
    <h2>List a book</h2>
    <div class="field">
      <label for="title">Book title</label>
      <input type="text" id="title" name="title" maxlength="255" required>
    </div>
    <div class="field">
      <label for="author">Author</label>
      <input type="text" id="author" name="author" maxlength="255" required>
    </div>
    <div class="field-row">
      <div class="field">
        <label for="age">Book age (years)</label>
        <input type="number" id="age" name="age" min="0" required>
      </div>
      <div class="field">
        <label for="price">Price (RM)</label>
        <input type="number" id="price" name="price" min="0" step="0.01" required>
      </div>
      <div class="field">
        <label for="condition">Condition</label>
        <select id="condition" name="condition" required>
          <option value="">Choose condition</option>
          <?php foreach ($conditions as $condition): ?>
            <option><?php echo $condition; ?></option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>
    <div class="field">
      <label for="summary">Summary</label>
      <textarea id="summary" name="summary" required></textarea>
    </div>
    <input type="submit" value="List book">
  </form>

  <h2>Your books</h2>
  <?php if (!$myBooks): ?>
    <p class="muted">You haven't listed any books yet.</p>
  <?php endif; ?>
  <div class="book-list">
    <?php foreach ($myBooks as $book): ?>
      <article class="card">
        <h3><?php echo e($book['book_title']); ?></h3>
        <p>Author: <?php echo e($book['book_author']); ?></p>
        <p>Age: <?php echo e($book['book_age']); ?> years</p>
        <p>Price: RM <?php echo e($book['book_price']); ?></p>
        <p>Condition: <?php echo e($book['book_condition'] ?? 'Not specified'); ?></p>
        <p><?php echo e($book['book_summary']); ?></p>
        <p><strong>Status: <?php echo e($statusLabels[$book['upload_status']] ?? $book['upload_status']); ?></strong></p>
      </article>
    <?php endforeach; ?>
  </div>
</main>
<?php include 'footer.php'; ?>
