<?php
require_once __DIR__ . '/database/db.php';
$pageTitle='Events';
$events=$conn->query('SELECT * FROM events ORDER BY id DESC')->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">CAMPUS CALENDAR</span><h1>University Events</h1><p>Choose an event and submit your registration online.</p></div></section>
<section class="section container"><div class="card-grid">
<?php foreach($events as $event): ?><article class="event-card"><img src="<?= htmlspecialchars($event['image_path']) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>"><div class="event-card-body"><span class="tag"><?= htmlspecialchars($event['category']) ?></span><h3><?= htmlspecialchars($event['event_name']) ?></h3><p><?= htmlspecialchars($event['description']) ?></p><?php if(!empty($event['event_date'])): ?><p><strong>Date:</strong> <?= htmlspecialchars($event['event_date']) ?></p><?php endif; ?><a class="btn btn-primary-custom" href="register.php?event=<?= urlencode($event['event_name']) ?>">Register Now</a></div></article><?php endforeach; ?>
<?php if(!$events): ?><p>No events are available right now.</p><?php endif; ?></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
