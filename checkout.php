<?php
require "config/database.php"; require "data/ProductRepository.php"; require "business/PaymentFactory.php";
if (empty($_SESSION["user"])) { header("Location: login.php"); exit; }
$repo=new ProductRepository($pdo); $items=[]; $total=0;
foreach($_SESSION["cart"]??[] as $id=>$qty) { $p=$repo->find((int)$id); if($p){$p["quantity"]=$qty;$total += $p["price"]*$qty;$items[]=$p;} }
$error=""; $message="";
if ($_SERVER["REQUEST_METHOD"]==="POST" && $items) {
 $address=trim($_POST["address"]??""); $method=$_POST["payment_method"]??"cod";
 if (!$address) $error="Please enter your delivery address.";
 else {
  foreach($items as $p) if($p["stock"] < $p["quantity"]) $error="Insufficient stock for ".$p["name"];
  if (!$error) {
   $payment=PaymentFactory::create($method);
   try {
    $pdo->beginTransaction();
    $stmt=$pdo->prepare("INSERT INTO orders(user_id,total,address,payment_method,payment_note) VALUES(?,?,?,?,?)");
    $note=$payment->pay((float)$total);
    $stmt->execute([$_SESSION["user"]["id"],$total,$address,$method,$note]); $orderId=(int)$pdo->lastInsertId();
    $line=$pdo->prepare("INSERT INTO order_items(order_id,product_id,quantity,unit_price) VALUES(?,?,?,?)");
    $stock=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=?");
    foreach($items as $p){$line->execute([$orderId,$p["id"],$p["quantity"],$p["price"]]);$stock->execute([$p["quantity"],$p["id"]]);}
    $pdo->commit(); $_SESSION["cart"]= []; $message="Order #".$orderId." placed successfully. ".$note;
    $items=[];
   } catch(Throwable $e){$pdo->rollBack();$error="Could not place order. Please try again.";}
  }
 }
}
$pageTitle="Checkout"; include "partials/header.php";
?>
<section class="section narrow"><p class="eyebrow">ALMOST YOURS</p><h1>Checkout</h1>
<?php if($error): ?><p class="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<?php if($message): ?><p class="success"><?= htmlspecialchars($message) ?></p><a class="btn btn-dark" href="orders.php">View my orders</a>
<?php elseif(!$items): ?><p class="empty">Your cart is empty. <a href="products.php">Shop now</a></p>
<?php else: ?><form class="auth-card checkout-card" method="post"><label>Delivery address<textarea name="address" required rows="3"></textarea></label><label>Payment method<select name="payment_method"><option value="cod">Cash on Delivery</option><option value="card">Card Payment (Demo)</option></select></label><h2>Total: LKR <?= number_format((float)$total,2) ?></h2><button class="btn btn-dark full">Place order</button><small>Card option is a demonstration only; no real payment is processed.</small></form><?php endif; ?>
</section><?php include "partials/footer.php"; ?>