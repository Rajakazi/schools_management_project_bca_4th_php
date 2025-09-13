<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u = $_POST['username'];
    $p = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$u]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if($user && password_verify($p, $user['password'])){
        // find if student
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['fullname'];
        $_SESSION['role'] = $user['role'];
        // if role student, also set student_id
        if($user['role']=='student'){
            $st = $pdo->prepare("SELECT id FROM students WHERE user_id = ?");
            $st->execute([$user['id']]);
            $s = $st->fetch(PDO::FETCH_ASSOC);
            if($s) $_SESSION['student_id'] = $s['id'];
        }
        header('Location: dashboard.php'); exit;
    } else $err = "Invalid credentials";
}
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
?>
<h2>Student / Parent Login</h2>
<?php if(isset($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
  <input name="username" placeholder="username" required><br>
  <input name="password" type="password" placeholder="password" required><br>
  <button>Login</button>
</form>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
