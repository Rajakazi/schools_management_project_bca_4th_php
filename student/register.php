<?php
include "../config/config.php";

if(isset($_POST['register'])){
    $name = $_POST['fullname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $class_id = $_POST['class_id'];
    $password = md5($_POST['password']);

    // Face Image Upload
    $face = $_FILES['face']['name'];
    $target = "uploads/faces/".basename($face);
    move_uploaded_file($_FILES['face']['tmp_name'], $target);

    $sql = "INSERT INTO students(fullname,email,phone,class_id,face_image,password,admission_status) 
            VALUES('$name','$email','$phone','$class_id','$face','$password','pending')";

    if(mysqli_query($conn, $sql)){
        echo "<p style='color:green;'>Registration submitted! Wait for admin approval.</p>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
}
?>

<form method="POST" enctype="multipart/form-data">
    <input type="text" name="fullname" placeholder="Full Name" required><br>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="text" name="phone" placeholder="Phone" required><br>
    <select name="class_id" required>
        <?php
        $res = mysqli_query($conn,"SELECT * FROM classes");
        while($row=mysqli_fetch_assoc($res)){
            echo "<option value='{$row['id']}'>{$row['classname']} - {$row['section']}</option>";
        }
        ?>
    </select><br>
    <input type="file" name="face" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button type="submit" name="register">Register</button>
</form>
