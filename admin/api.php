<?php
ob_start();
ini_set('display_errors', '0');

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
requireAuthAPI();

if (ob_get_length()) ob_clean();
header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$db = getDB();
ensure_website_schema();

try {
    if ($method === 'GET') {
        // GET DATA
        switch ($action) {
            case 'get_settings':
                $stmt = $db->query("SELECT setting_key, setting_value, setting_group FROM settings");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_stats':
                $stmt = $db->query("SELECT * FROM stats ORDER BY sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_marquee':
                $stmt = $db->query("SELECT * FROM marquee_items ORDER BY sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_about_features':
                $stmt = $db->query("SELECT * FROM about_features ORDER BY sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_about_cards':
                $stmt = $db->query("SELECT * FROM about_cards ORDER BY sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_programs':
                $stmt = $db->query("SELECT * FROM programs ORDER BY category, sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_testimonials':
                $stmt = $db->query("SELECT * FROM testimonials ORDER BY is_active ASC, id DESC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_gallery':
                $stmt = $db->query("SELECT g.*,
                    COALESCE(NULLIF(g.cover_photo, ''), (
                        SELECT gp.photo_path FROM gallery_photos gp
                        WHERE gp.gallery_id = g.id
                        ORDER BY gp.sort_order ASC, gp.id ASC
                        LIMIT 1
                    )) AS resolved_cover,
                    (SELECT COUNT(*) FROM gallery_photos gp WHERE gp.gallery_id = g.id) AS photo_count
                    FROM gallery_items g ORDER BY g.sort_order ASC, g.id ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_gallery_detail':
                $gallery_id = $_GET['id'] ?? '';
                $stmt = $db->prepare("SELECT * FROM gallery_items WHERE id = ?");
                $stmt->execute([$gallery_id]);
                $gallery = $stmt->fetch();
                
                $stmt_photos = $db->prepare("SELECT * FROM gallery_photos WHERE gallery_id = ? ORDER BY sort_order ASC, id ASC");
                $stmt_photos->execute([$gallery_id]);
                $photos = $stmt_photos->fetchAll();
                
                echo json_encode(['success' => true, 'data' => ['gallery' => $gallery, 'photos' => $photos]]);
                break;
            case 'get_messages':
                $stmt = $db->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_news':
                $stmt = $db->query("SELECT * FROM news ORDER BY created_at DESC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_news_detail':
                $news_id = $_GET['id'] ?? '';
                $stmt = $db->prepare("SELECT * FROM news WHERE id = ?");
                $stmt->execute([$news_id]);
                $news = $stmt->fetch();
                
                $stmt_photos = $db->prepare("SELECT * FROM news_photos WHERE news_id = ? ORDER BY sort_order ASC, id ASC");
                $stmt_photos->execute([$news_id]);
                $photos = $stmt_photos->fetchAll();
                
                echo json_encode(['success' => true, 'data' => ['news' => $news, 'photos' => $photos]]);
                break;
            case 'dashboard_stats':
                get_hero_banners();
                $msg_count = (int)$db->query("SELECT COUNT(*) FROM contact_messages WHERE is_read = 0")->fetchColumn();
                $total_messages = (int)$db->query("SELECT COUNT(*) FROM contact_messages")->fetchColumn();
                $prog_count = (int)$db->query("SELECT COUNT(*) FROM programs")->fetchColumn();
                $testi_count = (int)$db->query("SELECT COUNT(*) FROM testimonials")->fetchColumn();
                $pending_testi = (int)$db->query("SELECT COUNT(*) FROM testimonials WHERE is_active = 0")->fetchColumn();
                $gallery_count = (int)$db->query("SELECT COUNT(*) FROM gallery_items")->fetchColumn();
                $news_count = (int)$db->query("SELECT COUNT(*) FROM news")->fetchColumn();
                $banner_count = (int)$db->query("SELECT COUNT(*) FROM hero_banners")->fetchColumn();
                $recent_messages = $db->query("SELECT id, name, email, wa, message, is_read, created_at FROM contact_messages ORDER BY created_at DESC LIMIT 5")->fetchAll();
                $pending_list = $db->query("SELECT id, name, initials, photo_path, role, message, rating FROM testimonials WHERE is_active = 0 ORDER BY id DESC LIMIT 5")->fetchAll();
                echo json_encode(['success' => true, 'data' => [
                    'unread_messages' => $msg_count,
                    'total_messages' => $total_messages,
                    'total_programs' => $prog_count,
                    'total_testimonials' => $testi_count,
                    'pending_testimonials' => $pending_testi,
                    'total_gallery' => $gallery_count,
                    'total_news' => $news_count,
                    'total_banners' => $banner_count,
                    'recent_messages' => $recent_messages,
                    'pending_testimonials_list' => $pending_list
                ]]);
                break;
            case 'get_admin_profile':
                $stmt = $db->prepare("SELECT id, username, name, created_at, updated_at FROM admins WHERE id = ? LIMIT 1");
                $stmt->execute([$_SESSION['admin_id']]);
                echo json_encode(['success' => true, 'data' => $stmt->fetch()]);
                break;
            case 'get_banners':
                get_hero_banners();
                $stmt = $db->query("SELECT * FROM hero_banners ORDER BY sort_order ASC, id ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_socials':
                get_social_links();
                $stmt = $db->query("SELECT *, platform AS name FROM social_links ORDER BY sort_order ASC, id ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            case 'get_contact_info':
                $stmt = $db->query("SELECT * FROM contact_info ORDER BY sort_order ASC");
                echo json_encode(['success' => true, 'data' => $stmt->fetchAll()]);
                break;
            default:
                echo json_encode(['success' => false, 'message' => 'Action not found']);
        }
    } 
    elseif ($method === 'POST') {
        $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
        if (!verifyCsrfToken($csrfHeader)) {
            http_response_code(403);
            echo json_encode(['success' => false, 'message' => 'Token keamanan (CSRF) tidak valid. Muat ulang halaman.']);
            exit;
        }

        $isMultipart = strpos($_SERVER['CONTENT_TYPE'] ?? '', 'multipart/form-data') !== false;
        $input = $isMultipart ? $_POST : (json_decode(file_get_contents('php://input'), true) ?: $_POST);
        
        switch ($action) {
            case 'update_settings':
                $db->beginTransaction();
                $stmt = $db->prepare("UPDATE settings SET setting_value = ? WHERE setting_key = ?");
                
                if (!empty($_FILES)) {
                    $uploadDir = __DIR__ . '/../assets/images/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    
                    foreach (['logo', 'favicon'] as $fileKey) {
                        if (isset($_FILES[$fileKey]) && $_FILES[$fileKey]['error'] !== UPLOAD_ERR_NO_FILE) {
                            $checkImg = validate_image_upload($_FILES[$fileKey], $fileKey === 'favicon');
                            if (!$checkImg['ok']) {
                                $db->rollBack();
                                http_response_code(400);
                                echo json_encode(['success' => false, 'message' => ucfirst($fileKey) . ': ' . $checkImg['error']]);
                                exit;
                            }
                            $filename = $fileKey . '_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                            $targetPath = $uploadDir . $filename;
                            if (move_uploaded_file($_FILES[$fileKey]['tmp_name'], $targetPath)) {
                                $input[$fileKey] = 'assets/images/' . $filename;
                            }
                        }
                    }
                }

                if (isset($input['google_maps_embed']) && trim($input['google_maps_embed']) !== '') {
                    $embed = trim($input['google_maps_embed']);
                    if (!preg_match('/^<iframe\s[^>]*src="https:\/\/(www\.)?google\.com\/maps\/embed[^"]*"[^>]*><\/iframe>$/i', $embed)) {
                        $db->rollBack();
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Kode embed peta harus berupa iframe resmi dari Google Maps (https://www.google.com/maps/embed...).']);
                        exit;
                    }
                }

                foreach ($input as $key => $value) {
                    if ($key !== 'action' && $key !== 'csrf_token') {
                        // Check if key exists in DB first, if not, INSERT it.
                        $check = $db->prepare("SELECT setting_key FROM settings WHERE setting_key = ?");
                        $check->execute([$key]);
                        if ($check->fetch()) {
                            $stmt->execute([$value, $key]);
                        } else {
                            $insert = $db->prepare("INSERT INTO settings (setting_key, setting_value, setting_group) VALUES (?, ?, 'general')");
                            $insert->execute([$key, $value]);
                        }
                    }
                }
                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Pengaturan berhasil disimpan.']);
                break;

            case 'update_stat':
                $stmt = $db->prepare("UPDATE stats SET stat_label=?, stat_value=? WHERE id=?");
                $stmt->execute([$input['stat_label'], $input['stat_value'], $input['id']]);
                echo json_encode(['success' => true, 'message' => 'Statistik berhasil diperbarui.']);
                break;

            case 'save_stat':
                $id = $input['id'] ?? '';
                $label = trim($input['stat_label'] ?? '');
                $value = intval($input['stat_value'] ?? 0);
                $sort_order = intval($input['sort_order'] ?? 0);
                if (empty($id)) {
                    $stat_key = generate_slug($label ?: 'stat') . '_' . time();
                    $stmt = $db->prepare("INSERT INTO stats (stat_key, stat_value, stat_label, sort_order) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$stat_key, $value, $label, $sort_order]);
                } else {
                    $stmt = $db->prepare("UPDATE stats SET stat_label=?, stat_value=?, sort_order=? WHERE id=?");
                    $stmt->execute([$label, $value, $sort_order, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Statistik berhasil disimpan.']);
                break;

            case 'delete_stat':
                $stmt = $db->prepare("DELETE FROM stats WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Statistik berhasil dihapus.']);
                break;

            case 'save_marquee':
                $id = $input['id'] ?? '';
                $icon = $input['icon'] ?? 'award';
                $icon_color = $input['icon_color'] ?? 'text-amber-500';
                $text = trim($input['text'] ?? '');
                $sort_order = intval($input['sort_order'] ?? 0);
                $is_active = isset($input['is_active']) ? (int)$input['is_active'] : 1;
                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO marquee_items (icon, icon_color, text, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$icon, $icon_color, $text, $sort_order, $is_active]);
                } else {
                    $stmt = $db->prepare("UPDATE marquee_items SET icon=?, icon_color=?, text=?, sort_order=?, is_active=? WHERE id=?");
                    $stmt->execute([$icon, $icon_color, $text, $sort_order, $is_active, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Item marquee berhasil disimpan.']);
                break;

            case 'delete_marquee':
                $stmt = $db->prepare("DELETE FROM marquee_items WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Item marquee berhasil dihapus.']);
                break;

            case 'save_about_feature':
                $id = $input['id'] ?? '';
                $icon = $input['icon'] ?? 'target';
                $icon_style = $input['icon_style'] ?? 'gold';
                $title = trim($input['title'] ?? '');
                $description = trim($input['description'] ?? '');
                $sort_order = intval($input['sort_order'] ?? 0);
                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO about_features (icon, icon_style, title, description, sort_order) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$icon, $icon_style, $title, $description, $sort_order]);
                } else {
                    $stmt = $db->prepare("UPDATE about_features SET icon=?, icon_style=?, title=?, description=?, sort_order=? WHERE id=?");
                    $stmt->execute([$icon, $icon_style, $title, $description, $sort_order, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Fitur unggulan berhasil disimpan.']);
                break;

            case 'delete_about_feature':
                $stmt = $db->prepare("DELETE FROM about_features WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Fitur unggulan berhasil dihapus.']);
                break;

            case 'change_password':
                $adminId = (int)$_SESSION['admin_id'];
                $displayName = trim((string)($input['name'] ?? ''));
                $currentPassword = (string)($input['current_password'] ?? '');
                $newPassword = (string)($input['new_password'] ?? '');
                $confirmPassword = (string)($input['confirm_password'] ?? '');

                $stmt = $db->prepare("SELECT id, name, password FROM admins WHERE id = ? LIMIT 1");
                $stmt->execute([$adminId]);
                $admin = $stmt->fetch();
                if (!$admin) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Akun admin tidak ditemukan.']);
                    exit;
                }

                if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Password lama, password baru, dan konfirmasi wajib diisi.']);
                    exit;
                }

                if (!password_verify($currentPassword, $admin['password'])) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Password lama tidak sesuai.']);
                    exit;
                }

                if (strlen($newPassword) < 6) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Password baru minimal 6 karakter.']);
                    exit;
                }

                if ($newPassword !== $confirmPassword) {
                    http_response_code(400);
                    echo json_encode(['success' => false, 'message' => 'Konfirmasi password baru tidak cocok.']);
                    exit;
                }

                $finalName = $displayName !== '' ? $displayName : $admin['name'];
                $hashed = password_hash($newPassword, PASSWORD_DEFAULT);
                $up = $db->prepare("UPDATE admins SET name = ?, password = ? WHERE id = ?");
                $up->execute([$finalName, $hashed, $adminId]);
                $_SESSION['admin_name'] = $finalName;

                echo json_encode(['success' => true, 'message' => 'Password admin berhasil diperbarui.']);
                break;

            case 'save_program':
                $id = $input['id'] ?? '';
                $photoPath = $input['existing_photo'] ?? null;
                $removePhoto = !empty($input['remove_photo']);

                if ($removePhoto && !empty($photoPath)) {
                    safe_unlink_relative($photoPath);
                    $photoPath = null;
                }

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $checkImg = validate_image_upload($_FILES['photo']);
                    if (!$checkImg['ok']) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Foto Program: ' . $checkImg['error']]);
                        exit;
                    }
                    $uploadDir = __DIR__ . '/../assets/images/programs/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $filename = 'prog_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                        if (!empty($photoPath)) safe_unlink_relative($photoPath);
                        $photoPath = 'assets/images/programs/' . $filename;
                    }
                }

                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO programs (category, icon, emoji, icon_bg, icon_color, title, description, photo_path, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$input['category'] ?? 'akademik', $input['icon'] ?? '', $input['emoji'] ?? '', $input['icon_bg'] ?? 'bg-blue-50', $input['icon_color'] ?? 'text-royal', $input['title'] ?? '', $input['description'] ?? '', $photoPath, $input['sort_order'] ?? 0, 1]);
                } else {
                    $stmt = $db->prepare("UPDATE programs SET category=?, icon=?, emoji=?, icon_bg=?, icon_color=?, title=?, description=?, photo_path=?, sort_order=? WHERE id=?");
                    $stmt->execute([$input['category'] ?? 'akademik', $input['icon'] ?? '', $input['emoji'] ?? '', $input['icon_bg'] ?? 'bg-blue-50', $input['icon_color'] ?? 'text-royal', $input['title'] ?? '', $input['description'] ?? '', $photoPath, $input['sort_order'] ?? 0, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Program berhasil disimpan.']);
                break;

            case 'delete_program':
                $old = $db->prepare("SELECT photo_path FROM programs WHERE id=?");
                $old->execute([$input['id']]);
                $oldRow = $old->fetch();
                if ($oldRow && !empty($oldRow['photo_path'])) safe_unlink_relative($oldRow['photo_path']);

                $stmt = $db->prepare("DELETE FROM programs WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Program berhasil dihapus.']);
                break;

            case 'save_contact_info':
                if (empty($input['id'])) {
                    $stmt = $db->prepare("INSERT INTO contact_info (icon, icon_style, label, value, sort_order) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$input['icon'], $input['icon_style'], $input['label'], $input['value'], $input['sort_order'] ?? 0]);
                } else {
                    $stmt = $db->prepare("UPDATE contact_info SET icon=?, icon_style=?, label=?, value=?, sort_order=?, updated_at=CURRENT_TIMESTAMP WHERE id=?");
                    $stmt->execute([$input['icon'], $input['icon_style'], $input['label'], $input['value'], $input['sort_order'] ?? 0, $input['id']]);
                }
                echo json_encode(['success' => true, 'message' => 'Info Kontak berhasil disimpan.']);
                break;

            case 'delete_contact_info':
                $stmt = $db->prepare("DELETE FROM contact_info WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Info Kontak berhasil dihapus.']);
                break;

            case 'save_testimonial':
                $id = $input['id'] ?? '';
                $is_active = isset($input['is_active']) ? (int)$input['is_active'] : 1;
                $photoPath = $input['existing_photo'] ?? null;
                $removePhoto = !empty($input['remove_photo']);

                if ($removePhoto && !empty($photoPath)) {
                    safe_unlink_relative($photoPath);
                    $photoPath = null;
                }

                if (isset($_FILES['photo']) && $_FILES['photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $checkImg = validate_image_upload($_FILES['photo']);
                    if (!$checkImg['ok']) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Foto Testimoni: ' . $checkImg['error']]);
                        exit;
                    }
                    $uploadDir = __DIR__ . '/../assets/images/testimonials/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $filename = 'testi_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadDir . $filename)) {
                        if (!empty($photoPath)) safe_unlink_relative($photoPath);
                        $photoPath = 'assets/images/testimonials/' . $filename;
                    }
                }

                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO testimonials (name, initials, photo_path, role, message, rating, card_style, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$input['name'] ?? '', $input['initials'] ?? '', $photoPath, $input['role'] ?? '', $input['message'] ?? '', $input['rating'] ?? 5, $input['card_style'] ?? 'white', $input['sort_order'] ?? 0, $is_active]);
                } else {
                    $stmt = $db->prepare("UPDATE testimonials SET name=?, initials=?, photo_path=?, role=?, message=?, rating=?, card_style=?, sort_order=?, is_active=? WHERE id=?");
                    $stmt->execute([$input['name'] ?? '', $input['initials'] ?? '', $photoPath, $input['role'] ?? '', $input['message'] ?? '', $input['rating'] ?? 5, $input['card_style'] ?? 'white', $input['sort_order'] ?? 0, $is_active, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Testimoni berhasil disimpan.']);
                break;

            case 'delete_testimonial':
                $old = $db->prepare("SELECT photo_path FROM testimonials WHERE id=?");
                $old->execute([$input['id']]);
                $oldRow = $old->fetch();
                if ($oldRow && !empty($oldRow['photo_path'])) safe_unlink_relative($oldRow['photo_path']);

                $stmt = $db->prepare("DELETE FROM testimonials WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Testimoni berhasil dihapus.']);
                break;

            case 'toggle_testimonial_status':
                $id = (int)($input['id'] ?? 0);
                $is_active = !empty($input['is_active']) ? 1 : 0;
                $stmt = $db->prepare("UPDATE testimonials SET is_active=? WHERE id=?");
                $stmt->execute([$is_active, $id]);
                echo json_encode([
                    'success' => true,
                    'message' => $is_active ? 'Testimoni berhasil diposting ke website.' : 'Testimoni disembunyikan dari website.'
                ]);
                break;

            case 'save_gallery':
                $id = $input['id'] ?? '';
                $coverPhoto = $input['existing_cover'] ?? null;
                $removeCover = !empty($input['remove_cover']);

                if ($removeCover) {
                    $coverPhoto = null;
                }

                if (isset($_FILES['cover_photo']) && $_FILES['cover_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $checkImg = validate_image_upload($_FILES['cover_photo']);
                    if (!$checkImg['ok']) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Cover Galeri: ' . $checkImg['error']]);
                        exit;
                    }
                    $uploadDir = __DIR__ . '/../assets/images/gallery/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                    $filename = 'cover_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                    if (move_uploaded_file($_FILES['cover_photo']['tmp_name'], $uploadDir . $filename)) {
                        $coverPhoto = 'assets/images/gallery/' . $filename;
                    }
                }

                $icon = !empty($input['icon']) ? $input['icon'] : 'camera';
                $gradientFrom = !empty($input['gradient_from']) ? $input['gradient_from'] : 'from-royal';
                $gradientTo = !empty($input['gradient_to']) ? $input['gradient_to'] : 'to-blue-600';
                $textColor = !empty($input['text_color']) ? $input['text_color'] : 'text-white';
                $iconColor = !empty($input['icon_color']) ? $input['icon_color'] : 'text-yellow-400';
                $subtitleColor = !empty($input['subtitle_color']) ? $input['subtitle_color'] : 'text-blue-200';

                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO gallery_items (icon, title, subtitle, cover_photo, gradient_from, gradient_to, text_color, icon_color, subtitle_color, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([$icon, $input['title'] ?? '', $input['subtitle'] ?? '', $coverPhoto, $gradientFrom, $gradientTo, $textColor, $iconColor, $subtitleColor, $input['sort_order'] ?? 0]);
                } else {
                    $stmt = $db->prepare("UPDATE gallery_items SET icon=?, title=?, subtitle=?, cover_photo=?, gradient_from=?, gradient_to=?, text_color=?, icon_color=?, subtitle_color=?, sort_order=? WHERE id=?");
                    $stmt->execute([$icon, $input['title'] ?? '', $input['subtitle'] ?? '', $coverPhoto, $gradientFrom, $gradientTo, $textColor, $iconColor, $subtitleColor, $input['sort_order'] ?? 0, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Galeri berhasil disimpan.']);
                break;

            case 'set_gallery_cover':
                $galleryId = (int)($input['gallery_id'] ?? 0);
                $photoId = (int)($input['photo_id'] ?? 0);
                $stmt = $db->prepare("SELECT photo_path FROM gallery_photos WHERE id = ? AND gallery_id = ?");
                $stmt->execute([$photoId, $galleryId]);
                $photo = $stmt->fetch();
                if (!$photo) {
                    http_response_code(404);
                    echo json_encode(['success' => false, 'message' => 'Foto tidak ditemukan dalam galeri ini.']);
                    exit;
                }
                $up = $db->prepare("UPDATE gallery_items SET cover_photo = ? WHERE id = ?");
                $up->execute([$photo['photo_path'], $galleryId]);
                echo json_encode(['success' => true, 'message' => 'Foto berhasil dijadikan cover galeri.', 'cover_photo' => $photo['photo_path']]);
                break;

            case 'delete_gallery':
                $stmt = $db->prepare("DELETE FROM gallery_items WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Galeri berhasil dihapus.']);
                break;

            case 'save_about_card':
                $id = $input['id'] ?? '';
                $icon = $input['icon'] ?? '';
                $value = $input['value'] ?? '';
                $label = $input['label'] ?? '';
                $card_style = $input['card_style'] ?? 'blue';
                $sort_order = $input['sort_order'] ?? 0;
                
                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO about_cards (icon, value, label, card_style, sort_order) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$icon, $value, $label, $card_style, $sort_order]);
                } else {
                    $stmt = $db->prepare("UPDATE about_cards SET icon=?, value=?, label=?, card_style=?, sort_order=? WHERE id=?");
                    $stmt->execute([$icon, $value, $label, $card_style, $sort_order, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Kartu Info berhasil disimpan.']);
                break;

            case 'delete_about_card':
                $stmt = $db->prepare("DELETE FROM about_cards WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Kartu Info berhasil dihapus.']);
                break;

            case 'mark_message_read':
                $stmt = $db->prepare("UPDATE contact_messages SET is_read=1 WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true]);
                break;

            case 'delete_message':
                $stmt = $db->prepare("DELETE FROM contact_messages WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Pesan dihapus.']);
                break;
                
            case 'save_news':
                $db->beginTransaction();
                $title = $input['title'] ?? '';
                $category = $input['category'] ?? 'Berita';
                $content = $input['content'] ?? '';
                $slug = generate_slug($title);
                
                $check_slug = $db->prepare("SELECT id FROM news WHERE slug = ? AND id != ?");
                $check_id = $input['id'] ?? 0;
                $check_slug->execute([$slug, $check_id]);
                if ($check_slug->fetch()) {
                    $slug .= '-' . time();
                }

                $uploadDir = __DIR__ . '/../assets/images/news/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $thumbnailPath = $input['existing_thumbnail'] ?? NULL;
                if (isset($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $checkImg = validate_image_upload($_FILES['thumbnail']);
                    if (!$checkImg['ok']) {
                        $db->rollBack();
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Thumbnail: ' . $checkImg['error']]);
                        exit;
                    }
                    $filename = 'thumb_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                    $targetPath = $uploadDir . $filename;
                    if (move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetPath)) {
                        $thumbnailPath = 'assets/images/news/' . $filename;
                    }
                }

                if (empty($input['id'])) {
                    $stmt = $db->prepare("INSERT INTO news (title, slug, category, thumbnail, content, views) VALUES (?, ?, ?, ?, ?, 0)");
                    $stmt->execute([$title, $slug, $category, $thumbnailPath, $content]);
                } else {
                    $news_id = $input['id'];
                    $stmt = $db->prepare("UPDATE news SET title=?, slug=?, category=?, thumbnail=?, content=? WHERE id=?");
                    $stmt->execute([$title, $slug, $category, $thumbnailPath, $content, $news_id]);
                }

                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Berita berhasil disimpan.']);
                break;

            case 'save_news_gallery':
                $db->beginTransaction();
                $news_id = $_POST['news_id'] ?? 0;
                
                $stmt_news = $db->prepare("SELECT title, category FROM news WHERE id = ?");
                $stmt_news->execute([$news_id]);
                $news_item = $stmt_news->fetch();
                if (!$news_item) {
                    $db->rollBack();
                    echo json_encode(['success' => false, 'message' => 'Berita tidak ditemukan.']);
                    exit;
                }
                
                $default_caption = $news_item['category'] . ' - ' . $news_item['title'];

                $existing_photos = json_decode($_POST['existing_photos_json'] ?? '[]', true);
                $existing_ids = [];
                
                foreach ($existing_photos as $ep) {
                    if (!empty($ep['id'])) {
                        $existing_ids[] = (int)$ep['id'];
                        $cap = trim($ep['caption']);
                        if (empty($cap)) {
                            $cap = $default_caption;
                        }
                        $stmt_up = $db->prepare("UPDATE news_photos SET caption = ? WHERE id = ? AND news_id = ?");
                        $stmt_up->execute([$cap, $ep['id'], $news_id]);
                    }
                }

                if (empty($existing_ids)) {
                    $stmt_del = $db->prepare("DELETE FROM news_photos WHERE news_id = ?");
                    $stmt_del->execute([$news_id]);
                } else {
                    $placeholders = implode(',', array_fill(0, count($existing_ids), '?'));
                    $stmt_del = $db->prepare("DELETE FROM news_photos WHERE news_id = ? AND id NOT IN ($placeholders)");
                    $stmt_del->execute(array_merge([$news_id], $existing_ids));
                }

                $uploadDir = __DIR__ . '/../assets/images/news/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                if (!empty($_FILES['photos']['name'][0])) {
                    $captions = $_POST['captions'] ?? [];
                    foreach ($_FILES['photos']['name'] as $index => $name) {
                        $singleFile = [
                            'name' => $_FILES['photos']['name'][$index],
                            'tmp_name' => $_FILES['photos']['tmp_name'][$index],
                            'error' => $_FILES['photos']['error'][$index],
                            'size' => $_FILES['photos']['size'][$index] ?? 0,
                        ];
                        $checkImg = validate_image_upload($singleFile);
                        if ($checkImg['ok']) {
                            $filename = 'photo_' . $news_id . '_' . time() . '_' . $index . '_' . bin2hex(random_bytes(2)) . '.' . $checkImg['ext'];
                            $targetPath = $uploadDir . $filename;
                            if (move_uploaded_file($singleFile['tmp_name'], $targetPath)) {
                                $photoPath = 'assets/images/news/' . $filename;
                                $caption = trim($captions[$index] ?? '');
                                if (empty($caption)) {
                                    $caption = $default_caption;
                                }
                                
                                $stmt_photo = $db->prepare("INSERT INTO news_photos (news_id, photo_path, caption) VALUES (?, ?, ?)");
                                $stmt_photo->execute([$news_id, $photoPath, $caption]);
                            }
                        }
                    }
                }

                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Galeri foto berhasil disimpan.']);
                break;

            case 'save_gallery_photos':
                $db->beginTransaction();
                $gallery_id = $_POST['gallery_id'] ?? 0;
                
                $stmt_gal = $db->prepare("SELECT title FROM gallery_items WHERE id = ?");
                $stmt_gal->execute([$gallery_id]);
                $gal_item = $stmt_gal->fetch();
                if (!$gal_item) {
                    $db->rollBack();
                    echo json_encode(['success' => false, 'message' => 'Galeri tidak ditemukan.']);
                    exit;
                }
                
                $default_caption = $gal_item['title'];

                $existing_photos = json_decode($_POST['existing_photos_json'] ?? '[]', true);
                $existing_ids = [];
                
                foreach ($existing_photos as $ep) {
                    if (!empty($ep['id'])) {
                        $existing_ids[] = (int)$ep['id'];
                        $cap = trim($ep['caption']);
                        if (empty($cap)) {
                            $cap = $default_caption;
                        }
                        $stmt_up = $db->prepare("UPDATE gallery_photos SET caption = ? WHERE id = ? AND gallery_id = ?");
                        $stmt_up->execute([$cap, $ep['id'], $gallery_id]);
                    }
                }

                if (empty($existing_ids)) {
                    $stmt_del = $db->prepare("DELETE FROM gallery_photos WHERE gallery_id = ?");
                    $stmt_del->execute([$gallery_id]);
                } else {
                    $placeholders = implode(',', array_fill(0, count($existing_ids), '?'));
                    $stmt_del = $db->prepare("DELETE FROM gallery_photos WHERE gallery_id = ? AND id NOT IN ($placeholders)");
                    $stmt_del->execute(array_merge([$gallery_id], $existing_ids));
                }

                $uploadDir = __DIR__ . '/../assets/images/gallery/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                if (!empty($_FILES['photos']['name'][0])) {
                    $captions = $_POST['captions'] ?? [];
                    foreach ($_FILES['photos']['name'] as $index => $name) {
                        $singleFile = [
                            'name' => $_FILES['photos']['name'][$index],
                            'tmp_name' => $_FILES['photos']['tmp_name'][$index],
                            'error' => $_FILES['photos']['error'][$index],
                            'size' => $_FILES['photos']['size'][$index] ?? 0,
                        ];
                        $checkImg = validate_image_upload($singleFile);
                        if ($checkImg['ok']) {
                            $filename = 'gallery_' . $gallery_id . '_' . time() . '_' . $index . '_' . bin2hex(random_bytes(2)) . '.' . $checkImg['ext'];
                            $targetPath = $uploadDir . $filename;
                            if (move_uploaded_file($singleFile['tmp_name'], $targetPath)) {
                                $photoPath = 'assets/images/gallery/' . $filename;
                                $caption = trim($captions[$index] ?? '');
                                if (empty($caption)) {
                                    $caption = $default_caption;
                                }
                                
                                $stmt_photo = $db->prepare("INSERT INTO gallery_photos (gallery_id, photo_path, caption) VALUES (?, ?, ?)");
                                $stmt_photo->execute([$gallery_id, $photoPath, $caption]);
                            }
                        }
                    }
                }

                $db->commit();
                echo json_encode(['success' => true, 'message' => 'Foto galeri berhasil disimpan.']);
                break;

            case 'save_banner':
                get_hero_banners();
                $id = $input['id'] ?? '';
                $title = $input['title'] ?? '';
                $sort_order = intval($input['sort_order'] ?? 0);
                
                $uploadDir = __DIR__ . '/../uploads/banners/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                $photoPath = '';
                if (isset($_FILES['banner_photo']) && $_FILES['banner_photo']['error'] !== UPLOAD_ERR_NO_FILE) {
                    $checkImg = validate_image_upload($_FILES['banner_photo']);
                    if (!$checkImg['ok']) {
                        http_response_code(400);
                        echo json_encode(['success' => false, 'message' => 'Banner: ' . $checkImg['error']]);
                        exit;
                    }
                    $filename = 'banner_' . time() . '_' . bin2hex(random_bytes(3)) . '.' . $checkImg['ext'];
                    $targetPath = $uploadDir . $filename;
                    if (move_uploaded_file($_FILES['banner_photo']['tmp_name'], $targetPath)) {
                        $photoPath = 'uploads/banners/' . $filename;
                    }
                }

                if (empty($id)) {
                    if (empty($photoPath)) {
                        echo json_encode(['success' => false, 'message' => 'Foto banner wajib diunggah untuk banner baru.']);
                        exit;
                    }
                    $stmt = $db->prepare("INSERT INTO hero_banners (photo_path, title, sort_order) VALUES (?, ?, ?)");
                    $stmt->execute([$photoPath, $title, $sort_order]);
                } else {
                    if (!empty($photoPath)) {
                        // Delete old file if exists
                        $old_stmt = $db->prepare("SELECT photo_path FROM hero_banners WHERE id = ?");
                        $old_stmt->execute([$id]);
                        $old_row = $old_stmt->fetch();
                        if ($old_row && !empty($old_row['photo_path'])) {
                            safe_unlink_relative($old_row['photo_path']);
                        }

                        $stmt = $db->prepare("UPDATE hero_banners SET photo_path=?, title=?, sort_order=? WHERE id=?");
                        $stmt->execute([$photoPath, $title, $sort_order, $id]);
                    } else {
                        $stmt = $db->prepare("UPDATE hero_banners SET title=?, sort_order=? WHERE id=?");
                        $stmt->execute([$title, $sort_order, $id]);
                    }
                }
                echo json_encode(['success' => true, 'message' => 'Banner berhasil disimpan.']);
                break;

            case 'delete_banners':
                // Fetch photo path to delete from disk
                $stmt_fetch = $db->prepare("SELECT photo_path FROM hero_banners WHERE id = ?");
                $stmt_fetch->execute([$input['id']]);
                $row = $stmt_fetch->fetch();
                if ($row && !empty($row['photo_path'])) {
                    safe_unlink_relative($row['photo_path']);
                }

                $stmt = $db->prepare("DELETE FROM hero_banners WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Banner berhasil dihapus.']);
                break;

            case 'save_social':
                get_social_links(); // Ensure table exists!
                $id = $input['id'] ?? $_POST['id'] ?? '';
                $platform = $input['name'] ?? $_POST['name'] ?? '';
                $icon = $input['icon'] ?? $_POST['icon'] ?? '';
                $url = $input['url'] ?? $_POST['url'] ?? '';
                $sort_order = intval($input['sort_order'] ?? $_POST['sort_order'] ?? 0);
                $is_active = isset($input['is_active']) ? (int)$input['is_active'] : (isset($_POST['is_active']) ? (int)$_POST['is_active'] : 1);
                
                if (empty($id)) {
                    $stmt = $db->prepare("INSERT INTO social_links (platform, icon, url, sort_order, is_active) VALUES (?, ?, ?, ?, ?)");
                    $stmt->execute([$platform, $icon, $url, $sort_order, $is_active]);
                } else {
                    $stmt = $db->prepare("UPDATE social_links SET platform=?, icon=?, url=?, sort_order=?, is_active=? WHERE id=?");
                    $stmt->execute([$platform, $icon, $url, $sort_order, $is_active, $id]);
                }
                echo json_encode(['success' => true, 'message' => 'Media sosial berhasil disimpan.']);
                break;

            case 'delete_socials':
                $stmt = $db->prepare("DELETE FROM social_links WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Media sosial berhasil dihapus.']);
                break;

            case 'delete_news':
                $stmt = $db->prepare("DELETE FROM news WHERE id=?");
                $stmt->execute([$input['id']]);
                echo json_encode(['success' => true, 'message' => 'Berita berhasil dihapus.']);
                break;
                
            default:
                echo json_encode(['success' => false, 'message' => 'Action not found']);
        }
    }
} catch (Throwable $e) {
    if ($db->inTransaction()) $db->rollBack();
    error_log("Admin API Error: " . $e->getMessage());
    if (ob_get_length()) ob_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan pada server. Silakan coba lagi.']);
}
