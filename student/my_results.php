<?php
include "../config/config.php";
session_start();

if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit(); }
$student_id = $_SESSION['student_id'];

$res = mysqli_query($conn,"SELECT h.*, sub.subjectname 
                           FROM homework h 
                           JOIN subjects sub ON h.subject_id=sub.id 
                           WHERE student_id='$student_id'");
?>
<h2>📊 My Homework Results</h2>
<table border="1">
<tr><th>Subject</th><th>File</th><th>Status</th><th>Marks</th><th>Feedback</th></tr>
<?php while($row=mysqli_fetch_assoc($res)){ ?>
<tr>
    <td><?php echo $row['subjectname']; ?></td>
    <td><a href="uploads/homework/<?php echo $row['file_path']; ?>" target="_blank">View</a></td>
    <td><?php echo $row['status']; ?></td>
    <td><?php echo $row['marks'] ?? '-'; ?></td>
    <td><?php echo $row['feedback'] ?? '-'; ?></td>
</tr>
<?php } ?>
</table>
