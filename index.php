<?php
require_once 'includes/db.php';
$events = $pdo->query("SELECT * FROM events ORDER BY event_date IS NULL, event_date ASC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>College Event Hub</title><link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head><body>
<?php include 'includes/header.php'; ?>
<section class="hero">
  <div class="hero-content"><span class="eyebrow">CAMPUS LIFE • CONNECT • PARTICIPATE</span>
  <h1>Make Every<br><span>Moment Count.</span></h1>
  <p>Your one-stop platform for discovering college events, joining activities and creating memories.</p>
  <a class="btn btn-primary" href="register.php">Explore & Register <i class="fa-solid fa-arrow-right"></i></a></div>
</section>
<section class="section" id="events"><div class="section-heading"><div><span class="eyebrow">WHAT'S HAPPENING</span><h2>Upcoming Events</h2></div><p>Find something you love and be part of it.</p></div>
<div class="event-grid">
<?php if (!$events): ?><p class="empty">No events have been added yet. Please check back soon.</p><?php endif; ?>
<?php foreach ($events as $event): ?>
<article class="event-card"><div class="event-icon"><i class="fa-solid <?= htmlspecialchars($event['icon']) ?>"></i></div>
<div class="event-meta"><?= htmlspecialchars($event['event_date'] ?: 'Date to be announced') ?></div>
<h3><?= htmlspecialchars($event['title']) ?></h3><p><?= htmlspecialchars($event['description']) ?></p>
<a href="register.php?event=<?= (int)$event['id'] ?>" class="text-link">Register now <i class="fa-solid fa-arrow-right"></i></a></article>
<?php endforeach; ?>
</div></section>
<section class="cta"><div><span class="eyebrow">YOUR CAMPUS, YOUR COMMUNITY</span><h2>Have a question or an idea?</h2><p>We would love to hear from you.</p></div><a class="btn btn-light" href="contact.php">Contact us</a></section>
<?php include 'includes/footer.php'; ?>
</body></html>