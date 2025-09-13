<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
if(!isset($_SESSION['admin_id'])) header('Location: login.php');
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/header.php';
include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/navbar.php';

$rows = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<h2>Messages</h2>
<table>
<tr><th>From</th><th>Type</th><th>Message</th><th>At</th></tr>
<?php foreach($rows as $r) echo "<tr><td>".h($r['sender_id'])."</td><td>".h($r['sender_type'])."</td><td>".h($r['message'])."</td><td>".h($r['created_at'])."</td></tr>"; ?>
</table>
<?php include_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/includes/footer.php'; ?>
