<?php
include "../config.php";

// Add Subject
if (isset($_POST['add_subject'])) {
    $subject_name = $_POST['subject_name'];
    $teacher_id = $_POST['teacher_id'];
    mysqli_query($conn, "INSERT INTO subjects (subject_name, teacher_id) VALUES ('$subject_name','$teacher_id')");
    header("Location: manage_subjects.php");
}

// Delete Subject
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM subjects WHERE id=$id");
    header("Location: manage_subjects.php");
}

$teachers = mysqli_query($conn, "SELECT * FROM teachers");
$result = mysqli_query($conn, "SELECT subjects.*, teachers.name as teacher_name FROM subjects LEFT JOIN teachers ON subjects.teacher_id=teachers.id");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Subjects</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Manage Subjects</h2>

    <form method="post">
        <input type="text" name="subject_name" placeholder="Subject Name" required>
        <select name="teacher_id">
            <option value="">--Assign Teacher--</option>
            <?php while($t=mysqli_fetch_assoc($teachers)){ ?>
                <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
            <?php } ?>
        </select>
        <button type="submit" name="add_subject">Add Subject</button>
    </form>

    <h3>Subjects List</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Subject Name</th><th>Teacher</th><th>Action</th>
        </tr>
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['subject_name'] ?></td>
            <td><?= $row['teacher_name'] ?? 'Not Assigned' ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this subject?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
