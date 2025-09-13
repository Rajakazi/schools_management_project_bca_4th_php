<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';

$sent = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $msg = $_POST['message'] ?? '';
    $send_sms = isset($_POST['send_sms']) ? 1:0;

    $stmt = $pdo->prepare("INSERT INTO messages (sender_type, sender_id, receiver_type, message, sent_via_sms)
                           VALUES ('parent', NULL, 'admin', ?, ?)");
    $stmt->execute([$name.": ".$msg, $send_sms]);
    $sent = "Message submitted.";
    // optionally call send_sms(...) if integrated
}
?>
<h2>Contact</h2>
<?php if($sent) echo "<p style='color:green;'>$sent</p>"; ?>
<form method="post">
  <input name="name" placeholder="Your name" required><br>
  <input name="email" type="email" placeholder="Email" required><br>
  <textarea name="message" placeholder="Message" required></textarea><br>
  <label><input type="checkbox" name="send_sms"> Send SMS to admin</label><br>
  <button>Send</button>
</form>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
