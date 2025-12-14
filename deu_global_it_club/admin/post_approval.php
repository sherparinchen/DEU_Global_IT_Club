<?php
declare(strict_types=1);

require_once '../functions.php';
require_once '../config.php';

require_login();
require_admin(); // Admin-only access

include '../header.php';

$conn = db_connect();
$error = '';
$success = '';

/* --------------------------------
   Handle approval action
--------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve_id'])) {

    if (!ctype_digit($_POST['approve_id'])) {
        $error = 'Invalid post ID.';
    } else {
        $postId = (int) $_POST['approve_id'];

        $stmt = $conn->prepare(
            "UPDATE forum_posts SET status = 'approved' WHERE id = ?"
        );

        if ($stmt) {
            $stmt->bind_param('i', $postId);
            $stmt->execute();

            if ($stmt->affected_rows === 1) {
                $success = 'Post approved successfully.';
            } else {
                $error = 'Post not found or already approved.';
            }

            $stmt->close();
        } else {
            $error = 'Database error while approving post.';
        }
    }
}

/* --------------------------------
   Fetch pending posts
--------------------------------- */
$stmt = $conn->prepare(
    "SELECT id, title, created_at 
     FROM forum_posts 
     WHERE status = 'pending'
     ORDER BY created_at ASC"
);

$stmt->execute();
$posts = $stmt->get_result();
?>

<div class="container my-4">
    <h3 class="mb-4">Pending Forum Post Approval</h3>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <?php if ($posts->num_rows === 0): ?>
        <div class="alert alert-info">
            No pending forum posts.
        </div>
    <?php endif; ?>

    <div class="row g-3">
        <?php while ($p = $posts->fetch_assoc()): ?>
            <div class="col-12 col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">
                            <?= htmlspecialchars($p['title']) ?>
                        </h5>

                        <small class="text-muted mb-3">
                            Submitted on <?= htmlspecialchars($p['created_at']) ?>
                        </small>

                        <form method="post" class="mt-auto">
                            <input type="hidden" name="approve_id" value="<?= $p['id'] ?>">
                            <button type="submit" class="btn btn-success btn-sm w-100">
                                Approve Post
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<?php
$stmt->close();
$conn->close();
include '../footer.php';
?>
