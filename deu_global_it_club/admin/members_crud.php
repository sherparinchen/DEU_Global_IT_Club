<?php
require_once '../functions.php';
require_login();
require_once '../config.php';

$conn = db_connect();

$error = "";
$success = "";

/* ---------------------------------------------------
    CREATE MEMBER
--------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $name = trim($_POST['name']);
    $role = trim($_POST['role']);
    $image_name = null;

    $allowed_ext = ['jpg','jpeg','png','gif'];
    $allowed_mime = ['image/jpeg','image/png','image/gif'];

    if (!empty($_FILES['image']['name'])) {

        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_type, $allowed_mime) || !in_array($ext, $allowed_ext)) {
            $error = "Invalid file type. Allowed: JPG, PNG, GIF.";
        } elseif ($file_size > 3 * 1024 * 1024) {
            $error = "File too large (max 3MB).";
        } else {
            if (!is_dir("../uploads/members")) {
                mkdir("../uploads/members", 0777, true);
            }

            $image_name = time() . "_" . $file_name;
            $upload_path = "../uploads/members/" . $image_name;

            if (!move_uploaded_file($file_tmp, $upload_path)) {
                $error = "Failed to upload image.";
            }
        }
    }

    if ($error === "") {
        $stmt = $conn->prepare("INSERT INTO members (name, role, image) VALUES (?,?,?)");
        $stmt->bind_param("sss", $name, $role, $image_name);
        $stmt->execute();
        $stmt->close();
        $success = "Member added successfully!";
    }
}

/* ---------------------------------------------------
    DELETE MEMBER
--------------------------------------------------- */
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);

    $img = $conn->query("SELECT image FROM members WHERE id=$id")->fetch_assoc();
    if ($img && $img['image'] && file_exists("../uploads/members/".$img['image'])) {
        unlink("../uploads/members/".$img['image']);
    }

    $stmt = $conn->prepare("DELETE FROM members WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: members_crud.php");
    exit;
}

/* ---------------------------------------------------
    UPDATE MEMBER
--------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $id   = intval($_POST['member_id']);
    $name = trim($_POST['name']);
    $role = trim($_POST['role']);
    $new_image = null;

    // Keep old image if not replaced
    $old_img = $conn->query("SELECT image FROM members WHERE id=$id")->fetch_assoc()['image'];

    if (!empty($_FILES['image']['name'])) {

        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($file_size > 3 * 1024 * 1024) {
            $error = "Image exceeds 3MB";
        } else {
            $new_image = time() . "_" . $file_name;
            move_uploaded_file($file_tmp, "../uploads/members/" . $new_image);

            // delete old
            if ($old_img && file_exists("../uploads/members/".$old_img)) {
                unlink("../uploads/members/".$old_img);
            }
        }
    } else {
        $new_image = $old_img; // keep old
    }

    if ($error === "") {
        $stmt = $conn->prepare("UPDATE members SET name=?, role=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $name, $role, $new_image, $id);
        $stmt->execute();
        $stmt->close();

        $success = "Member updated successfully!";
    }
}

/* ---------------------------------------------------
    Retrieve List
--------------------------------------------------- */
$members = $conn->query("SELECT * FROM members ORDER BY id DESC");

include '../header.php';
?>

<style>
.members-card {
    border-radius: 14px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.15);
}
.member-thumb {
    height: 60px; width: 60px;
    object-fit: cover; border-radius: 50%;
}
</style>

<div class="container py-4">

<h3 class="text-center fw-bold mb-4">Manage Members</h3>

<?php if ($success): ?>
    <div class="alert alert-success text-center"><?= e($success) ?></div>
<?php endif; ?>

<?php if ($error): ?>
    <div class="alert alert-danger text-center"><?= e($error) ?></div>
<?php endif; ?>

<!-- CREATE FORM -->
<div class="card p-4 mb-4 members-card">
    <h5 class="fw-bold text-primary">Add New Member</h5>

    <form method="post" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-4">
            <label>Name</label>
            <input class="form-control" name="name" required>
        </div>

        <div class="col-md-4">
            <label>Role</label>
            <input class="form-control" name="role" required>
        </div>

        <div class="col-md-4">
            <label>Profile Image</label>
            <input type="file" class="form-control" name="image">
        </div>

        <div class="col-12 text-end">
            <button class="btn btn-primary px-4" name="create">Add Member</button>
        </div>

    </form>
</div>


<!-- TABLE -->
<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
    <th>#</th>
    <th>Photo</th>
    <th>Name</th>
    <th>Role</th>
    <th width="140">Actions</th>
</tr>
</thead>

<tbody>
<?php while ($m = $members->fetch_assoc()): ?>
<tr>
    <td><?= e($m['id']) ?></td>
    <td>
        <?php if ($m['image']): ?>
            <img src="../uploads/members/<?= e($m['image']) ?>" class="member-thumb">
        <?php else: ?>
            <span class="text-muted">No image</span>
        <?php endif; ?>
    </td>
    <td><?= e($m['name']) ?></td>
    <td><?= e($m['role']) ?></td>

    <td class="text-center">

        <!-- EDIT BUTTON -->
        <button class="btn btn-sm btn-warning mb-1 w-100"
                data-bs-toggle="modal"
                data-bs-target="#editModal<?= $m['id'] ?>">
            Edit
        </button>

        <!-- DELETE -->
        <a href="?delete=<?= e($m['id']) ?>"
           onclick="return confirm('Delete this member?')"
           class="btn btn-sm btn-danger w-100">Delete</a>
    </td>
</tr>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal<?= $m['id'] ?>">
<div class="modal-dialog">
<div class="modal-content">

<form method="post" enctype="multipart/form-data">

    <div class="modal-header">
        <h5>Edit Member</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
    </div>

    <div class="modal-body">
        <input type="hidden" name="member_id" value="<?= $m['id'] ?>">

        <label>Name</label>
        <input class="form-control mb-2" name="name" value="<?= e($m['name']) ?>" required>

        <label>Role</label>
        <input class="form-control mb-2" name="role" value="<?= e($m['role']) ?>" required>

        <label>Change Image (optional)</label>
        <input type="file" class="form-control mb-2" name="image">

        <?php if ($m['image']): ?>
            <img src="../uploads/members/<?= e($m['image']) ?>" width="80" class="mt-2 rounded">
        <?php endif; ?>

    </div>

    <div class="modal-footer">
        <button type="submit" name="update" class="btn btn-success">Save Changes</button>
    </div>

</form>

</div>
</div>
</div>

<?php endwhile; ?>
</tbody>
</table>

</div>

<?php include '../footer.php'; ?>
