<?php
session_start(); require_once '../includes/db.php'; $error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 $username=trim($_POST['username']??''); $password=$_POST['password']??'';
 $stmt=$pdo->prepare("SELECT id,username,password FROM admins WHERE username=?"); $stmt->execute([$username]); $admin=$stmt->fetch();
 if ($admin && password_verify($password,$admin['password'])) { session_regenerate_id(true); $_SESSION['admin_id']=$admin['id']; $_SESSION['admin_name']=$admin['username']; header('Location: dashboard.php'); exit; }
 $error='Incorrect username or password.';
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Login</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-body"><div class="form-card login-card"><a class="brand" href="../index.php">Event<span>Hub</span></a><h1>Admin login</h1><p class="muted">Sign in to manage your college events.</p><?php if($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?><form method="post"><label>Username<input name="username" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-primary" type="submit">Sign in</button></form><p><a href="../index.php">← Back to website</a></p></div></body></html>