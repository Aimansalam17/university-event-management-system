<?php
if(session_status()===PHP_SESSION_NONE)session_start();
if(empty($_SESSION['student_id'])){header('Location: login.php');exit;}
require_once __DIR__.'/../database/db.php';
$s=$conn->prepare('SELECT * FROM registrations WHERE student_id=? OR roll_number=? ORDER BY id DESC');
$s->execute([$_SESSION['student_id'],$_SESSION['student']['roll_number']]);$rows=$s->fetchAll();
$pageTitle='My Account';require_once __DIR__.'/../includes/header.php';
?>
<section class="student-welcome"><div class="container"><span class="eyebrow">STUDENT PORTAL</span><h1>Welcome, <?=htmlspecialchars($_SESSION['student']['student_name'])?></h1><p>Discover campus activities and keep track of your event registrations.</p><a class="btn btn-primary-custom" href="explore_events.php">Explore Events <span aria-hidden="true">→</span></a></div></section>
<section class="container section"><div class="section-heading"><div><span class="eyebrow">YOUR ACTIVITY</span><h2>My Registrations</h2></div><span class="registration-count"><?=count($rows)?> registered</span></div>
<?php if(!$rows):?><div class="empty-state"><h3>No registrations yet</h3><p>Explore upcoming university events and register for the ones you like.</p><a class="btn btn-primary-custom" href="explore_events.php">Find an Event</a></div>
<?php else:?><div class="table-responsive"><table class="table table-striped align-middle"><thead><tr><th>Event</th><th>Registration Date</th></tr></thead><tbody><?php foreach($rows as $r):?><tr><td><?=htmlspecialchars($r['event_name'])?></td><td><?=htmlspecialchars($r['registration_date'])?></td></tr><?php endforeach;?></tbody></table></div><?php endif;?></section>
<?php require_once __DIR__.'/../includes/footer.php';?>