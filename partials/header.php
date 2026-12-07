<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$cartCount = array_sum($_SESSION["cart"] ?? []);
$basePath = (strpos($_SERVER["PHP_SELF"], "/admin/") !== false) ? "../" : "";
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($pageTitle ?? "FashionHub") ?> | FashionHub</title>
<link rel="stylesheet" href="<?= $basePath ?>css/style.css">
</head>
<body>
<header class="site-header">
  <a class="logo" href="<?= $basePath ?>index.php">FASHION<span>HUB.</span></a>
  <button class="menu-toggle" id="menuToggle" aria-label="Open menu">☰</button>
  <nav id="mainNav">
    <a href="<?= $basePath ?>index.php">Home</a><a href="<?= $basePath ?>products.php?category=Women">Women</a>
    <a href="<?= $basePath ?>products.php?category=Men">Men</a><a href="<?= $basePath ?>products.php?category=Shoes">Shoes</a>
    <a href="<?= $basePath ?>products.php?category=Bags">Bags</a>
    <a href="<?= $basePath ?>cart.php">Cart (<?= (int)$cartCount ?>)</a>
    <?php if (!empty($_SESSION["user"])): ?>
      <a href="<?= $basePath ?>orders.php">My Orders</a><a href="<?= $basePath ?>logout.php">Logout</a>
    <?php else: ?><a href="<?= $basePath ?>login.php">Login</a><?php endif; ?>
  </nav>
</header>
<main>
