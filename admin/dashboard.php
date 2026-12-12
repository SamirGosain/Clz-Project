<?php
require_once 'auth.php'; require_once '../includes/db.php';
if ($_SERVER['REQUEST_METHOD']==='POST') {
 if (isset($_POST['add_event'])) {
  $title=trim($_POST['title']??''); $description=trim($_POST['description']??''); $date=$_POST['event_date']?:null;
  if ($title!=='' && $description!=='') { $s=$pdo->prepare("INSERT INTO events (title,description,event_date,icon) VALUES (?,?,?,'fa-calendar-check')"); $s->execute([$title,$description,$date]); }
 }
 if (isset($_POST['delete_event'])) { $s=$pdo->prepare("DELETE FROM events WHERE id=?"); $s->execute([(int)$_POST['delete_event']]); }
 if (isset($_POST['delete_registration'])) { $s=$pdo->prepare("DELETE FROM registrations WHERE id=?"); $s->execute([(int)$_POST['delete_registration']]); }
 if (isset($_POST['delete_message'])) { $s=$pdo->prepare("DELETE FROM messages WHERE id=?"); $s->execute([(int)$_POST['delete_message']]); }
 header('Location: dashboard.php'); exit;
}
$events=$pdo->query("SELECT * FROM events ORDER BY id DESC")->fetchAll();
$registrations=$pdo->query("SELECT r.*,e.title event_title FROM registrations r JOIN events e ON e.id=r.event_id ORDER BY r.created_at DESC")->fetchAll();
$messages=$pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
$eventCount=count($events); $regCount=count($registrations); $msgCount=count($messages);
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Admin Dashboard</title><link rel="stylesheet" href="../assets/css/style.css"></head><body>
<header class="site-header"><a class="brand" href="../index.php">Event<span>Hub</span> Admin</a><nav><span>Welcome, <?= htmlspecialchars($_SESSION['admin_name']) ?></span><a class="nav-cta" href="logout.php">Log out</a></nav></header>
<main class="dashboard"><div class="dash-title"><div><span class="eyebrow">CONTROL PANEL</span><h1>Dashboard</h1></div><a href="../index.php" class="text-link">View website ↗</a></div>
<div class="stats"><div class="stat"><span>Events</span><strong><?= $eventCount ?></strong></div><div class="stat"><span>Registrations</span><strong><?= $regCount ?></strong></div><div class="stat"><span>Messages</span><strong><?= $msgCount ?></strong></div></div>
<section class="dash-panel"><h2>Add an event</h2><form method="post" class="event-form"><label>Event title<input name="title" required maxlength="120"></label><label>Event date<input type="date" name="event_date"></label><label class="wide">Description<textarea name="description" rows="2" required></textarea></label><button class="btn btn-primary" name="add_event" value="1">Add event</button></form></section>
<section class="dash-panel"><h2>Manage events</h2><div class="table-wrap"><table><tr><th>Event</th><th>Date</th><th>Action</th></tr><?php foreach($events as $e): ?><tr><td><?= htmlspecialchars($e['title']) ?></td><td><?= htmlspecialchars($e['event_date']?:'TBA') ?></td><td><form method="post" onsubmit="return confirm('Delete this event and its registrations?')"><button class="btn btn-danger" name="delete_event" value="<?= (int)$e['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></table></div></section>
<section class="dash-panel"><h2>Student registrations</h2><div class="table-wrap"><table><tr><th>Name</th><th>Email</th><th>Event</th><th>Date</th><th>Action</th></tr><?php foreach($registrations as $r): ?><tr><td><?= htmlspecialchars($r['name']) ?></td><td><?= htmlspecialchars($r['email']) ?></td><td><?= htmlspecialchars($r['event_title']) ?></td><td><?= htmlspecialchars($r['created_at']) ?></td><td><form method="post" onsubmit="return confirm('Delete this registration?')"><button class="btn btn-danger" name="delete_registration" value="<?= (int)$r['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></table></div></section>
<section class="dash-panel"><h2>Contact messages</h2><div class="table-wrap"><table><tr><th>Name</th><th>Email</th><th>Message</th><th>Action</th></tr><?php foreach($messages as $m): ?><tr><td><?= htmlspecialchars($m['name']) ?></td><td><?= htmlspecialchars($m['email']) ?></td><td><?= nl2br(htmlspecialchars($m['message'])) ?></td><td><form method="post"><button class="btn btn-danger" name="delete_message" value="<?= (int)$m['id'] ?>">Delete</button></form></td></tr><?php endforeach; ?></table></div></section>
</main><?php include '../includes/footer.php'; ?></body></html>