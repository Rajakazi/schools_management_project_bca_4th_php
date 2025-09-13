<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $u = $_POST['username']; $p = $_POST['password'];
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
    $stmt->execute([$u]);
    $a = $stmt->fetch(PDO::FETCH_ASSOC);
    if($a && password_verify($p, $a['password'])){
        $_SESSION['admin_id'] = $a['id']; $_SESSION['admin_name'] = $a['fullname'] ?? $a['username'];
        header('Location: index.php'); exit;
    } else $err = "Invalid credentials";
}
?>
<!doctype html><html><head><meta charset="utf-8"><title>Admin Login</title><link rel="stylesheet" href="<?= BASE_URL ?>/admin/css/style.css"></head>
<body>
<div class="login-box">
<h2>Admin Login</h2>
<?php if(isset($err)) echo "<p style='color:red;'>$err</p>"; ?>
<form method="post">
<input name="username" placeholder="username" required><br>
<input name="password" type="password" placeholder="password" required><br>
<button>Login</button>
</form>
</div>
</body></html>
