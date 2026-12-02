<?php
require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/database/seed_events.php';
$pageTitle='Events';
$events=$conn->query('SELECT * FROM events ORDER BY event_date IS NULL, event_date, id DESC')->fetchAll();
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">CAMPUS CALENDAR</span><h1>University Events</h1><p>Explore activities, competitions and learning opportunities at our university.</p></div></section>
<section class="section container"><div class="card-grid">
<?php foreach($events as $event):$image=$event['image_path']?:'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=85';?><article class="event-card"><img src="<?=htmlspecialchars($image)?>" alt="<?=htmlspecialchars($event['event_name'])?>" loading="lazy"><div class="event-card-body"><span class="tag"><?=htmlspecialchars($event['category'])?></span><h3><?=htmlspecialchars($event['event_name'])?></h3><p><?=htmlspecialchars($event['description'])?></p><div class="event-details"><span>▦ <?=htmlspecialchars($event['event_date']?:'Date to be announced')?></span><span>⌖ <?=htmlspecialchars($event['venue']?:'Venue to be announced')?></span></div><a class="btn btn-primary-custom mt-3" href="register.php?event=<?=urlencode($event['event_name'])?>">Register Now</a></div></article><?php endforeach;?>
<?php if(!$events):?><div class="empty-state"><h3>No events published yet</h3><p>Check back soon for upcoming campus activities.</p></div><?php endif;?></div></section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>