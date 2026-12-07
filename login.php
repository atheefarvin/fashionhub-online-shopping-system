<?php
require "config/database.php"; $error="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
 $stmt=$pdo->prepare("SELECT * FROM users WHERE email=?"); $stmt->execute([trim($_POST["email"]??"")]); $user=$stmt->fetch();
 if ($user && password_verify($_POST["password"]??"", $user["password"])) {
  $_SESSION["user"]=["id"=>$user["id"],"name"=>$user["name"],"email"=>$user["email"],"is_admin"=>$user["is_admin"]];
  header("Location: index.php"); exit;
 } else $error="Incorrect email or password.";
}
$pageTitle="Login"; include "partials/header.php";
?>
<section class="auth-wrap"><form class="auth-card" method="post"><p class="eyebrow">WELCOME BACK</p><h1>Login</h1>
<?php if($error): ?><p class="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-dark full">Login</button><p>New here? <a href="register.php">Create account</a></p></form></section>
<?php include "partials/footer.php"; ?>