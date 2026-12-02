<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['student_id'])) { header('Location: /student/login.php'); exit; }
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../database/seed_events.php';

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$events = $conn->query("SELECT e.*,
  (SELECT COUNT(*) FROM registrations r WHERE r.event_name=e.event_name) AS registered
  FROM events e ORDER BY e.event_date IS NULL, e.event_date, e.id DESC")->fetchAll();

$categories = array_values(array_unique(array_filter(array_column($events, 'category'))));
$visibleEvents = array_values(array_filter($events, function ($event) use ($search, $category) {
    $matchesSearch = $search === '' ||
        stripos($event['event_name'], $search) !== false ||
        stripos($event['description'], $search) !== false ||
        stripos($event['venue'] ?? '', $search) !== false;
    $matchesCategory = $category === '' || $event['category'] === $category;
    return $matchesSearch && $matchesCategory;
}));

$pageTitle = 'Explore Events';
require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-banner explore-banner">
  <div class="container">
    <span class="eyebrow">STUDENT EVENT HUB</span>
    <h1>Explore Events</h1>
    <p>Find something exciting happening on campus. Discover events, check the details and reserve your place.</p>
    <div class="explore-meta">
      <span><?= count($events) ?> campus events</span>
      <span>Welcome, <?= htmlspecialchars($_SESSION['student']['student_name'] ?? 'Student') ?></span>
    </div>
  </div>
</section>

<section class="container section">
  <div class="section-heading">
    <div><span class="eyebrow">WHAT'S HAPPENING</span><h2>Discover Campus Events</h2></div>
    <a class="text-link" href="/student/dashboard.php">← Back to My Account</a>
  </div>

  <form class="event-filter-bar" method="get" action="/student/explore_events.php">
    <div class="event-search">
      <label class="visually-hidden" for="eventSearch">Search events</label>
      <input id="eventSearch" class="form-control" type="search" name="q" value="<?= htmlspecialchars($search) ?>" placeholder="Search by event, venue or keyword...">
    </div>
    <div class="event-category">
      <label class="visually-hidden" for="eventCategory">Filter by category</label>
      <select id="eventCategory" class="form-select" name="category">
        <option value="">All Categories</option>
        <?php foreach ($categories as $item): ?>
          <option value="<?= htmlspecialchars($item) ?>" <?= $category === $item ? 'selected' : '' ?>><?= htmlspecialchars($item) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="btn btn-primary-custom" type="submit">Find Events</button>
    <?php if ($search !== '' || $category !== ''): ?><a class="btn btn-outline-secondary" href="/student/explore_events.php">Clear</a><?php endif; ?>
  </form>

  <div class="event-results-line"><strong><?= count($visibleEvents) ?></strong> event<?= count($visibleEvents) === 1 ? '' : 's' ?> found</div>

  <?php if ($visibleEvents): ?>
    <div class="card-grid">
      <?php foreach ($visibleEvents as $event):
        $full = !empty($event['capacity']) && (int)$event['registered'] >= (int)$event['capacity'];
        $image = $event['image_path'] ?: 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=85';
      ?>
        <article class="event-card explore-card">
          <img src="<?= htmlspecialchars($image) ?>" alt="<?= htmlspecialchars($event['event_name']) ?>" loading="lazy" onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=85';">
          <div class="event-card-body">
            <div class="event-card-top">
              <span class="tag"><?= htmlspecialchars($event['category']) ?></span>
              <span class="event-status <?= $full ? 'full' : 'available' ?>"><?= $full ? 'Fully booked' : 'Registration open' ?></span>
            </div>
            <h3><?= htmlspecialchars($event['event_name']) ?></h3>
            <p><?= htmlspecialchars($event['description']) ?></p>
            <div class="event-details">
              <span>▦ <?= htmlspecialchars($event['event_date'] ?: 'Date to be announced') ?></span>
              <span>◷ <?= htmlspecialchars(!empty($event['event_time']) ? date('g:i A', strtotime($event['event_time'])) : 'Time to be announced') ?></span>
              <span>⌖ <?= htmlspecialchars($event['venue'] ?: 'Venue to be announced') ?></span>
            </div>
            <?php if (!empty($event['capacity'])): ?>
              <div class="seat-line"><?= max(0, (int)$event['capacity'] - (int)$event['registered']) ?> seats remaining</div>
            <?php endif; ?>
            <a class="btn btn-primary-custom w-100 mt-3 <?= $full ? 'disabled' : '' ?>" <?= $full ? 'aria-disabled="true" tabindex="-1"' : '' ?> href="<?= $full ? '#' : '/register.php?event=' . urlencode($event['event_name']) ?>">
              <?= $full ? 'Fully Booked' : 'Register Now' ?>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  <?php else: ?>
    <div class="empty-state">
      <h3>No matching events found</h3>
      <p>Try another keyword or choose a different category to see more campus activities.</p>
      <a class="btn btn-primary-custom" href="/student/explore_events.php">Show All Events</a>
    </div>
  <?php endif; ?>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
