<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

if(isset($_GET['action']) && isset($_GET['id'])){
    $id = intval($_GET['id']);
    if($_GET['action']=='approve'){
        // move admission to users + students
        $a = $pdo->prepare("SELECT * FROM admissions WHERE id=?");
        $a->execute([$id]); $app = $a->fetch(PDO::FETCH_ASSOC);
        if($app){
            $username = 's'.time();
            $pwd = password_hash('default123', PASSWORD_DEFAULT);
            $pdo->beginTransaction();
            $stmt = $pdo->prepare("INSERT INTO users (username, password, fullname, email, phone, role) VALUES (?, ?, ?, ?, ?, 'student')");
            $stmt->execute([$username, $pwd, $app['fullname'], $app['email'], $app['phone']]);
            $user_id = $pdo->lastInsertId();
            $stmt2 = $pdo->prepare("INSERT INTO students (user_id, roll_no, class_id, face_image, admission_status) VALUES (?, ?, ?, ?, 'approved')");
            $stmt2->execute([$user_id, 'R'.time(), $app['class_id'], $app['face_image']]);
            $pdo->commit();
            $pdo->prepare("DELETE FROM admissions WHERE id=?")->execute([$id]);
            echo "<p style='color:green;'>Approved</p>";
        }
    } elseif($_GET['action']=='reject'){
        $pdo->prepare("UPDATE admissions SET status='rejected' WHERE id=?")->execute([$id]);
        echo "<p>Rejected</p>";
    }
}

$rows = $pdo->query("SELECT a.*, c.classname FROM admissions a LEFT JOIN classes c ON a.class_id=c.id ORDER BY a.applied_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Admissions</h2>
<table>
<tr><th>Name</th><th>Class</th><th>Face</th><th>Status</th><th>Action</th></tr>
<?php foreach($rows as $r){ ?>
<tr>
  <td><?= h($r['fullname']) ?></td>
  <td><?= h($r['classname']) ?></td>
  <td><?php if($r['face_image']) echo "<img src='".BASE_URL."/public/".h($r['face_image'])."' width='80'>";?></td>
  <td><?= h($r['status']) ?></td>
  <td>
    <a href="?action=approve&id=<?= $r['id'] ?>">Approve</a> |
    <a href="?action=reject&id=<?= $r['id'] ?>">Reject</a>
  </td>
</tr>
<?php } ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
