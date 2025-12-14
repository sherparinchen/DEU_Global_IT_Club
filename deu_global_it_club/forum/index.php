<?php

declare(strict_types=1);

require_once '../config.php';
require_once '../functions.php';

include '../header.php';
include 'forum_nav.php'; 

$conn = db_connect();
$error = '';

/* -------------------------------
   Fetch approved forum posts
-------------------------------- */
$stmt = $conn->prepare(
    "SELECT id, title, content, author_name, is_anonymous, views, created_at, image
     FROM forum_posts
     WHERE status = 'approved'
     ORDER BY created_at DESC"
);


if (!$stmt) {
    $error = 'Unable to load forum posts at the moment.';
} else {
    $stmt->execute();
    $posts = $stmt->get_result();
}
?>




<style>
.forum-media {
    height: 200px;
    width: 100%;
    border-bottom: 1px solid #eee;
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(135deg, #f5f7fa, #e9eef5);
    color: #6c757d;
    font-size: 2.2rem;
}

.forum-media img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

@media (max-width: 576px) {
    .forum-media {
        height: 160px;
    }
}
</style>


<div class="container my-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
        <h3 class="fw-bold mb-3 mb-md-0">Programming Forum</h3>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-danger">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <?php if (isset($posts) && $posts->num_rows === 0): ?>
        <div class="alert alert-info">
            No discussions yet. Be the first to ask a question.
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php if (isset($posts)): while ($p = $posts->fetch_assoc()): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">

    <div class="forum-media">
    <?php if (!empty($p['image'])): ?>
        <img
            src="../uploads/posts/<?= htmlspecialchars($p['image']) ?>"
            alt="Post image"
            loading="lazy"
        >
    <?php else: ?>
        <span title="Text-only discussion">💬</span>
    <?php endif; ?>
</div>


    <div class="card-body d-flex flex-column">

        <h5 class="card-title">
            <?= htmlspecialchars($p['title']) ?>
        </h5>

        <p class="card-text text-muted flex-grow-1">
            <?= nl2br(htmlspecialchars(
                mb_strimwidth($p['content'], 0, 160, '...')
            )) ?>
        </p>

        <div class="small text-muted mb-2">
            👤 <?= $p['is_anonymous'] ? 'Anonymous' : htmlspecialchars($p['author_name']) ?>
            &nbsp;·&nbsp;
            👁 <?= (int)$p['views'] ?>
        </div>

        <a href="view.php?id=<?= (int)$p['id'] ?>" class="fw-semibold mt-auto">
            View Thread →
        </a>

    </div>
</div>

            </div>
        <?php endwhile; endif; ?>
    </div>
</div>

<?php
if (isset($stmt)) {
    $stmt->close();
}
$conn->close();
include '../footer.php';
?>

