<?php
require_once $_SERVER['DOCUMENT_ROOT'].'/school_management_system/config/config.php';
session_destroy();
header('Location: login.php');
