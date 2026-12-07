<?php
require "config/database.php"; require "data/ProductRepository.php";
$repo = new ProductRepository($pdo);
$product = $repo->find((int)($_GET["id"] ?? 0));
$pageTitle = $product["name"] ?? "Product";
include "partials/header.php";
?>
<section class="section">
<?php if (!$product): ?><p class="empty">Product not found. <a href="products.php">Go shopping</a></p>
<?php else: ?>
<div class="detail-grid">
 <img class="detail-image" src="<?= htmlspecialchars($product["image"]) ?>" alt="<?= htmlspecialchars($product["name"]) ?>" onerror="this.src='https://placehold.co/700x850?text=FashionHub'">
 <div class="detail-copy"><p class="eyebrow"><?= htmlspecialchars($product["category"]) ?></p><h1><?= htmlspecialchars($product["name"]) ?></h1>
 <h2 class="price">LKR <?= number_format((float)$product["price"], 2) ?></h2>
 <p><?= nl2br(htmlspecialchars($product["description"])) ?></p><p class="stock"><?= (int)$product["stock"] ?> items available</p>
 <form action="cart.php" method="post" class="buy-form">
  <input type="hidden" name="product_id" value="<?= (int)$product["id"] ?>">
  <label>Quantity <input type="number" name="quantity" value="1" min="1" max="<?= max(1,(int)$product["stock"]) ?>"></label>
  <button class="btn btn-dark" type="submit" name="add_to_cart">Add to cart</button>
 </form>
 </div>
</div>
<?php endif; ?>
</section>
<?php include "partials/footer.php"; ?>