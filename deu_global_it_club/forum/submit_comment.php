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
   Validate post ID
-------------------------------- */
$postId = filter_input(INPUT_POST, 'post_id', FILTER_VALIDATE_INT);
if (!$postId) {
    http_response_code(400);
    exit('Invalid post ID');
}

/* -------------------------------
   Validate parent comment ID (reply)
-------------------------------- */
$parentId = filter_input(INPUT_POST, 'parent_id', FILTER_VALIDATE_INT);
if ($parentId === false) {
    $parentId = null;
}

/* -------------------------------
   Validate content
-------------------------------- */
$content = trim($_POST['content'] ?? '');
if ($content === '' || mb_strlen($content) > 2000) {
    http_response_code(400);
    exit('Invalid comment content');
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
   Verify post exists & approved
-------------------------------- */
$stmt = $conn->prepare(
    "SELECT id
     FROM forum_posts
     WHERE id = ? AND status = 'approved'
     LIMIT 1"
);
$stmt->bind_param('i', $postId);
$stmt->execute();

if ($stmt->get_result()->num_rows === 0) {
    http_response_code(404);
    exit('Post not found');
}
$stmt->close();

/* -------------------------------
   Validate parent comment belongs
   to same post
-------------------------------- */
if ($parentId !== null) {
    $stmt = $conn->prepare(
        "SELECT id
         FROM forum_comments
         WHERE id = ? AND post_id = ?
         LIMIT 1"
    );
    $stmt->bind_param('ii', $parentId, $postId);
    $stmt->execute();

    if ($stmt->get_result()->num_rows === 0) {
        http_response_code(400);
        exit('Invalid parent comment');
    }
    $stmt->close();
}

/* -------------------------------
   Insert comment (IMMEDIATE)
-------------------------------- */
$stmt = $conn->prepare(
    "INSERT INTO forum_comments
     (post_id, parent_id, content, author_name, is_anonymous)
     VALUES (?, ?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    exit('Database error');
}

$stmt->bind_param(
    'iissi',
    $postId,
    $parentId,
    $content,
    $authorName,
    $isAnonymous
);

$stmt->execute();
$stmt->close();

/* -------------------------------
   Redirect back to post
-------------------------------- */
header('Location: view.php?id=' . $postId);
exit;
