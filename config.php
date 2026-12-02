<?php
session_start();

// Every database error throws, so pages need no per-query error checks.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

try {
    $conn = new mysqli('localhost', 'root', '', 'book_exchange_system');
} catch (mysqli_sql_exception $error) {
    die('Database connection failed: ' . $error->getMessage());
}
$conn->set_charset('utf8mb4');

// Escape a value for HTML output.
function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function currentUserId(): int
{
    return (int) ($_SESSION['userId'] ?? 0);
}

function requireLogin(): int
{
    if (currentUserId() === 0) {
        header('Location: login.php');
        exit;
    }
    return currentUserId();
}

// One-time message shown on the next page load (after a redirect).
function flash(?string $message = null): string
{
    if ($message !== null) {
        $_SESSION['flash'] = $message;
        return $message;
    }
    $message = $_SESSION['flash'] ?? '';
    unset($_SESSION['flash']);
    return $message;
}

function redirect(string $location): void
{
    header('Location: ' . $location);
    exit;
}
