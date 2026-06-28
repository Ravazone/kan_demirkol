<?php

require_once __DIR__ . '/../includes/bootstrap.php';
require_once __DIR__ . '/../includes/auth.php';

header('Content-Type: application/json; charset=utf-8');

if (!admin_is_logged_in()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Oturum gerekli.']);
    exit;
}

if (!admin_verify_csrf($_POST['csrf'] ?? null)) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'Geçersiz oturum.']);
    exit;
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Dosya yüklenemedi.']);
    exit;
}

$file = $_FILES['file'];
$allowed = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($file['tmp_name']);

if (!in_array($mime, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Sadece görsel dosyaları kabul edilir.']);
    exit;
}

$ext = 'jpg';
if ($mime === 'image/png') {
    $ext = 'png';
} elseif ($mime === 'image/webp') {
    $ext = 'webp';
} elseif ($mime === 'image/gif') {
    $ext = 'gif';
}

require_once SITE_ROOT . '/includes/uploads.php';

$folder = sanitize_upload_folder($_POST['folder'] ?? '');
$dir = uploads_subdir($folder);

if (!is_dir($dir) && !mkdir($dir, 0755, true)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Yükleme klasörü oluşturulamadı.']);
    exit;
}

$name = date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$target = $dir . '/' . $name;

if (!move_uploaded_file($file['tmp_name'], $target)) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Dosya kaydedilemedi.']);
    exit;
}

$path = upload_public_path($folder, $name);

echo json_encode([
    'ok' => true,
    'path' => $path,
    'url' => site_public_url($path),
]);
