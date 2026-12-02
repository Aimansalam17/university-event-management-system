<?php
require_once __DIR__ . '/database/db.php';
require_once __DIR__ . '/database/seed_events.php';
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-content">
    <span class="eyebrow">UNIVERSITY LIFE • EVENTS • COMMUNITY</span>
    <h1>Discover. Connect.<br><span>Celebrate.</span></h1>
    <p>Explore university events, meet new people and make your campus experience memorable.</p>
    <a class="btn btn-primary-custom" href="events.php">Explore Events</a>
    <a class="btn btn-outline-custom" href="register.php">Register Now</a>
  </div>
</section>

<section class="section container" id="events">
  <div class="section-heading">
    <div><span class="eyebrow">WHAT'S HAPPENING</span><h2>Featured Events</h2></div>
    <a class="text-link" href="events.php">View all events →</a>
  </div>
  <div class="card-grid">
    <?php
      $featured = $conn->query('SELECT * FROM events ORDER BY event_date IS NULL, event_date, id DESC LIMIT 3')->fetchAll();
      foreach ($featured as $event):
        $image = $event['image_path'] ?: 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=85';
    ?>
      <article class="event-card">
        <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=85';">
        <div class="event-card-body"><span class="tag"><?= htmlspecialchars(strtoupper($event['category'])) ?></span><h3><?= htmlspecialchars($event['event_name']) ?></h3><p><?= htmlspecialchars($event['description']) ?></p><a href="register.php?event=<?= urlencode($event['event_name']) ?>" class="text-link">Register for this event →</a></div>
      </article>
    <?php endforeach; ?>
  </div>
</section>

<section class="about-strip">
  <div class="container about-strip-inner">
    <div><span class="eyebrow">ABOUT UNIEVENTS</span><h2>One place for your campus experiences.</h2></div>
    <p>University Event Management System helps students discover events and submit registrations online. Organizers can review registrations through the admin area.</p>
    <a class="btn btn-primary-custom" href="about.php">Learn More</a>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>