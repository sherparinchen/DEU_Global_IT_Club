<?php
declare(strict_types=1);

require_once '../config.php';
require_once '../functions.php';

$conn = db_connect();

/* -------------------------------
   Allow POST only
-------------------------------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Method Not Allowed');
}

/* -------------------------------
   Validate title
-------------------------------- */
$title = trim($_POST['title'] ?? '');
if ($title === '' || mb_strlen($title) > 150) {
    http_response_code(400);
    exit('Invalid title');
}

/* -------------------------------
   Validate content
-------------------------------- */
$content = trim($_POST['content'] ?? '');
if ($content === '' || mb_strlen($content) > 5000) {
    http_response_code(400);
    exit('Invalid content');
}

/* -------------------------------
   Author name
-------------------------------- */
$authorName = trim($_POST['author_name'] ?? '');
if (mb_strlen($authorName) > 60) {
    http_response_code(400);
    exit('Author name too long');
}

/* -------------------------------
   Anonymous flag
-------------------------------- */
$isAnonymous = isset($_POST['anonymous']) ? 1 : 0;

/* -------------------------------
   Secure upload handler
-------------------------------- */
function secure_upload(array $file, string $dir, int $maxSize): ?string
{
    if (
        empty($file['name']) ||
        $file['error'] !== UPLOAD_ERR_OK
    ) {
        return null;
    }

    if ($file['size'] > $maxSize) {
        exit('Uploaded file is too large');
    }

    $allowedTypes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp'
    ];

    $mime = mime_content_type($file['tmp_name']);
    if (!isset($allowedTypes[$mime])) {
        exit('Invalid file type');
    }

    if (!is_dir($dir)) {
        mkdir($dir, 0755, true);
    }

    $filename = bin2hex(random_bytes(16)) . '.' . $allowedTypes[$mime];
    $destination = rtrim($dir, '/') . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        exit('File upload failed');
    }

    return $filename;
}

/* -------------------------------
   Handle uploads
-------------------------------- */
$avatar = secure_upload($_FILES['avatar'] ?? [], '../uploads/avatars', 2 * 1024 * 1024);
$image  = secure_upload($_FILES['image']  ?? [], '../uploads/posts',   4 * 1024 * 1024);

/* -------------------------------
   Insert post (pending by default)
-------------------------------- */
$stmt = $conn->prepare(
    "INSERT INTO forum_posts
     (title, content, author_name, is_anonymous, avatar, image, status)
     VALUES (?, ?, ?, ?, ?, ?, 'pending')"
);

if (!$stmt) {
    http_response_code(500);
    exit('Database error');
}

$stmt->bind_param(
    'sssiss',
    $title,
    $content,
    $authorName,
    $isAnonymous,
    $avatar,
    $image
);

$stmt->execute();
$stmt->close();

/* -------------------------------
   Redirect after submission
-------------------------------- */
header('Location: create.php?submitted=1');
exit;
