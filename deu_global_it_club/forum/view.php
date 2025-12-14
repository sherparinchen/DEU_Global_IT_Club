<?php
declare(strict_types=1);

require_once '../config.php';
require_once '../functions.php';
include '../header.php';
include 'forum_nav.php'; 

$conn = db_connect();

/* -------------------------------
   Validate Post ID
-------------------------------- */
$postId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$postId) {
    echo "<div class='container my-4 alert alert-danger'>Invalid post ID.</div>";
    include '../footer.php';
    exit;
}

/* -------------------------------
   Fetch Post
-------------------------------- */
$stmt = $conn->prepare(
    "SELECT title, content, author_name, is_anonymous, views, image
     FROM forum_posts
     WHERE id=? AND status='approved'
     LIMIT 1"
);
$stmt->bind_param('i', $postId);
$stmt->execute();
$post = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$post) {
    echo "<div class='container my-4 alert alert-warning'>Post not found.</div>";
    include '../footer.php';
    exit;
}

/* -------------------------------
   Increment Views
-------------------------------- */
$stmt = $conn->prepare("UPDATE forum_posts SET views = views + 1 WHERE id=?");
$stmt->bind_param('i', $postId);
$stmt->execute();
$stmt->close();

/* -------------------------------
   Fetch Comments
-------------------------------- */
$stmt = $conn->prepare(
    "SELECT id, parent_id, content, author_name, is_anonymous, created_at
     FROM forum_comments
     WHERE post_id=?
     ORDER BY created_at ASC"
);
$stmt->bind_param('i', $postId);
$stmt->execute();
$res = $stmt->get_result();

$comments = [];
while ($row = $res->fetch_assoc()) {
    $comments[$row['parent_id']][] = $row;
}
$stmt->close();

/* -------------------------------
   Recursive Comment Renderer
-------------------------------- */
function renderComments(array $tree, $parentId = null, int $depth = 0): void {
    if (!isset($tree[$parentId])) return;

    foreach ($tree[$parentId] as $c):
?>
<div class="comment depth-<?= $depth ?> ms-<?= min($depth * 4, 20) ?> mb-3">

    <div class="comment-body">

        <div class="comment-meta">
            <strong>
                <?= $c['is_anonymous'] ? 'Anonymous' : htmlspecialchars($c['author_name']) ?>
            </strong>
            · <?= htmlspecialchars($c['created_at']) ?>
        </div>

        <div class="comment-content">
            <?= nl2br(htmlspecialchars($c['content'])) ?>
        </div>

        <div class="comment-actions">
            <button type="button"
                    class="reply-toggle"
                    data-target="reply-<?= $c['id'] ?>">
                Reply
            </button>
        </div>

        <div class="reply-form d-none mt-2" id="reply-<?= $c['id'] ?>">
            <form method="post" action="submit_comment.php">
                <input type="hidden" name="post_id" value="<?= (int)$_GET['id'] ?>">
                <input type="hidden" name="parent_id" value="<?= $c['id'] ?>">

                <textarea class="form-control mb-2"
                          name="content"
                          rows="3"
                          required
                          placeholder="Write a reply..."></textarea>

                <div class="d-flex gap-2 mb-2">
                    <input class="form-control"
                           name="author_name"
                           maxlength="60"
                           placeholder="Name (optional)">

                    <div class="form-check align-self-center">
                        <input class="form-check-input"
                               type="checkbox"
                               name="anonymous"
                               value="1"
                               id="anon-<?= $c['id'] ?>">
                        <label class="form-check-label" for="anon-<?= $c['id'] ?>">
                            Anonymous
                        </label>
                    </div>
                </div>

                <button class="btn btn-sm btn-primary">Submit</button>
            </form>
        </div>

    </div>

    <?php renderComments($tree, $c['id'], $depth + 1); ?>

</div>
<?php
    endforeach;
}
?>

<!-- ===============================
     REDDIT-STYLE CSS
================================ -->
<style>
.comment-body {
    background: #fff;
    padding: 8px 12px;
    border-radius: 4px;
}

.comment-meta {
    font-size: 13px;
    color: #6c757d;
    margin-bottom: 4px;
}

.comment-content {
    font-size: 14.5px;
    line-height: 1.6;
    color: #1c1c1c;
}

.comment-actions button {
    font-size: 13px;
    color: #0079d3;
    background: none;
    border: none;
    padding: 0;
}

.comment-actions button:hover {
    text-decoration: underline;
}

.comment {
    position: relative;
}

.comment::before {
    content: "";
    position: absolute;
    left: -10px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #edeff1;
}

.depth-0::before {
    display: none;
}
</style>

<div class="container my-4" style="max-width: 900px;">

    <!-- Post -->
    <div class="bg-white border rounded p-3 mb-4">
        <h3 class="fw-bold mb-2"><?= htmlspecialchars($post['title']) ?></h3>

        <div class="text-muted small mb-3">
            <?= $post['is_anonymous'] ? 'Anonymous' : htmlspecialchars($post['author_name']) ?>
            · <?= (int)$post['views'] + 1 ?> views
        </div>

        <?php if (!empty($post['image'])): ?>
            <img src="../uploads/posts/<?= htmlspecialchars($post['image']) ?>"
                 class="img-fluid rounded mb-3"
                 alt="Post image">
        <?php endif; ?>

        <div class="fs-6">
            <?= nl2br(htmlspecialchars($post['content'])) ?>
        </div>
    </div>

    <!-- Comments -->
    <h5 class="fw-semibold mb-3">Discussion</h5>

    <?php
        if (!isset($comments[null])) {
            echo "<div class='alert alert-light border'>No comments yet.</div>";
        } else {
            renderComments($comments);
        }
    ?>

    <!-- New Comment -->
    <div class="border rounded p-3 mt-4 bg-white">
        <h6 class="fw-semibold mb-3">Add a Comment</h6>

        <form method="post" action="submit_comment.php">
            <input type="hidden" name="post_id" value="<?= $postId ?>">

            <textarea class="form-control mb-3"
                      name="content"
                      rows="4"
                      required
                      placeholder="Write your comment..."></textarea>

            <div class="d-flex gap-2 mb-3">
                <input class="form-control"
                       name="author_name"
                       maxlength="60"
                       placeholder="Name (optional)">

                <div class="form-check align-self-center">
                    <input class="form-check-input"
                           type="checkbox"
                           name="anonymous"
                           value="1"
                           id="anonMain">
                    <label class="form-check-label" for="anonMain">
                        Anonymous
                    </label>
                </div>
            </div>

            <button class="btn btn-primary">Submit Comment</button>
        </form>
    </div>
</div>

<script>
document.querySelectorAll('.reply-toggle').forEach(btn => {
    btn.addEventListener('click', () => {
        document.getElementById(btn.dataset.target)
                .classList.toggle('d-none');
    });
});
</script>

<?php
$conn->close();
include '../footer.php';
