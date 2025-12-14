<?php
declare(strict_types=1);

require_once '../functions.php';
require_once '../config.php';

require_login();
require_admin();

include '../header.php';
$conn = db_connect();

$error = '';
$success = '';

/* -------------------------------
   Handle admin actions
-------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    /* Approve post */
    if (isset($_POST['approve_post']) && ctype_digit($_POST['approve_post'])) {
        $id = (int)$_POST['approve_post'];

        $stmt = $conn->prepare(
            "UPDATE forum_posts SET status='approved' WHERE id=?"
        );
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $stmt->close();

        $success = 'Post approved.';
    }

    /* Delete post (and its comments) */
    if (isset($_POST['delete_post']) && ctype_digit($_POST['delete_post'])) {
        $id = (int)$_POST['delete_post'];

        $conn->begin_transaction();

        try {
            $stmt = $conn->prepare("DELETE FROM forum_comments WHERE post_id=?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("DELETE FROM forum_posts WHERE id=?");
            $stmt->bind_param('i', $id);
            $stmt->execute();
            $stmt->close();

            $conn->commit();
            $success = 'Post and related comments deleted.';
        } catch (Throwable $e) {
            $conn->rollback();
            $error = 'Failed to delete post.';
        }
    }

    /* Delete single comment */
    if (isset($_POST['delete_comment']) && ctype_digit($_POST['delete_comment'])) {
        $cid = (int)$_POST['delete_comment'];

        $stmt = $conn->prepare("DELETE FROM forum_comments WHERE id=?");
        $stmt->bind_param('i', $cid);
        $stmt->execute();
        $stmt->close();

        $success = 'Comment deleted.';
    }
}

/* -------------------------------
   Fetch all posts
-------------------------------- */
$posts = $conn->query(
    "SELECT id, title, status, created_at
     FROM forum_posts
     ORDER BY created_at DESC"
);
?>

<div class="container my-4">

    <h3 class="fw-bold mb-3">Forum Management</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($posts->num_rows === 0): ?>
        <div class="alert alert-info">No forum posts found.</div>
    <?php endif; ?>

    <?php while ($p = $posts->fetch_assoc()): ?>

        <div class="card mb-3 shadow-sm">
            <div class="card-body">

                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5 class="mb-1"><?= htmlspecialchars($p['title']) ?></h5>
                        <small class="text-muted">
                            <?= htmlspecialchars($p['created_at']) ?> ·
                            Status:
                            <span class="badge bg-<?= $p['status'] === 'approved' ? 'success' : 'warning' ?>">
                                <?= htmlspecialchars($p['status']) ?>
                            </span>
                        </small>
                    </div>

                    <div class="text-end">
                        <?php if ($p['status'] !== 'approved'): ?>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="approve_post" value="<?= $p['id'] ?>">
                                <button class="btn btn-sm btn-success">
                                    Approve
                                </button>
                            </form>
                        <?php endif; ?>

                        <form method="post" class="d-inline"
                              onsubmit="return confirm('Delete this post and all comments?');">
                            <input type="hidden" name="delete_post" value="<?= $p['id'] ?>">
                            <button class="btn btn-sm btn-danger">
                                Delete
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Comments -->
                <?php
                $stmt = $conn->prepare(
                    "SELECT id, content, author_name, is_anonymous
                     FROM forum_comments
                     WHERE post_id=?
                     ORDER BY created_at ASC"
                );
                $stmt->bind_param('i', $p['id']);
                $stmt->execute();
                $comments = $stmt->get_result();
                ?>

                <?php if ($comments->num_rows > 0): ?>
                    <hr>
                    <strong>Comments:</strong>

                    <?php while ($c = $comments->fetch_assoc()): ?>
                        <div class="border rounded p-2 my-2">
                            <small class="fw-bold">
                                <?= $c['is_anonymous'] ? 'Anonymous' : htmlspecialchars($c['author_name']) ?>
                            </small>

                            <p class="mb-1">
                                <?= nl2br(htmlspecialchars($c['content'])) ?>
                            </p>

                            <form method="post"
                                  onsubmit="return confirm('Delete this comment?');">
                                <input type="hidden" name="delete_comment" value="<?= $c['id'] ?>">
                                <button class="btn btn-sm btn-outline-danger">
                                    Delete Comment
                                </button>
                            </form>
                        </div>
                    <?php endwhile; ?>
                <?php endif;
                $stmt->close();
                ?>

            </div>
        </div>

    <?php endwhile; ?>

</div>

<?php
$conn->close();
include '../footer.php';
