<?php
if(session_status()===PHP_SESSION_NONE)session_start();unset($_SESSION['student_id'],$_SESSION['student']);header('Location: ../index.php');exit;
