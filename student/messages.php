<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['user_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';

if($_SERVER['REQUEST_METHOD']==='POST'){
    $message = $_POST['message'];
    $stmt = $pdo->prepare("INSERT INTO messages (sender_type, sender_id, receiver_type, message) VALUES ('student', ?, 'admin', ?)");
    $stmt->execute([$_SESSION['user_id'], $message]);
    echo "<p style='color:green;'>Message sent</p>";
}
?>
<h2>Send Message to Admin</h2>
<form method="post">
  <textarea name="message" required></textarea><br>
  <button>Send</button>
</form>

<h3>My Sent Messages</h3>
<?php
$stmt = $pdo->prepare("SELECT * FROM messages WHERE sender_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($rows as $r) echo "<div><small>".h($r['created_at'])."</small><p>".h($r['message'])."</p></div>";
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php';
