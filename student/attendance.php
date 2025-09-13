<?php
include "../config/config.php";
session_start();
$student_id = $_SESSION['student_id'];

$res = mysqli_query($conn,"SELECT * FROM attendance WHERE student_id='$student_id'");
?>
<h2>📅 My Attendance</h2>
<table border="1">
<tr><th>Date</th><th>Status</th></tr>
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?php echo $row['date']; ?></td>
    <td><?php echo $row['status']; ?></td>
</tr>
<?php } ?>
</table>
