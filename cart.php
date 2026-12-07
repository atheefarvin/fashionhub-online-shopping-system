<?php
require "config/database.php"; require "data/ProductRepository.php";
$repo = new ProductRepository($pdo);
if (isset($_POST["add_to_cart"])) {
    $id = (int)$_POST["product_id"]; $qty = max(1, (int)($_POST["quantity"] ?? 1));
    $product = $repo->find($id);
    if ($product && $product["stock"] >= $qty) $_SESSION["cart"][$id] = min((int)$product["stock"], ($_SESSION["cart"][$id] ?? 0) + $qty);
    header("Location: cart.php"); exit;
}
if (isset($_GET["remove"])) { unset($_SESSION["cart"][(int)$_GET["remove"]]); header("Location: cart.php"); exit; }
if (isset($_POST["update_cart"])) {
    foreach ($_POST["qty"] ?? [] as $id => $qty) {
        $p = $repo->find((int)$id); $qty = max(0, (int)$qty);
        if (!$p || $qty === 0) unset($_SESSION["cart"][$id]);
        else $_SESSION["cart"][$id] = min($qty, (int)$p["stock"]);
    }
    header("Location: cart.php"); exit;
}
$items=[]; $total=0;
foreach ($_SESSION["cart"] ?? [] as $id=>$qty) {
    $p=$repo->find((int)$id);
    if ($p) { $p["quantity"]=$qty; $p["subtotal"]=$qty*$p["price"]; $total += $p["subtotal"]; $items[]=$p; }
}
$pageTitle="Shopping Cart"; include "partials/header.php";
?>
<section class="section narrow"><p class="eyebrow">YOUR SELECTION</p><h1>Shopping cart</h1>
<?php if (!$items): ?><p class="empty">Your cart is empty. <a href="products.php">Explore the collection →</a></p>
<?php else: ?>
<form method="post"><div class="cart-list">
<?php foreach($items as $p): ?><div class="cart-row">
<img src="<?= htmlspecialchars($p["image"]) ?>" alt="">
<div class="cart-product"><b><?= htmlspecialchars($p["name"]) ?></b><small><?= htmlspecialchars($p["category"]) ?></small><a href="cart.php?remove=<?= (int)$p["id"] ?>">Remove</a></div>
<label>Qty <input type="number" name="qty[<?= (int)$p["id"] ?>]" min="0" max="<?= (int)$p["stock"] ?>" value="<?= (int)$p["quantity"] ?>"></label>
<strong>LKR <?= number_format((float)$p["subtotal"],2) ?></strong>
</div><?php endforeach; ?></div>
<div class="cart-total"><button class="btn btn-outline" name="update_cart">Update cart</button><h2>Total: LKR <?= number_format((float)$total,2) ?></h2><a class="btn btn-dark" href="checkout.php">Proceed to checkout →</a></div>
</form><?php endif; ?></section>
<?php include "partials/footer.php"; ?>