<?php
require_once '../functions.php';
require_login();
require_once '../config.php';

$conn = db_connect();

$error = "";
$success = "";

// ------ CREATE EVENT ------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $title = trim($_POST['title']);
    $desc = trim($_POST['description']);
    $date = $_POST['date'];

    // --- IMAGE UPLOAD HANDLING ---
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {

        $targetDir = __DIR__ . "/../uploads/";
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (!in_array($ext, $allowed)) {
            $error = "Invalid image file type. Allowed: JPG, PNG, GIF, WEBP.";
        } elseif ($_FILES['image']['size'] > 5 * 1024 * 1024) { // 5 MB
            $error = "Image file is too large (max 5MB).";
        } else {
            $imageName = time() . "_" . basename($_FILES['image']['name']);
            move_uploaded_file($_FILES['image']['tmp_name'], $targetDir . $imageName);
        }
    }

    if (!$error) {
        $stmt = $conn->prepare("INSERT INTO events (title, description, date, image) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $title, $desc, $date, $imageName);
        $stmt->execute();
        $stmt->close();
        $success = "Event created successfully!";
    }
}


// ------ DELETE EVENT ------
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $stmtImg = $conn->prepare("SELECT image FROM events WHERE id=?");
    $stmtImg->bind_param("i", $id);
    $stmtImg->execute();
    $img = $stmtImg->get_result()->fetch_assoc();
    $stmtImg->close();

    if ($img && $img['image']) {
        $path = __DIR__ . "/../uploads/" . $img['image'];
        if (file_exists($path)) unlink($path);
    }

    $stmt = $conn->prepare("DELETE FROM events WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: events_crud.php");
    exit;
}

$events = $conn->query("SELECT * FROM events ORDER BY date DESC");
?>

<?php include '../header.php'; ?>

<style>
    .event-form-card {
        border-radius: 14px;
        box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
    .event-image-thumb {
        height: 60px;
        width: 90px;
        object-fit: cover;
        border-radius: 8px;
    }
    @media (max-width: 768px) {
        table { font-size: 14px; }
        .event-image-thumb { height: 45px; width: 70px; }
    }
</style>

<div class="container py-4">

    <h3 class="mb-4 text-center fw-bold">Manage Events</h3>

    <!-- SUCCESS / ERROR MESSAGES -->
    <?php if ($success): ?>
        <div class="alert alert-success text-center"><?php echo e($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger text-center"><?php echo e($error); ?></div>
    <?php endif; ?>

    <!-- CREATE EVENT FORM -->
    <div class="card p-4 mb-4 event-form-card">
        <h5 class="fw-bold mb-3 text-primary">Create New Event</h5>

        <form method="post" enctype="multipart/form-data" class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Title</label>
                <input class="form-control" name="title" placeholder="Event Title" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Date</label>
                <input class="form-control" type="date" name="date" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Image</label>
                <input class="form-control" type="file" name="image">
                <small class="text-muted">Allowed: JPG, PNG, GIF, WEBP (max 5MB)</small>
            </div>

            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3"
                    placeholder="Event description..."></textarea>
            </div>

            <div class="col-12 text-end">
                <button class="btn btn-primary px-4" name="create">Create Event</button>
            </div>

        </form>
    </div>

    <!-- EVENTS TABLE -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Image</th>
                <th>Title</th>
                <th>Date</th>
                <th style="width: 120px;">Actions</th>
            </tr>
            </thead>

            <tbody>
            <?php while ($r = $events->fetch_assoc()): ?>
                <tr>
                    <td><?php echo e($r['id']); ?></td>

                    <td>
                        <?php if ($r['image']): ?>
                            <img src="../uploads/<?php echo e($r['image']); ?>" class="event-image-thumb">
                        <?php else: ?>
                            <span class="text-muted">No Image</span>
                        <?php endif; ?>
                    </td>

                    <td><?php echo e($r['title']); ?></td>
                    <td><?php echo e($r['date']); ?></td>

                    <td>
                        <a href="?delete=<?php echo e($r['id']); ?>"
                           onclick="return confirm('Delete this event?')"
                           class="btn btn-sm btn-danger w-100">
                           Delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
            </tbody>

        </table>
    </div>
</div>

<?php include '../footer.php'; ?>
