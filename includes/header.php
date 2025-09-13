<?php
// includes/header.php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>School Management</title>
  <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body>
<header>
  <div class="topbar">
    <a href="<?= BASE_URL ?>/public/index.php">Home</a> |
    <a href="<?= BASE_URL ?>/public/about.php">About</a> |
    <a href="<?= BASE_URL ?>/public/contact.php">Contact</a>
  </div>
</header>
<main>
