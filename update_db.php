<?php
require_once __DIR__ . '/includes/config.php';
requireAuth();
$db = getDB();
$stmt = $db->query("SELECT * FROM testimonials");
header('Content-Type: text/plain; charset=utf-8');
print_r($stmt->fetchAll(PDO::FETCH_ASSOC));
