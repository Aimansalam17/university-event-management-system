<?php
session_start();
if (empty($_SESSION['admin_logged_in'])) { header('Location: login.php'); exit; }
require_once __DIR__ . '/../database/db.php';
require_once __DIR__ . '/../database/seed_events.php';
if (empty($_SESSION['csrf_token'])) $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
$message = ''; $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) { http_response_code(403); exit('Invalid request'); }
 $action = $_POST['action'] ?? '';
 if ($action === 'delete') {
  $id=(int)($_POST['id']??0); $s=$conn->prepare('DELETE FROM events WHERE id=?'); $s->execute([$id]); $message='Event deleted.';
 } elseif ($action === 'save') {
  $id=(int)($_POST['id']??0); $name=trim($_POST['event_name']??''); $cat=trim($_POST['category']??'');
  $desc=trim($_POST['description']??''); $img=trim($_POST['image_path']??''); $venue=trim($_POST['venue']??'');
  $date=($_POST['event_date']??'')?:null; $time=($_POST['event_time']??'')?:null;
  $capacity=($_POST['capacity']??'')!==''?(int)$_POST['capacity']:null;
  if($name===''||$cat===''||$desc==='') $error='Event name, category and description are required.';
  elseif($capacity!==null && $capacity<1) $error='Capacity must be at least 1.';
  else { try {
   if($id){$s=$conn->prepare('UPDATE events SET event_name=?,category=?,description=?,image_path=?,event_date=?,venue=?,event_time=?,capacity=? WHERE id=?');$s->execute([$name,$cat,$desc,$img,$date,$venue,$time,$capacity,$id]);$message='Event updated.';}
   else{$s=$conn->prepare('INSERT INTO events(event_name,category,description,image_path,event_date,venue,event_time,capacity) VALUES(?,?,?,?,?,?,?,?)');$s->execute([$name,$cat,$desc,$img,$date,$venue,$time,$capacity]);$message='New event added.';}
  } catch(PDOException $e){$error='Could not save. Check that the event name is unique and the database update has been applied.';} }
 }
}
$edit=null;if(isset($_GET['edit'])){$s=$conn->prepare('SELECT * FROM events WHERE id=?');$s->execute([(int)$_GET['edit']]);$edit=$s->fetch();}
$rows=$conn->query('SELECT e.*, (SELECT COUNT(*) FROM registrations r WHERE r.event_name=e.event_name) AS registered FROM events e ORDER BY e.event_date IS NULL, e.event_date, e.id DESC')->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Manage Events</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../style.css"></head><body>
<nav class="site-navbar navbar navbar-dark"><div class="container"><a class="navbar-brand" href="dashboard.php">UniEvents Admin</a><a class="btn btn-nav" href="logout.php">Logout</a></div></nav>
<div class="container section"><span class="eyebrow">EVENT CONTROL</span><h1>Manage Events</h1><p>Add, update or remove campus events. Students will see published events on their Explore Events page.</p>
<?php if($message):?><div class="alert alert-success"><?=htmlspecialchars($message)?></div><?php endif;?><?php if($error):?><div class="alert alert-danger"><?=htmlspecialchars($error)?></div><?php endif;?>
<div class="form-card mb-4"><h2><?= $edit?'Edit Event':'Add New Event' ?></h2><form method="post"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="save"><input type="hidden" name="id" value="<?=(int)($edit['id']??0)?>">
<div class="mb-3"><label class="form-label">Event Name</label><input class="form-control" name="event_name" maxlength="180" value="<?=htmlspecialchars($edit['event_name']??'')?>" required></div>
<div class="row"><div class="col-md-6 mb-3"><label class="form-label">Category</label><select class="form-select" name="category" required><?php foreach(['Sports','Technology','Education','Culture','Career','Competition'] as $c):?><option value="<?=$c?>" <?=($edit['category']??'')===$c?'selected':''?>><?=$c?></option><?php endforeach;?></select></div><div class="col-md-6 mb-3"><label class="form-label">Venue</label><input class="form-control" name="venue" value="<?=htmlspecialchars($edit['venue']??'')?>" placeholder="e.g. Main Auditorium"></div></div>
<div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3" required><?=htmlspecialchars($edit['description']??'')?></textarea></div>
<div class="mb-3"><label class="form-label">Image path or URL</label><input class="form-control" name="image_path" value="<?=htmlspecialchars($edit['image_path']??'')?>" placeholder="images/event.jpg"></div>
<div class="row"><div class="col-md-4 mb-3"><label class="form-label">Event Date</label><input class="form-control" type="date" name="event_date" value="<?=htmlspecialchars($edit['event_date']??'')?>"></div><div class="col-md-4 mb-3"><label class="form-label">Time</label><input class="form-control" type="time" name="event_time" value="<?=htmlspecialchars(isset($edit['event_time'])?substr($edit['event_time'],0,5):'')?>"></div><div class="col-md-4 mb-3"><label class="form-label">Seat Capacity (optional)</label><input class="form-control" type="number" min="1" name="capacity" value="<?=htmlspecialchars((string)($edit['capacity']??''))?>" placeholder="e.g. 100"></div></div>
<button class="btn btn-primary-custom">Save Event</button><?php if($edit):?> <a class="btn btn-outline-secondary" href="events.php">Cancel</a><?php endif;?></form></div>
<div class="table-responsive"><table class="table table-striped table-bordered align-middle"><thead><tr><th>Event</th><th>Category</th><th>Date / Venue</th><th>Registrations</th><th>Actions</th></tr></thead><tbody>
<?php foreach($rows as $r):?><tr><td><strong><?=htmlspecialchars($r['event_name'])?></strong></td><td><?=htmlspecialchars($r['category'])?></td><td><?=htmlspecialchars($r['event_date']??'Date TBA')?> · <?=htmlspecialchars($r['venue']?:'Venue TBA')?></td><td><?=(int)$r['registered']?><?=!empty($r['capacity'])?' / '.(int)$r['capacity']:''?></td><td><a class="btn btn-sm btn-secondary" href="?edit=<?=(int)$r['id']?>">Edit</a> <form method="post" class="d-inline" onsubmit="return confirm('Delete this event? Existing registrations will remain.');"><input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=(int)$r['id']?>"><button class="btn btn-sm btn-danger">Delete</button></form></td></tr><?php endforeach;?>
<?php if(!$rows):?><tr><td colspan="5">No events added yet.</td></tr><?php endif;?></tbody></table></div><a class="btn btn-primary-custom" href="dashboard.php">Back to Dashboard</a></div></body></html>