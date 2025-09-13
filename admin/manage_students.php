<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $stmt = $pdo->prepare("SELECT s.face_image, u.id as uid FROM students s JOIN users u ON s.user_id=u.id WHERE s.id=?");
    $stmt->execute([$id]);
    $r = $stmt->fetch(PDO::FETCH_ASSOC);
    if($r){
        if($r['face_image']) @unlink($_SERVER['DOCUMENT_ROOT'].'/school_management_system/public/'.$r['face_image']);
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$r['uid']]);
        // students table cascade delete
    }
    header('Location: manage_students.php'); exit;
}

$rows = $pdo->query("SELECT s.id, u.fullname, u.email, u.phone, s.roll_no, s.face_image FROM students s JOIN users u ON s.user_id=u.id")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Students</h2>
<p><a href="<?= BASE_URL ?>/admin/manage_admissions.php">View Admissions</a></p>
<table>
<tr><th>Name</th><th>Email</th><th>Phone</th><th>Roll</th><th>Face</th><th>Action</th></tr>
<?php foreach($rows as $r){ ?>
<tr>
  <td><?= h($r['fullname']) ?></td>
  <td><?= h($r['email']) ?></td>
  <td><?= h($r['phone']) ?></td>
  <td><?= h($r['roll_no']) ?></td>
  <td><?php if($r['face_image']) echo "<img src='".BASE_URL."/public/".h($r['face_image'])."' width='70'>";?></td>
  <td><a href="?delete=<?= $r['id'] ?>" onclick="return confirm('Delete?')">Delete</a></td>
</tr>
<?php } ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
