<?php
include "../config/config.php";
session_start();

if(!isset($_SESSION['student_id'])){ header("Location: login.php"); exit(); }

$student_id = $_SESSION['student_id'];

if(isset($_POST['upload'])){
    $subject_id = $_POST['subject_id'];
    $file = $_FILES['file']['name'];
    $target = "uploads/homework/".basename($file);
    move_uploaded_file($_FILES['file']['tmp_name'], $target);

    $sql = "INSERT INTO homework(student_id, subject_id, file_path) 
            VALUES('$student_id','$subject_id','$file')";
    if(mysqli_query($conn, $sql)){
        echo "<p style='color:green;'>Homework uploaded successfully!</p>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>
<h2>📤 Upload Homework</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Select Subject:</label>
    <select name="subject_id" required>
        <?php
        $res = mysqli_query($conn,"SELECT * FROM subjects");
        while($row=mysqli_fetch_assoc($res)){
            echo "<option value='{$row['id']}'>{$row['subjectname']}</option>";
        }
        ?>
    </select><br><br>
    <input type="file" name="file" required><br><br>
    <button type="submit" name="upload">Upload</button>
</form>
