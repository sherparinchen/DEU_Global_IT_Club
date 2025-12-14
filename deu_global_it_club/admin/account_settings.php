<?php
require_once '../functions.php';
require_login();

// DB connection
$db = db_connect();
$user = $_SESSION['user'];

// CSRF Token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$success = "";
$error = "";

// ------------------ FORM SUBMISSION ------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $error = "Invalid CSRF token.";
    } else {

        $new_username = trim($_POST['username']);
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Fetch current password hash
        $stmt = $db->prepare("SELECT password FROM users WHERE id = ?");
        $stmt->bind_param("i", $user['id']);
        $stmt->execute();
        $stmt->bind_result($hash);
        $stmt->fetch();
        $stmt->close();

        if (!$hash || !password_verify($current_password, $hash)) {
            $error = "Your current password is incorrect.";
        } else {

            // Check if username already taken
            if ($new_username !== $user['username']) {
                $check = $db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
                $check->bind_param("si", $new_username, $user['id']);
                $check->execute();
                $check->store_result();

                if ($check->num_rows > 0) {
                    $error = "That username is already taken.";
                }
                $check->close();
            }

            // Process updates
            if (empty($error)) {

                if (!empty($new_password)) {

                    if ($new_password !== $confirm_password) {
                        $error = "New passwords do not match.";
                    } else {
                        $new_hash = password_hash($new_password, PASSWORD_DEFAULT);
                        $stmt = $db->prepare("UPDATE users SET username = ?, password = ? WHERE id = ?");
                        $stmt->bind_param("ssi", $new_username, $new_hash, $user['id']);
                    }

                } else {
                    $stmt = $db->prepare("UPDATE users SET username = ? WHERE id = ?");
                    $stmt->bind_param("si", $new_username, $user['id']);
                }

                if (empty($error) && $stmt->execute()) {
                    $success = "Your account has been updated successfully.";
                    $_SESSION['user']['username'] = $new_username;
                } else {
                    if (empty($error)) {
                        $error = "Unable to update your account.";
                    }
                }

                if (isset($stmt)) $stmt->close();
            }
        }
    }
}
?>

<?php include '../header.php'; ?>

<div class="container py-4">

    <h3 class="fw-bold mb-4">⚙️ Account Settings</h3>

    <?php if ($success): ?>
        <div class="alert alert-success shadow-sm"><?php echo e($success); ?></div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-danger shadow-sm"><?php echo e($error); ?></div>
    <?php endif; ?>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e($_SESSION['csrf_token']); ?>">

                <!-- Username -->
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" 
                           value="<?php echo e($user['username']); ?>" required>
                </div>

                <hr class="my-4">

                <!-- Password Change Section -->
                <div class="mb-3">
                    <h5 class="fw-bold">🔐 Change Password</h5>
                    <p class="text-muted mb-2">Leave password fields empty if you don't want to change it.</p>
                </div>

                <div class="mb-3">
                    <label class="form-label">Current Password</label>
                    <input type="password" name="current_password" 
                           class="form-control" placeholder="Enter your current password" required>
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control">
                    </div>
                </div>

                <button class="btn btn-primary mt-4 px-4 py-2">
                    Update Account
                </button>

                <a href="login.php" 
                   class="btn btn-outline-secondary mt-4 ms-2 px-4 py-2">
                    Switch Account
                </a>

            </form>

        </div>
    </div>
</div>

<?php include '../footer.php'; ?>
