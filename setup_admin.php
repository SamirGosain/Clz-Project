<?php
require_once 'includes/db.php';
$message='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 if (strlen($username)<3 || strlen($password)<10) $message='Use a username with at least 3 characters and a password with at least 10 characters.';
 else {
  $hash=password_hash($password,PASSWORD_DEFAULT);
  $stmt=$pdo->prepare("INSERT INTO admins (username,password) VALUES (?,?)");
  try { $stmt->execute([$username,$hash]); $message='Admin account created. Delete setup_admin.php now, then sign in at /admin/login.php.'; }
  catch(PDOException $e) { $message='Could not create account. The username may already exist.'; }
 }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Create Admin</title><link rel="stylesheet" href="assets/css/style.css"></head><body class="admin-body"><div class="form-card login-card"><h1>Create admin account</h1><?php if($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?><form method="post"><label>Username<input name="username" required minlength="3"></label><label>Password (10+ characters)<input type="password" name="password" required minlength="10"></label><button class="btn btn-primary">Create account</button></form></div></body></html>