<?php
require_once __DIR__ . '/../includes/config.php';
initSession();
session_destroy();
header('Location: ' . APP_URL . '/admin/login.php');
exit;
