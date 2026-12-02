# Best Books Catalogue — Library Exchange System

A small PHP + MySQL web app where people list their second-hand books, browse other people's books, buy them, or swap one of their own books for one they want.

![Home page in dark mode](screenshots/home.png)

## Contents

- [Features](#features)
- [Getting started](#getting-started)
- [User guide](#user-guide)
- [Troubleshooting](#troubleshooting)
- [Project structure](#project-structure)
- [Known limitations](#known-limitations)

## Features

- **Accounts:** register, log in and log out. Passwords are stored as secure hashes.
- **List books:** add a book with its title, author, age, price, condition and summary. It appears in the catalogue straight away.
- **Browse:** search by title and/or author and sort by title, age, condition or price, all in one bar.
- **Swap books:** offer one of your own listed books in exchange for someone else's. The owner accepts or declines.
- **Buy books:** add books to a cart and purchase them. Purchased books leave the catalogue.
- **Dark and light mode:** the site opens in dark mode. The sun/moon button in the top bar switches themes, and your browser remembers the choice.
- **Works on phones:** the layout adapts to small screens, and the menu scrolls sideways.

## Getting started

### What you need

- [WampServer](https://www.wampserver.com/) (Windows), or any setup with **PHP 8+** (with the `mysqli` extension) and **MySQL 5.7+ / MariaDB**.
- A web browser.

### 1. Create the database

1. Start WampServer and wait until its tray icon turns green.
2. Open **phpMyAdmin** (http://localhost/phpmyadmin) and log in. The default user is `root` with an empty password.
3. Open the **Import** tab, choose `database.sql` from this folder, and click **Go**.
   This creates the `book_exchange_system` database with three tables: `user`, `book` and `book_exchange`.

> **Already have the database from an older version?** Don't import `database.sql` again. Import `database_migration_offered_book.sql` once instead. It adds the column that remembers which book was offered in an exchange, and keeps your existing accounts and books. Old accounts with plain-text passwords keep working: each password is converted to a secure hash the next time that person logs in.

### 2. Check the database settings

Open `config.php`. The defaults match a fresh WampServer install:

```php
$conn = new mysqli('localhost', 'root', '', 'book_exchange_system');
//                 host         user    password  database
```

Change these if your MySQL user, password or host is different.

### 3. Start the site

Pick **one** of the two options below.

**Option A — WampServer (Apache):** copy the `library-system` folder into `C:\wamp64\www\`, then open http://localhost/library-system/.

**Option B — PHP's built-in server:** keep the folder where it is, make sure MySQL is running, and run this from inside the folder:

```bash
php -S localhost:8000
```

Then open http://localhost:8000/. With WampServer, `php` is at `C:\wamp64\bin\php\php<version>\php.exe`.

## User guide

The top bar is on every page, and the tab you're on is underlined in blue. Click the book logo to return to the home page.

- **Logged out:** the tabs are **Home**, **Books**, **Login** and **Register**.
- **Logged in:** the tabs are **Home**, **Books**, **Profile**, **Cart** and **Log out**.

### 1. Create an account

1. Click **Register**.
2. Choose a username and a password, then click **Register**.
3. You're logged in automatically and taken to your **Profile** page.

Usernames must be unique. If yours is taken, you'll see *"That username is already registered."*

### 2. Log in and log out

- **Log in:** click **Login**, enter your username and password, and click **Login**. You're taken to the home page.
- **Log out:** click **Log out** in the top bar.

**Profile** and **Cart** need you to be logged in. If you open them while logged out, you're sent to the login page.

> Your cart only lasts while you're logged in. Logging out empties it.

### 3. List a book

1. Open **Profile**.
2. Fill in the **List a book** form:

   | Field | What to enter |
   |---|---|
   | Book title | The book's title |
   | Author | The author's name |
   | Book age (years) | How many years old your copy is, e.g. `3` |
   | Price (RM) | The asking price, e.g. `25` or `12.50` |
   | Condition | **Excellent**, **Good** or **Poor** |
   | Summary | A short description of the book |

3. Click **List book**. You'll see *"Book uploaded and listed."*

The book appears in the **Books** catalogue right away. It also shows under **Your books** on your Profile page, with its status: **Listed** or **Sold**.

### 4. Browse, search and sort

Open **Books** to see every available book as a card. Each card shows the title, author, uploader, age, condition and price.

Use the bar at the top of the page:

- **Title / Author:** type part of a title and/or an author's name. Matches are partial and not case-sensitive, so `pott` finds *Harry Potter*. Leave a box empty to ignore it.
- **Sort:** choose **Title**, **Book age**, **Condition** or **Price**. Books are listed from lowest to highest.
- Click **Search** to apply both. Search and sort work together, and the address bar keeps your choices, so you can bookmark or share the results.

Click any card to open its **details page**, which shows the summary and all details.

### 5. Request a book swap

To swap, you need **at least one book of your own listed** in the catalogue. That's the book you offer in return.

1. Open the book you want from **Books**.
2. Under **Choose one of your books to offer**, pick one of your listed books.
3. Click **Request exchange**. You'll see *"Exchange request sent."*

You can only have one request per book. When you revisit the book it shows *"Exchange request is pending."* Your own books show *"This is your book."* instead of swap and cart buttons.

### 6. Answer swap requests for your books

Open **Profile**. The **Exchange requests** box lists each request, for example: *alice offers **The Hobbit** for your **Dune***. Each request has two buttons:

- **Accept:** the swap is done. **Both books are removed** from the catalogue, along with any other requests for them. Arrange the hand-over with the other person yourselves.
- **Decline:** the request is deleted and your book stays listed.

If the offered book was sold or swapped in the meantime, the request shows **Offer unavailable**, and you can only decline it.

### 7. Buy books

1. On a book's details page, click **Add to cart**. The button changes to **In your cart**.
2. Open **Cart** to see your selected books and the total price.
   - Click **Remove** to take a book out.
   - If a book was sold to someone else while it was in your cart, it shows *"This book is no longer available."* Remove it.
3. Click **Purchase**. A receipt lists what you bought and the **Total paid** in RM.

Purchased books are marked as sold, removed from the catalogue, and any swap requests involving them are cleared.

> No real payment happens. **Purchase** only records the sale in the app.

### 8. Switch between dark and light mode

Click the round **sun / moon** button at the right of the top bar. Your choice is saved in this browser and applies on every page.

## Troubleshooting

| Problem | Fix |
|---|---|
| `Database connection failed` | MySQL isn't running, or the settings in `config.php` are wrong. Start WampServer and wait for the green icon, then check the user, password and database name. |
| `Unknown database 'book_exchange_system'` | Import `database.sql` (see [step 1](#1-create-the-database)). |
| `Unknown column 'offered_book_id'` | Your database is from an older version. Import `database_migration_offered_book.sql` once. |
| WampServer icon stays orange | Another program is using port 80 (Apache) or 3306 (MySQL). Close it, or change the port in WampServer. |
| The catalogue says *"No books found."* | No books match your search, or none are listed yet. Clear the search boxes, or register and list a book from **Profile**. |
| The page looks unstyled | Do a hard refresh (Ctrl + F5) to reload the stylesheet. |

## Project structure

| File | Purpose |
|---|---|
| `config.php` | Starts the session, connects to the database, and defines small helpers: `e()` escapes text for HTML, `requireLogin()`, `flash()` for one-time messages, `redirect()` |
| `header.php`, `footer.php` | Page head, top bar (logo, menu, theme button) and footer, shared by every page |
| `index.php` | Home page |
| `register.php`, `login.php`, `logout.php` | Accounts |
| `userPage.php` | Profile: list books, see your books, answer swap requests |
| `itemListPage.php` | Catalogue with search and sort |
| `itemDetailPage.php` | Book details, swap requests, add to cart |
| `productCartPage.php` | Cart and purchase |
| `styles.css` | All styles. The colour variables at the top set the dark theme (`:root`) and the light theme (`:root[data-theme="light"]`). |
| `database.sql` | Creates the database and tables |
| `database_migration_offered_book.sql` | One-time upgrade for older databases |

## Known limitations

This is a learning project meant to run on your own computer. Before putting it on the public internet, you would also want:

- **CSRF protection:** a hidden token in each form, so another website can't submit forms on a logged-in user's behalf.
- **Transactions:** the tables use the MyISAM engine, which has no transactions. If the server crashes in the middle of a purchase, some books in the cart may be marked sold while others aren't.
- **Login rate limiting:** nothing slows down repeated password guesses.
