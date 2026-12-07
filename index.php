<?php
require "config/database.php";
require "data/ProductRepository.php";
$repo = new ProductRepository($pdo);
$products = array_slice($repo->all(), 0, 8);
$pageTitle = "Home";
include "partials/header.php";
?>
<section class="hero">
  <div class="hero-copy">
    <p class="eyebrow">NEW SEASON • NEW YOU</p>
    <h1>Find your<br><em>own style.</em></h1>
    <p>Discover clothing, shoes and accessories made for your everyday moments.</p>
    <a class="btn btn-dark" href="products.php">Shop collection <span>→</span></a>
  </div>
  <div class="hero-image" role="img" aria-label="Fashion editorial"></div>
  <div class="hero-tag">STYLE / 2026</div>
</section>
<section class="section">
  <div class="section-heading"><div><p class="eyebrow">CURATED FOR YOU</p><h2>Shop by category</h2></div></div>
  <div class="category-grid">
    <a class="category-card women" href="products.php?category=Women"><span>01 / WOMEN</span><b>Explore Women →</b></a>
    <a class="category-card men" href="products.php?category=Men"><span>02 / MEN</span><b>Explore Men →</b></a>
    <a class="category-card shoes" href="products.php?category=Shoes"><span>03 / SHOES</span><b>Step out →</b></a>
    <a class="category-card bags" href="products.php?category=Bags"><span>04 / BAGS</span><b>Carry style →</b></a>
  </div>
</section>
<section class="section">
  <div class="section-heading"><div><p class="eyebrow">THE LATEST EDIT</p><h2>Featured products</h2></div><a class="text-link" href="products.php">View all products →</a></div>
  <div class="product-grid">
  <?php foreach ($products as $p): ?>
    <article class="product-card">
      <a href="product.php?id=<?= (int)$p["id"] ?>"><img src="<?= htmlspecialchars($p["image"]) ?>" alt="<?= htmlspecialchars($p["name"]) ?>" onerror="this.src='https://placehold.co/600x750?text=FashionHub'"></a>
      <div class="product-info"><div><small><?= htmlspecialchars($p["category"]) ?></small><h3><?= htmlspecialchars($p["name"]) ?></h3></div><strong>LKR <?= number_format((float)$p["price"], 2) ?></strong></div>
      <a class="small-link" href="product.php?id=<?= (int)$p["id"] ?>">View product →</a>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php include "partials/footer.php"; ?>