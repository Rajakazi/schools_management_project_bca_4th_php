<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['teacher_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';

// teacher assigned subject/class not strictly tracked here; present classes list
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['mark'])){
    $date = $_POST['date'] ?? date('Y-m-d');
    if(isset($_POST['status'])){
        foreach($_POST['status'] as $student_id => $status){
            // upsert attendance
            $stmt = $pdo->prepare("INSERT INTO attendance (student_id, date, status, marked_by) VALUES (?, ?, ?, ?) 
                                    ON DUPLICATE KEY UPDATE status = VALUES(status), marked_by = VALUES(marked_by)");
            $stmt->execute([$student_id, $date, $status, $_SESSION['teacher_id']]);
        }
        echo "<p style='color:green;'>Saved</p>";
    }
}

$classes = $pdo->query("SELECT * FROM classes")->fetchAll(PDO::FETCH_ASSOC);
$class_id = $_GET['class_id'] ?? ($classes[0]['id'] ?? null);
$students = $class_id ? $pdo->prepare("SELECT s.id, u.fullname FROM students s JOIN users u ON s.user_id=u.id WHERE s.class_id = ? AND s.admission_status='approved'") : null;
if($students){ $students->execute([$class_id]); $students = $students->fetchAll(PDO::FETCH_ASSOC); }
?>
<h2>Mark Attendance</h2>
<form method="get"><select name="class_id"><?php foreach($classes as $c) echo "<option ".($c['id']==$class_id?'selected':'')." value='{$c['id']}'>".h($c['classname'])."</option>"; ?></select><button>Go</button></form>

<form method="post">
<input type="date" name="date" value="<?= date('Y-m-d') ?>"><br>
<table><tr><th>Student</th><th>Status</th></tr>
<?php foreach($students as $s){ ?>
<tr>
  <td><?= h($s['fullname']) ?></td>
  <td>
    <select name="status[<?= $s['id'] ?>]">
      <option>Present</option><option>Absent</option><option>Late</option>
    </select>
  </td>
</tr>
<?php } ?>
</table>
<button name="mark">Save</button>
</form>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
