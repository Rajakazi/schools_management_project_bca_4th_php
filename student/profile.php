<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['student_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
$stmt = $pdo->prepare("SELECT s.*, u.fullname, u.email, u.phone FROM students s JOIN users u ON s.user_id=u.id WHERE s.id=?");
$stmt->execute([$_SESSION['student_id']]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<h2>My Profile</h2>
<p>Name: <?= h($row['fullname']) ?></p>
<p>Email: <?= h($row['email']) ?></p>
<p>Phone: <?= h($row['phone']) ?></p>
<p>Face photo:<br><?php if($row['face_image']) echo "<img src='".BASE_URL."/public/".h($row['face_image'])."' width='180'>"; else echo "No face image";?></p>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
