<?php
require_once __DIR__ . '/database/db.php';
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
    <article class="event-card">
      <img src="images/sports-festival.jpg" alt="University sports event">
      <div class="event-card-body"><span class="tag">SPORTS</span><h3>Sports Festival</h3><p>Bring your energy and cheer for your team.</p><a href="register.php?event=Sports%20Festival" class="text-link">Register for this event →</a></div>
    </article>
    <article class="event-card">
      <img src="https://images.unsplash.com/photo-1544531586-fde5298cdd40?auto=format&fit=crop&w=900&q=85" alt="Technology seminar in an auditorium">
      <div class="event-card-body"><span class="tag">LEARNING</span><h3>Tech Seminar</h3><p>Explore ideas, technology and new opportunities.</p><a href="register.php?event=Tech%20Seminar" class="text-link">Register for this event →</a></div>
    </article>
    <article class="event-card">
      <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=900&q=85" alt="University cultural celebration">
      <div class="event-card-body"><span class="tag">CULTURE</span><h3>Cultural Festival</h3><p>Celebrate creativity, traditions and campus life.</p><a href="register.php?event=Cultural%20Festival" class="text-link">Register for this event →</a></div>
    </article>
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