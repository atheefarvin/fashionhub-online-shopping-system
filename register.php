<?php
require "config/database.php";
$error="";
if ($_SERVER["REQUEST_METHOD"]==="POST") {
 $name=trim($_POST["name"]??""); $email=filter_var($_POST["email"]??"", FILTER_VALIDATE_EMAIL); $password=$_POST["password"]??"";
 if (!$name || !$email || strlen($password)<6) $error="Enter a name, valid email and password (at least 6 characters).";
 else {
  $stmt=$pdo->prepare("SELECT id FROM users WHERE email=?"); $stmt->execute([$email]);
  if ($stmt->fetch()) $error="This email is already registered.";
  else { $stmt=$pdo->prepare("INSERT INTO users(name,email,password) VALUES(?,?,?)"); $stmt->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]); $_SESSION["user"]=["id"=>$pdo->lastInsertId(),"name"=>$name,"email"=>$email]; header("Location: index.php"); exit; }
 }
}
$pageTitle="Register"; include "partials/header.php";
?>
<section class="auth-wrap"><form class="auth-card" method="post"><p class="eyebrow">JOIN FASHIONHUB</p><h1>Create account</h1>
<?php if($error): ?><p class="alert"><?= htmlspecialchars($error) ?></p><?php endif; ?>
<label>Full name<input name="name" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="6" required></label><button class="btn btn-dark full">Create account</button><p>Already registered? <a href="login.php">Login</a></p></form></section>
<?php include "partials/footer.php"; ?>