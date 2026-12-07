<?php
require "../config/database.php";
if(empty($_SESSION["user"]) || empty($_SESSION["user"]["is_admin"])){http_response_code(403);exit("Admin access only. Login with the demo admin account.");}
require "../data/ProductRepository.php";$repo=new ProductRepository($pdo);$message="";
if(isset($_POST["add"])){ $repo->create(["name"=>trim($_POST["name"]),"category"=>$_POST["category"],"price"=>(float)$_POST["price"],"image"=>trim($_POST["image"]),"description"=>trim($_POST["description"]),"stock"=>(int)$_POST["stock"]]);$message="Product added."; }
if(isset($_GET["delete"])){ $repo->delete((int)$_GET["delete"]);header("Location: index.php");exit; }
$products=$repo->all();$pageTitle="Admin";include "../partials/header.php";
?>
<section class="section narrow"><p class="eyebrow">STORE MANAGEMENT</p><h1>Admin dashboard</h1>
<?php if($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><?php endif; ?>
<form class="auth-card" method="post"><h2>Add product</h2><label>Product name<input name="name" required></label><label>Category<select name="category"><option>Women</option><option>Men</option><option>Shoes</option><option>Bags</option><option>Accessories</option></select></label><label>Price (LKR)<input type="number" name="price" min="0" step=".01" required></label><label>Image URL<input name="image" placeholder="https://..."></label><label>Description<textarea name="description"></textarea></label><label>Stock<input type="number" name="stock" min="0" value="10"></label><button class="btn btn-dark" name="add">Add product</button></form>
<h2 class="subheading">Products</h2><?php foreach($products as $p): ?><div class="admin-row"><span><?= htmlspecialchars($p["name"]) ?> — LKR <?= number_format((float)$p["price"],2) ?></span><a href="?delete=<?= (int)$p["id"] ?>" onclick="return confirm('Delete this product?')">Delete</a></div><?php endforeach; ?>
</section><?php include "../partials/footer.php"; ?>