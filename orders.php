<?php
require "config/database.php";
if(empty($_SESSION["user"])){header("Location: login.php");exit;}
$stmt=$pdo->prepare("SELECT * FROM orders WHERE user_id=? ORDER BY id DESC");$stmt->execute([$_SESSION["user"]["id"]]);$orders=$stmt->fetchAll();
$pageTitle="My Orders";include "partials/header.php";
?>
<section class="section narrow"><p class="eyebrow">YOUR FASHIONHUB ACCOUNT</p><h1>My orders</h1>
<?php if(!$orders): ?><p class="empty">You have not placed any orders yet.</p><?php endif; ?>
<?php foreach($orders as $o): ?><article class="order-card"><div><b>Order #<?= (int)$o["id"] ?></b><small><?= htmlspecialchars($o["created_at"]) ?></small></div><strong>LKR <?= number_format((float)$o["total"],2) ?></strong><p><?= htmlspecialchars($o["payment_note"]) ?></p><small>Status: <?= htmlspecialchars($o["status"]) ?></small></article><?php endforeach; ?>
</section><?php include "partials/footer.php"; ?>