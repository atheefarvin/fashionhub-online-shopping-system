<?php
require "config/database.php";
unset($_SESSION["user"]);
header("Location: index.php"); exit;
?>