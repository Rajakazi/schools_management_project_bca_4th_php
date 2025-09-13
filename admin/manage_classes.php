<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['add_class'])){
    $c = $_POST['classname']; $s = $_POST['section'];
    $pdo->prepare("INSERT INTO classes (classname, section) VALUES (?, ?)")->execute([$c,$s]);
    echo "<p style='color:green;'>Added</p>";
}
if(isset($_GET['delete'])){
    $pdo->prepare("DELETE FROM classes WHERE id=?")->execute([intval($_GET['delete'])]);
    header('Location: manage_classes.php'); exit;
}
$rows = $pdo->query("SELECT * FROM classes")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Classes</h2>
<form method="post">
  <input name="classname" placeholder="Class name" required>
  <input name="section" placeholder="Section">
  <button name="add_class">Add</button>
</form>
<table><tr><th>Class</th><th>Section</th><th>Action</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".h($r['classname'])."</td><td>".h($r['section'])."</td><td><a href='?delete={$r['id']}'>Delete</a></td></tr>"; ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
