<?php
/**
 * API: Contact form handler
 * Receives POST JSON and saves to contact_messages table
 */
ob_start();
ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    json_response(['success' => false, 'message' => 'Method not allowed'], 405);
}

safe_session_start();
if (isset($_SESSION['last_contact_ts']) && (time() - $_SESSION['last_contact_ts']) < 5) {
    json_response(['success' => false, 'message' => 'Mohon tunggu beberapa detik sebelum mengirim pesan lagi.'], 429);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    $input = $_POST;
}

$name = isset($input['name']) ? trim((string)$input['name']) : '';
$email = isset($input['email']) ? trim((string)$input['email']) : '';
$wa = isset($input['wa']) ? trim((string)$input['wa']) : '';
$message = isset($input['message']) ? trim((string)$input['message']) : '';

if (empty($name) || empty($email) || empty($wa) || empty($message)) {
    json_response(['success' => false, 'message' => 'Semua field harus diisi.'], 400);
}

if (safe_strlen($name) > 100 || safe_strlen($email) > 100 || safe_strlen($wa) > 50 || safe_strlen($message) > 2000) {
    json_response(['success' => false, 'message' => 'Panjang teks melebihi batas yang diizinkan.'], 400);
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    json_response(['success' => false, 'message' => 'Format email tidak valid.'], 400);
}

try {
    $db = getDB();
    $stmt = $db->prepare("INSERT INTO contact_messages (name, email, wa, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $wa, $message]);
    if (session_status() === PHP_SESSION_ACTIVE) {
        $_SESSION['last_contact_ts'] = time();
    }
    json_response(['success' => true, 'message' => 'Pesan berhasil dikirim!']);
} catch (Throwable $e) {
    error_log("Contact form error: " . $e->getMessage());
    json_response(['success' => false, 'message' => 'Terjadi kesalahan. Coba lagi nanti.'], 500);
}
