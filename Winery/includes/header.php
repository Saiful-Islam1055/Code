<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Winery – The best drinks in the town</title>
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <!-- cache-bust the CSS -->
  <link rel="stylesheet" href="css/styles.css?v=10">
  <script src="js/app.js" defer></script>

  <!-- Fallback inline CSS to guarantee left/right layout right now -->
  <style>
    header {
      background:#7a0b2e; color:#fff; padding:12px 18px;
      display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap;
    }
    .brand{display:flex;align-items:center;gap:10px}
    .slogan{font-size:12px;color:#f0d9df;margin-top:2px}
    nav{display:flex;gap:12px;flex-wrap:wrap}
    nav a{color:#fff;text-decoration:none;padding:6px 10px;border-radius:5px}
    nav a:hover{background:#a83750}
    @media (max-width:720px){ header{flex-direction:column;text-align:center} nav{justify-content:center} }
  </style>
</head>
<body>

<header>
  <div class="brand">
    <h1 style="margin:0">🍷 Winery</h1>
    <p class="slogan" style="margin:0">The best drinks in the town.</p>
  </div>

  <nav>
    <a href="index.php">Home</a>
    <a href="products.php">Products</a>
    <a href="blog.php">Blog</a>
    <a href="contact.php">Contact</a>
    <a href="sitemap.php">Sitemap</a>
    <a href="cart.php">Cart</a>
    <?php if (!empty($_SESSION['user'])): ?>
      <a href="logout.php">Logout</a>
    <?php else: ?>
      <a href="login.php">Login</a>
      <a href="register.php">Register</a>
    <?php endif; ?>
  </nav>
</header>

<main>
