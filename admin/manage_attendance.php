<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

$date = $_GET['date'] ?? date('Y-m-d');
$stmt = $pdo->prepare("SELECT a.*, u.fullname FROM attendance a JOIN students s ON a.student_id=s.id JOIN users u ON s.user_id=u.id WHERE a.date = ?");
$stmt->execute([$date]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Attendance for <?= h($date) ?></h2>
<form method="get">Date: <input type="date" name="date" value="<?= h($date) ?>"><button>Go</button></form>
<table><tr><th>Student</th><th>Status</th><th>Marked By</th></tr>
<?php foreach($rows as $r){ echo "<tr><td>".h($r['fullname'])."</td><td>".h($r['status'])."</td><td>".h($r['marked_by'])."</td></tr>"; } ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
