<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';

echo "<h2>Welcome, ".h($_SESSION['user_name'])."</h2>";
if(isset($_SESSION['student_id'])){
    $sid = $_SESSION['student_id'];
    $sinfo = $pdo->prepare("SELECT s.*, u.email, u.phone, c.classname, c.section FROM students s JOIN users u ON s.user_id=u.id LEFT JOIN classes c ON s.class_id=c.id WHERE s.id=?");
    $sinfo->execute([$sid]);
    $stu = $sinfo->fetch(PDO::FETCH_ASSOC);
    echo "<p>Class: ".h($stu['classname'])." ".h($stu['section'])."</p>";
    echo "<p>Roll: ".h($stu['roll_no'])."</p>";
    echo "<p><a href='attendance.php'>My Attendance</a> | <a href='messages.php'>Messages</a> | <a href='homework.php'>Upload Homework</a> | <a href='my_results.php'>My Results</a></p>";
} else {
    echo "<p>This account is not a student.</p>";
}
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php';
