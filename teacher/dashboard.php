<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['teacher_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
echo "<h2>Teacher Panel: ".h($_SESSION['teacher_name'])."</h2>";
echo "<p><a href='attendance.php'>Mark Attendance</a> | <a href='homework_review.php'>Review Homework</a> | <a href='messages.php'>Messages</a></p>";
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php';
