<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');

include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

$s_count = $pdo->query("SELECT COUNT(*) FROM students WHERE admission_status='approved'")->fetchColumn();
$t_count = $pdo->query("SELECT COUNT(*) FROM teachers")->fetchColumn();
$c_count = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$msg_count = $pdo->query("SELECT COUNT(*) FROM messages")->fetchColumn();

$labels = []; $values = [];
for($i=6;$i>=0;$i--){
  $d = date('Y-m-d', strtotime("-$i days"));
  $labels[] = $d;
  $total = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
  $present = $pdo->prepare("SELECT COUNT(*) FROM attendance WHERE date = ? AND status='Present'");
  $present->execute([$d]);
  $presentCount = $present->fetchColumn();
  $val = $total ? round(($presentCount/$total)*100) : 0;
  $values[] = $val;
}
?>
<h1>Admin Dashboard</h1>
<div class="cards">
  <div>Students <strong><?= $s_count ?></strong></div>
  <div>Teachers <strong><?= $t_count ?></strong></div>
  <div>Classes <strong><?= $c_count ?></strong></div>
  <div>Messages <strong><?= $msg_count ?></strong></div>
</div>

<canvas id="attChart" style="width:100%;max-width:700px;height:300px"></canvas>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('attChart').getContext('2d');
new Chart(ctx, {
  type: 'line',
  data: {
    labels: <?= json_encode($labels) ?>,
    datasets: [{ label: 'Attendance %', data: <?= json_encode($values) ?>, fill:false }]
  }
});
</script>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
