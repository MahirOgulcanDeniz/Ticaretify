# Ticaretify - Full-Stack E-Commerce Platform

Ticaretify is a dynamic, secure, and fully responsive full-stack e-commerce web application developed as a comprehensive graduation project. The platform manages end-to-end e-commerce operations—covering user authentication, dynamic product discovery, session-backed cart architectures, automated relational checkout workflows, and personalized wishlists.

---

## Key Features

*   **Secure Authentication & Session Management:** Built-in registration, login, and secure logout flows utilizing native **PHP Sessions**. Passwords are hashed with **Bcrypt** (`password_hash` / `password_verify`), backed by data validation for character limits and password matching.
*   **SQL Injection Protection:** Engineered backend data-fetching architecture using **PDO Prepared Statements** (`$conn->prepare`) and parameter binding.
*   **XSS Protection:** User input and database values are escaped with `htmlspecialchars` through a shared `e()` helper before they are printed.
*   **Dynamic Shopping Cart Engine:** Developed a comprehensive multi-dimensional session cart (`$_SESSION['cart']`) that supports real-time quantity modifications, automated input tracking, validation against duplicate additions, and programmatic total calculations (`calculateTotalCart()`).
*   **Relational Checkout & Order Architecture:** Orders are saved inside a database transaction with prices read from the database, and the payment itself is simulated. Processes checkouts by automatically mapping generated master IDs to granular parent-child relational item tables (`orders` and `order_items`). Order and payment pages read from a multi-table **JOIN** across `orders`, `order_items` and `products`.
*   **Personalized Wishlist (Favorites List):** Logged-in users can dynamically curate an interactive wishlist. Features optimized SQL **JOIN** queries to securely cross-reference user records with product attributes.
*   **Smart Product Discovery:** Includes automated item suggestions on product landing pages, utilizing random query retrieval algorithms (`ORDER BY RAND()`) restricted to matching item categories.
*   **Interactive UI/UX & Responsive Layout:** Crafted a pixel-perfect, completely fluid user experience leveraging **Bootstrap 5**, custom **CSS Grid/Flexbox**, and native **JavaScript DOM manipulation** for client-side interactivity (such as interactive product media galleries).

---

## Tech Stack

*   **Backend:** PHP 8 (Procedural, PDO Prepared Statements)
*   **Database:** MySQL / MariaDB (Relational schema with foreign keys)
*   **Frontend:** HTML5, CSS3, JavaScript (ES6+), Bootstrap 5 framework
*   **Server Environment:** Apache configuration compatible

---

## Key Database Architecture

The system relies on a relational schema structured within a central database (`php_project`), managing mappings across these primary tables:
*   `users`: Stores credentials, identity records, and profile details.
*   `products`: Holds product details, category definitions, pricing, and distinct image file references.
*   `orders` & `order_items`: Maps user invoice references to detailed breakdown item lists.
*   `favorites`: Intermediary relationship mapping connecting users directly to favorited product IDs.
*   `feedback`: Processes structural site messages and automated user inquiries securely from frontend submission forms.

---

## Installation & Local Setup

To deploy and run this repository locally, follow these steps:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/MahirOgulcanDeniz/Ticaretify.git
   cd Ticaretify
   ```
2. **Create the database:** import `database/schema.sql` in phpMyAdmin. It creates `php_project` with all tables and sample products. If you already have the old database, back it up and run `database/migration.sql` once instead.
3. **Check the connection:** the defaults in `server/connection.php` are `localhost`, user `root`, empty password.
4. **Start the server** from the project folder and open http://localhost:8000:
   ```bash
   php -S localhost:8000
   ```
