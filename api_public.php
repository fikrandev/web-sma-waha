<?php
ob_start();
ini_set('display_errors', '0');

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? '';

if ($action === 'submit_testimonial') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        json_response(['success' => false, 'message' => 'Invalid request method.'], 405);
    }

    safe_session_start();
    if (isset($_SESSION['last_testimonial_ts']) && (time() - $_SESSION['last_testimonial_ts']) < 5) {
        json_response(['success' => false, 'message' => 'Mohon tunggu beberapa detik sebelum mengirim testimoni lagi.'], 429);
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $role = trim((string)($_POST['role'] ?? ''));
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $message = trim((string)($_POST['message'] ?? ''));

    if (empty($name) || empty($role) || empty($message)) {
        json_response(['success' => false, 'message' => 'Semua kolom wajib diisi.'], 400);
    }

    if (safe_strlen($name) > 100 || safe_strlen($role) > 100 || safe_strlen($message) > 1000) {
        json_response(['success' => false, 'message' => 'Panjang teks melebihi batas yang diizinkan.'], 400);
    }

    // Auto generate initials (max 2 chars)
    $words = explode(' ', $name);
    $initials = '';
    foreach ($words as $w) {
        if (!empty($w)) {
            $initials .= strtoupper($w[0]);
        }
        if (strlen($initials) >= 2) break;
    }
    if ($initials === '') $initials = 'U';

    $photoPath = null;
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $checkImg = validate_image_upload($_FILES['photo'], false, 3145728); // maks 3MB
        if (!$checkImg['ok']) {
            json_response(['success' => false, 'message' => 'Foto: ' . $checkImg['error']], 400);
        }
        $uploadDir = __DIR__ . '/assets/images/testimonials/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
        $filename = 'pub_testi_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
            $photoPath = 'assets/images/testimonials/' . $filename;
        }
    }

    try {
        ensure_website_schema();
        $db = getDB();
        
        // Cek jumlah baris untuk sort_order
        $stmtCount = $db->query("SELECT MAX(sort_order) as max_sort FROM testimonials");
        $max_sort = $stmtCount->fetchColumn();
        $sort_order = $max_sort ? ((int)$max_sort + 1) : 1;
        
        // Simpan ke DB dengan is_active = 0, card_style default white
        $stmt = $db->prepare("INSERT INTO testimonials (name, initials, photo_path, role, message, rating, card_style, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, 'white', ?, 0)");
        $stmt->execute([$name, $initials, $photoPath, $role, $message, $rating, $sort_order]);
        if (session_status() === PHP_SESSION_ACTIVE) {
            $_SESSION['last_testimonial_ts'] = time();
        }

        json_response(['success' => true, 'message' => 'Terima kasih! Testimoni Anda berhasil dikirim dan akan direview oleh admin sebelum ditampilkan.']);
    } catch (Throwable $e) {
        error_log("Submit testimonial error: " . $e->getMessage());
        json_response(['success' => false, 'message' => 'Gagal mengirim testimoni. Terjadi kesalahan server.'], 500);
    }
}

if ($action === 'get_gallery_photos') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        json_response(['success' => false, 'message' => 'ID Galeri tidak valid.'], 400);
    }
    
    try {
        $db = getDB();
        
        $stmt = $db->prepare("SELECT * FROM gallery_items WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $gallery = $stmt->fetch();
        
        if (!$gallery) {
            json_response(['success' => false, 'message' => 'Galeri tidak ditemukan.'], 404);
        }

        $stmtPhotos = $db->prepare("SELECT * FROM gallery_photos WHERE gallery_id = ? ORDER BY sort_order ASC, id ASC");
        $stmtPhotos->execute([$id]);
        $photos = $stmtPhotos->fetchAll();

        json_response([
            'success' => true,
            'data' => [
                'gallery' => $gallery,
                'photos' => $photos
            ]
        ]);
    } catch (Throwable $e) {
        error_log("Get gallery photos error: " . $e->getMessage());
        json_response(['success' => false, 'message' => 'Terjadi kesalahan server.'], 500);
    }
}

json_response(['success' => false, 'message' => 'Action not found.'], 404);
