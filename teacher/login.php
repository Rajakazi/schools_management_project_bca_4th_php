<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u = $_POST['username']; $p = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM teachers WHERE email = ?");
    $stmt->execute([$u]);
    $t = $stmt->fetch(PDO::FETCH_ASSOC);
    if($t && password_verify($p, $t['password'])){
        $_SESSION['teacher_id'] = $t['id'];
        $_SESSION['teacher_name'] = $t['fullname'];
        header('Location: dashboard.php'); exit;
    } else $err = "Invalid";
}
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
?>
<h2>Teacher Login</h2>
<?php if(isset($err)) echo "<p style='color:red;'>$err</p>";?>
<form method="post"><input name="username" placeholder="email"><br><input name="password" type="password"><br><button>Login</button></form>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
