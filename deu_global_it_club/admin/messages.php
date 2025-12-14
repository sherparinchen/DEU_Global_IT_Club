<?php
require_once '../functions.php';
require_login();
require_once '../config.php';

$conn = db_connect();

// -------- DELETE --------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM messages WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: messages.php");
    exit;
}

$res = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>

<?php include '../header.php'; ?>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold">📩 Messages</h3>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">

            <!-- Search bar (front-end only) -->
            <div class="input-group mb-3">
                <span class="input-group-text bg-primary text-white">Search</span>
                <input type="text" id="searchInput" class="form-control" placeholder="Search by name, email or message...">
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle" id="messagesTable">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th style="min-width: 200px;">Message</th>
                            <th>When</th>
                            <th class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php while ($row = $res->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo e($row['id']); ?></td>
                            <td><span class="fw-semibold"><?php echo e($row['name']); ?></span></td>
                            <td>
                                <span class="badge text-bg-secondary px-2 py-1">
                                    <?php echo e($row['email']); ?>
                                </span>
                            </td>
                            <td><?php echo nl2br(e($row['message'])); ?></td>
                            <td>
                                <small class="text-muted">
                                    <?php echo e($row['created_at']); ?>
                                </small>
                            </td>
                            <td class="text-center">
                                <a class="btn btn-sm btn-danger px-3"
                                   href="?delete=<?php echo e($row['id']); ?>"
                                   onclick="return confirm('Are you sure you want to delete this message?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>

<!-- Simple JS search filter -->
<script>
document.getElementById("searchInput").addEventListener("keyup", function () {
    let filter = this.value.toLowerCase();
    let rows = document.querySelectorAll("#messagesTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
});
</script>

<?php include '../footer.php'; ?>
