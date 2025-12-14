<?php
require_once '../functions.php';
require_login();
require_once '../config.php';

$conn = db_connect();
$error = "";
$success = "";

/* ---------------------------------------------------
    CREATE NEW GALLERY ITEM
--------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create'])) {

    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $image_name = null;

    $allowed_ext  = ['jpg','jpeg','png','gif'];
    $allowed_mime = ['image/jpeg','image/png','image/gif'];

    if (!empty($_FILES['image']['name'])) {

        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if (!in_array($file_type, $allowed_mime) || !in_array($ext, $allowed_ext)) {
            $error = "Only JPG, PNG, or GIF allowed.";
        } elseif ($file_size > 3 * 1024 * 1024) {
            $error = "Image too large (max 3MB).";
        } else {

            if (!is_dir("../uploads/gallery")) {
                mkdir("../uploads/gallery", 0777, true);
            }

            $image_name = time() . "_" . $file_name;
            $upload_path = "../uploads/gallery/" . $image_name;

            if (!move_uploaded_file($file_tmp, $upload_path)) {
                $error = "Image upload failed.";
            }
        }
    }

    if ($error === "") {
        $stmt = $conn->prepare("INSERT INTO gallery (title, description, image) VALUES (?,?,?)");
        $stmt->bind_param("sss", $title, $description, $image_name);
        $stmt->execute();
        $stmt->close();
        header("Location: gallery_crud.php");
        exit;
    }
}

/* ---------------------------------------------------
    DELETE GALLERY ITEM
--------------------------------------------------- */
if (isset($_GET['delete'])) {

    $id = intval($_GET['delete']);

    $img = $conn->query("SELECT image FROM gallery WHERE id=$id")->fetch_assoc();
    if ($img && $img['image'] && file_exists("../uploads/gallery/" . $img['image'])) {
        unlink("../uploads/gallery/" . $img['image']);
    }

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: gallery_crud.php");
    exit;
}

/* ---------------------------------------------------
    UPDATE GALLERY ITEM
--------------------------------------------------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'])) {

    $id = intval($_POST['gallery_id']);
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    // Get old image
    $old_image = $conn->query("SELECT image FROM gallery WHERE id=$id")->fetch_assoc()['image'];
    $new_image = $old_image;

    // If new file uploaded
    if (!empty($_FILES['image']['name'])) {

        $file_tmp  = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $file_type = $_FILES['image']['type'];
        $file_size = $_FILES['image']['size'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        $allowed_ext  = ['jpg','jpeg','png','gif'];
        $allowed_mime = ['image/jpeg', 'image/png', 'image/gif'];

        if (!in_array($file_type, $allowed_mime) || !in_array($ext, $allowed_ext)) {
            $error = "Invalid image type.";
        } elseif ($file_size > 3 * 1024 * 1024) {
            $error = "Image too large (max 3MB).";
        } else {

            $new_image = time() . "_" . $file_name;
            move_uploaded_file($file_tmp, "../uploads/gallery/" . $new_image);

            // Delete old image
            if ($old_image && file_exists("../uploads/gallery/" . $old_image)) {
                unlink("../uploads/gallery/" . $old_image);
            }
        }
    }

    if ($error === "") {
        $stmt = $conn->prepare("UPDATE gallery SET title=?, description=?, image=? WHERE id=?");
        $stmt->bind_param("sssi", $title, $description, $new_image, $id);
        $stmt->execute();
        $stmt->close();

        $success = "Gallery item updated!";
    }
}

/* ---------------------------------------------------
    Fetch All Items
--------------------------------------------------- */
$items = $conn->query("SELECT * FROM gallery ORDER BY id DESC");

include '../header.php';
?>

<h3 class="fw-bold mb-3 text-center">Manage Gallery</h3>

<?php if ($error): ?>
<div class="alert alert-danger text-center"><?= e($error) ?></div>
<?php endif; ?>

<?php if ($success): ?>
<div class="alert alert-success text-center"><?= e($success) ?></div>
<?php endif; ?>

<!-- CREATE FORM -->
<div class="card p-3 mb-4">
  <form method="post" enctype="multipart/form-data" class="row g-2">

    <div class="col-md-4">
      <input class="form-control" name="title" placeholder="Title" required>
    </div>

    <div class="col-md-6">
      <input class="form-control" name="description" placeholder="Description">
    </div>

    <div class="col-md-6 mt-2">
      <input type="file" class="form-control" name="image" required>
      <small class="text-muted">JPG, PNG, GIF | Max 3MB</small>
    </div>

    <div class="col-md-2 mt-2">
      <button class="btn btn-primary w-100" name="create">Add</button>
    </div>

  </form>
</div>

<!-- TABLE LIST -->
<table class="table table-striped align-middle">
<thead class="table-dark">
<tr>
  <th>#</th>
  <th>Image</th>
  <th>Title</th>
  <th>Description</th>
  <th width="140">Actions</th>
</tr>
</thead>
<tbody>

<?php while ($g = $items->fetch_assoc()): ?>
<tr>
  <td><?= e($g['id']) ?></td>

  <td>
    <?php if ($g['image']): ?>
      <img src="../uploads/gallery/<?= e($g['image']) ?>" 
           style="height:70px; border-radius:5px; object-fit:cover;">
    <?php else: ?>
      <span class="text-muted">No image</span>
    <?php endif; ?>
  </td>

  <td><?= e($g['title']) ?></td>
  <td><?= e($g['description']) ?></td>

  <td>
    <button class="btn btn-sm btn-warning w-100 mb-1"
            data-bs-toggle="modal"
            data-bs-target="#editModal<?= $g['id'] ?>">
      Edit
    </button>

    <a class="btn btn-sm btn-danger w-100"
       onclick="return confirm('Delete this image?')"
       href="?delete=<?= e($g['id']) ?>">
      Delete
    </a>
  </td>
</tr>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal<?= $g['id'] ?>">
<div class="modal-dialog">
<div class="modal-content">

<form method="post" enctype="multipart/form-data">

  <div class="modal-header">
    <h5>Edit Gallery Item</h5>
    <button class="btn-close" data-bs-dismiss="modal"></button>
  </div>

  <div class="modal-body">

    <input type="hidden" name="gallery_id" value="<?= $g['id'] ?>">

    <label>Title</label>
    <input class="form-control mb-2" name="title" value="<?= e($g['title']) ?>" required>

    <label>Description</label>
    <textarea class="form-control mb-2" name="description"><?= e($g['description']) ?></textarea>

    <label>Replace Image (optional)</label>
    <input type="file" class="form-control mb-2" name="image">

    <?php if ($g['image']): ?>
      <img src="../uploads/gallery/<?= e($g['image']) ?>" width="120" class="mt-2 rounded">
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

<?php include '../footer.php'; ?>
