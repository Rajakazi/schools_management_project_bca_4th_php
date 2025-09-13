<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['teacher_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';

$teacher = $pdo->prepare("SELECT * FROM teachers WHERE id=?");
$teacher->execute([$_SESSION['teacher_id']]);
$t = $teacher->fetch(PDO::FETCH_ASSOC);
$subject_id = $t['subject_id'];

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['review'])){
    $hw_id = $_POST['hw_id']; $marks = $_POST['marks']; $feedback = $_POST['feedback'];
    $stmt = $pdo->prepare("UPDATE homework SET marks=?, feedback=?, status='checked' WHERE id=?");
    $stmt->execute([$marks, $feedback, $hw_id]);
    echo "<p style='color:green;'>Saved</p>";
}

$hw = $pdo->prepare("SELECT h.*, u.fullname FROM homework h JOIN students s ON h.student_id=s.id JOIN users u ON s.user_id=u.id WHERE h.subject_id = ?");
$hw->execute([$subject_id]);
$rows = $hw->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Homework Submissions (Your Subject)</h2>
<table>
<tr><th>Student</th><th>File</th><th>Status</th><th>Marks</th><th>Feedback</th><th>Action</th></tr>
<?php foreach($rows as $r){ ?>
<tr>
  <td><?= h($r['fullname']) ?></td>
  <td><a href="<?= BASE_URL ?>/public/uploads/homework/<?= h($r['file_path']) ?>" target="_blank">View</a></td>
  <td><?= h($r['status']) ?></td>
  <td><?= h($r['marks']) ?></td>
  <td><?= h($r['feedback']) ?></td>
  <td>
    <form method="post">
      <input type="hidden" name="hw_id" value="<?= $r['id'] ?>">
      <input name="marks" placeholder="Marks" required>
      <input name="feedback" placeholder="Feedback" required>
      <button name="review">Save</button>
    </form>
  </td>
</tr>
<?php } ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
