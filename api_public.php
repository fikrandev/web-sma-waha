<?php
require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/functions.php';

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

if ($action === 'submit_testimonial') {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
        exit;
    }

    initSession();
    if (isset($_SESSION['last_testimonial_ts']) && (time() - $_SESSION['last_testimonial_ts']) < 5) {
        http_response_code(429);
        echo json_encode(['success' => false, 'message' => 'Mohon tunggu beberapa detik sebelum mengirim testimoni lagi.']);
        exit;
    }

    $name = trim((string)($_POST['name'] ?? ''));
    $role = trim((string)($_POST['role'] ?? ''));
    $rating = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $message = trim((string)($_POST['message'] ?? ''));

    if (empty($name) || empty($role) || empty($message)) {
        echo json_encode(['success' => false, 'message' => 'Semua kolom wajib diisi.']);
        exit;
    }

    if (mb_strlen($name) > 100 || mb_strlen($role) > 100 || mb_strlen($message) > 1000) {
        echo json_encode(['success' => false, 'message' => 'Panjang teks melebihi batas yang diizinkan.']);
        exit;
    }

    // Auto generate initials (max 2 chars)
    $words = explode(' ', $name);
    $initials = '';
    foreach($words as $w) {
        if (!empty($w)) {
            $initials .= strtoupper($w[0]);
        }
        if (strlen($initials) >= 2) break;
    }

    try {
        $db = getDB();
        
        // Cek jumlah baris untuk sort_order
        $stmtCount = $db->query("SELECT MAX(sort_order) as max_sort FROM testimonials");
        $max_sort = $stmtCount->fetchColumn();
        $sort_order = $max_sort ? $max_sort + 1 : 1;
        
        // Simpan ke DB dengan is_active = 0, card_style default white
        $stmt = $db->prepare("INSERT INTO testimonials (name, initials, role, message, rating, card_style, sort_order, is_active) VALUES (?, ?, ?, ?, ?, 'white', ?, 0)");
        $stmt->execute([$name, $initials, $role, $message, $rating, $sort_order]);
        $_SESSION['last_testimonial_ts'] = time();

        echo json_encode(['success' => true, 'message' => 'Terima kasih! Testimoni Anda berhasil dikirim dan akan direview oleh admin sebelum ditampilkan.']);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal mengirim testimoni. Terjadi kesalahan server.']);
    }
    exit;
}

if ($action === 'get_gallery_photos') {
    $id = (int)($_GET['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode(['success' => false, 'message' => 'ID Galeri tidak valid.']);
        exit;
    }
    
    try {
        $db = getDB();
        
        $stmt = $db->prepare("SELECT * FROM gallery_items WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $gallery = $stmt->fetch();
        
        if (!$gallery) {
            echo json_encode(['success' => false, 'message' => 'Galeri tidak ditemukan.']);
            exit;
        }

        $stmtPhotos = $db->prepare("SELECT * FROM gallery_photos WHERE gallery_id = ? ORDER BY sort_order ASC, id ASC");
        $stmtPhotos->execute([$id]);
        $photos = $stmtPhotos->fetchAll();

        echo json_encode([
            'success' => true,
            'data' => [
                'gallery' => $gallery,
                'photos' => $photos
            ]
        ]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server.']);
    }
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action not found.']);
