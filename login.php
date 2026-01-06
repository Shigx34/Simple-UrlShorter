<?php
require "../config/database.php";
session_start();

if ($_POST) {
 $stmt = $pdo->prepare("SELECT * FROM users WHERE username=?");
 $stmt->execute([$_POST['user']]);
 $u = $stmt->fetch();

if ($u && password_verify($_POST['pass'],$u['password'])) {
 $_SESSION['admin']=true;
 header("Location: /admin/dashboard.php"); exit;
}}
?>
<form method="POST">
<input name="user" placeholder="Admin">
<input name="pass" type="password">
<button>Login</button>
</form>
