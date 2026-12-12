<?php
require_once 'includes/db.php';
$events = $pdo->query("SELECT id,title FROM events ORDER BY title")->fetchAll();
$selected = (int)($_GET['event'] ?? 0); $notice = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name=trim($_POST['name']??''); $email=trim($_POST['email']??''); $phone=trim($_POST['phone']??''); $event=(int)($_POST['event_id']??0);
    $check=$pdo->prepare("SELECT id FROM events WHERE id=?"); $check->execute([$event]);
    if ($name==='' || !filter_var($email,FILTER_VALIDATE_EMAIL) || !$check->fetch()) $notice='Please complete all required fields and select a valid event.';
    else {
        try { $stmt=$pdo->prepare("INSERT INTO registrations (name,email,phone,event_id) VALUES (?,?,?,?)"); $stmt->execute([$name,$email,$phone,$event]); $notice='Registration successful! Thank you for joining us.'; }
        catch (PDOException $e) { $notice='This email is already registered for that event.'; }
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Register | College Event Hub</title><link rel="stylesheet" href="assets/css/style.css"></head><body>
<?php include 'includes/header.php'; ?>
<section class="page-hero"><span class="eyebrow">SAVE YOUR SPOT</span><h1>Event Registration</h1><p>Fill in your details to participate.</p></section>
<section class="section narrow"><div class="form-card"><h2>Student details</h2><?php if ($notice): ?><div class="alert"><?= htmlspecialchars($notice) ?></div><?php endif; ?>
<form method="post"><label>Full name<input name="name" required maxlength="100"></label><label>Email address<input type="email" name="email" required maxlength="150"></label><label>Phone number <span class="muted">(optional)</span><input name="phone" maxlength="30"></label><label>Select event<select name="event_id" required><option value="">Choose an event</option><?php foreach($events as $e): ?><option value="<?= (int)$e['id'] ?>" <?= $selected===(int)$e['id']?'selected':'' ?>><?= htmlspecialchars($e['title']) ?></option><?php endforeach; ?></select></label><button class="btn btn-primary" type="submit">Complete registration <i class="fa-solid fa-arrow-right"></i></button></form></div></section>
<?php include 'includes/footer.php'; ?></body></html>