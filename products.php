<?php
require "config/database.php"; require "data/ProductRepository.php";
$repo = new ProductRepository($pdo);
$category = trim($_GET["category"] ?? "");
$search = trim($_GET["q"] ?? "");
$products = $repo->all($category, $search);
$pageTitle = "Shop";
include "partials/header.php";
?>
<section class="page-banner"><p class="eyebrow">FASHIONHUB COLLECTION</p><h1><?= htmlspecialchars($category ?: "All Products") ?></h1><p>Find pieces that feel like you.</p></section>
<section class="section">
<form class="search-form" method="get">
  <?php if ($category): ?><input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
  <input name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search clothes, shoes, bags...">
  <button class="btn btn-dark">Search</button>
  <a class="text-link" href="products.php">Clear</a>
</form>
<?php if (!$products): ?><p class="empty">No products found. Try another search.</p><?php endif; ?>
<div class="product-grid">
<?php foreach ($products as $p): ?>
<article class="product-card">
 <a href="product.php?id=<?= (int)$p["id"] ?>"><img src="<?= htmlspecialchars($p["image"]) ?>" alt="<?= htmlspecialchars($p["name"]) ?>" onerror="this.src='https://placehold.co/600x750?text=FashionHub'"></a>
 <div class="product-info"><div><small><?= htmlspecialchars($p["category"]) ?></small><h3><?= htmlspecialchars($p["name"]) ?></h3></div><strong>LKR <?= number_format((float)$p["price"], 2) ?></strong></div>
 <a class="small-link" href="product.php?id=<?= (int)$p["id"] ?>">View product →</a>
</article>
<?php endforeach; ?>
</div></section>
<?php include "partials/footer.php"; ?>