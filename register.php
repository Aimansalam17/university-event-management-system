<?php
require_once __DIR__ . '/database/db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
$pageTitle='Student Registration'; $success=''; $error='';
$allowedDepartments=['Software Engineering','Computer Science','Information Technology','Electrical Engineering'];
$eventRows=$conn->query('SELECT event_name FROM events ORDER BY event_name')->fetchAll(PDO::FETCH_COLUMN);
$student=$_SESSION['student'] ?? null;
$student_name=$student['student_name'] ?? ''; $email=$student['email'] ?? ''; $roll_number=$student['roll_number'] ?? ''; $department=$student['department'] ?? '';
$event_name=trim($_GET['event'] ?? '');
if($_SERVER['REQUEST_METHOD']==='POST'){
 $student_name=trim($_POST['student_name']??''); $email=trim($_POST['email']??''); $roll_number=trim($_POST['roll_number']??''); $department=trim($_POST['department']??''); $event_name=trim($_POST['event_name']??'');
 if($student_name===''||$email===''||$roll_number===''||$department===''||$event_name==='') $error='Please complete all fields.';
 elseif(!filter_var($email,FILTER_VALIDATE_EMAIL)) $error='Please enter a valid email address.';
 elseif(!in_array($department,$allowedDepartments,true)||!in_array($event_name,$eventRows,true)) $error='Please select a valid department and event.';
 else {
  $dup=$conn->prepare('SELECT COUNT(*) FROM registrations WHERE roll_number=:roll AND event_name=:event'); $dup->execute([':roll'=>$roll_number,':event'=>$event_name]);
  if((int)$dup->fetchColumn()>0) $error='This roll number is already registered for this event.';
  else { try { $sid=$_SESSION['student_id']??null; $stmt=$conn->prepare('INSERT INTO registrations (student_name,email,roll_number,department,event_name,student_id) VALUES (:n,:e,:r,:d,:v,:sid)'); $stmt->execute([':n'=>$student_name,':e'=>$email,':r'=>$roll_number,':d'=>$department,':v'=>$event_name,':sid'=>$sid]); $success='Your registration has been submitted successfully!'; if(!$student){$student_name=$email=$roll_number=$department='';} } catch(PDOException $e){$error='Registration could not be saved. Please check the database upgrade and try again.';} }
 }
}
require_once __DIR__.'/includes/header.php';
?>
<section class="page-banner"><div class="container"><span class="eyebrow">JOIN THE EXPERIENCE</span><h1>Event Registration</h1><p>Fill in your details to register for a university event.</p></div></section><section class="container form-section"><div class="form-card">
<?php if($success): ?><div class="alert alert-success"><?= htmlspecialchars($success) ?></div><?php endif; ?><?php if($error): ?><div class="alert alert-danger"><?= htmlspecialchars($error) ?></div><?php endif; ?>
<?php if(!$student): ?><p class="small">Already have a student account? <a href="student/login.php">Login</a> or <a href="student/signup.php">create an account</a>. You can also register without logging in.</p><?php endif; ?>
<form method="post"><div class="mb-3"><label class="form-label">Student Name</label><input class="form-control" name="student_name" value="<?= htmlspecialchars($student_name) ?>" required></div><div class="mb-3"><label class="form-label">Email Address</label><input type="email" class="form-control" name="email" value="<?= htmlspecialchars($email) ?>" required></div><div class="mb-3"><label class="form-label">Roll Number</label><input class="form-control" name="roll_number" value="<?= htmlspecialchars($roll_number) ?>" required></div><div class="mb-3"><label class="form-label">Department</label><select class="form-select" name="department" required><option value="">Select Department</option><?php foreach($allowedDepartments as $d): ?><option <?= $department===$d?'selected':'' ?> value="<?= htmlspecialchars($d) ?>"><?= htmlspecialchars($d) ?></option><?php endforeach; ?></select></div><div class="mb-4"><label class="form-label">Select Event</label><select class="form-select" name="event_name" required><option value="">Choose Event</option><?php foreach($eventRows as $e): ?><option value="<?= htmlspecialchars($e) ?>" <?= $event_name===$e?'selected':'' ?>><?= htmlspecialchars($e) ?></option><?php endforeach; ?></select></div><button class="btn btn-primary-custom w-100">Submit Registration</button></form></div></section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
