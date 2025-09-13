<?php
include "../config.php"; // DB connection

// Add Teacher
if (isset($_POST['add_teacher'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $subject = $_POST['subject'];

    $sql = "INSERT INTO teachers (name,email,phone,subject) VALUES ('$name','$email','$phone','$subject')";
    mysqli_query($conn, $sql);
    header("Location: manage_teachers.php");
}

// Delete Teacher
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM teachers WHERE id=$id");
    header("Location: manage_teachers.php");
}

$result = mysqli_query($conn, "SELECT * FROM teachers");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Teachers</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <h2>Manage Teachers</h2>

    <form method="post">
        <input type="text" name="name" placeholder="Teacher Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="subject" placeholder="Subject">
        <button type="submit" name="add_teacher">Add Teacher</button>
    </form>

    <h3>Teachers List</h3>
    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Subject</th><th>Action</th>
        </tr>
        <?php while($row=mysqli_fetch_assoc($result)){ ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= $row['name'] ?></td>
            <td><?= $row['email'] ?></td>
            <td><?= $row['phone'] ?></td>
            <td><?= $row['subject'] ?></td>
            <td><a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Delete this teacher?')">Delete</a></td>
        </tr>
        <?php } ?>
    </table>
</body>
</html>
