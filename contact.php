<?php
require_once 'includes/db.php';
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? ''); $email = trim($_POST['email'] ?? ''); $body = trim($_POST['message'] ?? '');
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $body === '') $message = 'Please enter a valid name, email and message.';
    else {
        $stmt = $pdo->prepare("INSERT INTO messages (name,email,message) VALUES (?,?,?)");
        $stmt->execute([$name,$email,$body]); $message = 'Your message has been sent successfully.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Contact | College Event Hub</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php include 'includes/header.php'; ?>
<section class="page-hero"><span class="eyebrow">WE'RE HERE TO HELP</span><h1>Contact Us</h1><p>Send us a message and we'll get back to you.</p></section>
<section class="section narrow"><div class="form-card"><h2>Send a message</h2><?php if ($message): ?><div class="alert"><?= htmlspecialchars($message) ?></div><?php endif; ?>
<form method="post"><label>Your name<input name="name" required maxlength="100"></label><label>Email address<input type="email" name="email" required maxlength="150"></label><label>Message<textarea name="message" rows="5" required maxlength="2000"></textarea></label><button class="btn btn-primary" type="submit">Send message <i class="fa-solid fa-paper-plane"></i></button></form></div></section>
<?php include 'includes/footer.php'; ?></body></html>