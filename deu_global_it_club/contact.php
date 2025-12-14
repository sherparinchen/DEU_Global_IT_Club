<?php include 'header.php'; ?>

<h3 class="text-primary fw-bold mb-4">Contact Us</h3>

<?php
require_once 'config.php';
$errors = [];
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (!$name) $errors[] = 'Name required';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email required';
    if (!$message) $errors[] = 'Message required';

    if (empty($errors)) {
        $conn = db_connect();
        $stmt = $conn->prepare('INSERT INTO messages (name,email,message) VALUES (?,?,?)');
        $stmt->bind_param('sss', $name, $email, $message);
        $stmt->execute();
        $stmt->close();
        $conn->close();
        $success = 'Message sent. Thank you!';
    }
}
?>

<?php if ($errors): ?>
  <div class="alert alert-danger shadow-sm">
    <?php echo implode('<br>', array_map('e', $errors)); ?>
  </div>
<?php endif; ?>

<?php if ($success): ?>
  <div class="alert alert-success shadow-sm">
    <?php echo e($success); ?>
  </div>
<?php endif; ?>


<!-- Responsive Contact Card -->
<div class="card border-0 shadow-lg p-4 mx-auto" style="max-width: 650px; border-radius: 18px;">
  <h4 class="text-primary fw-semibold mb-3">Send Us a Message</h4>
  
  <form method="post">
    <div class="mb-3">
      <label class="form-label fw-semibold">Your Name</label>
      <input 
        class="form-control form-control-lg"
        name="name"
        value="<?php echo e($_POST['name'] ?? ''); ?>"
        placeholder="Rinchen Sherpa"
        style="border-radius: 12px;"
      >
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Email</label>
      <input 
        class="form-control form-control-lg"
        name="email"
        value="<?php echo e($_POST['email'] ?? ''); ?>"
        placeholder="rinchen@mail.com"
        style="border-radius: 12px;"
      >
    </div>

    <div class="mb-3">
      <label class="form-label fw-semibold">Message</label>
      <textarea
        class="form-control form-control-lg"
        name="message"
        rows="5"
        placeholder="How can we help you?"
        style="border-radius: 12px;"
      ><?php echo e($_POST['message'] ?? ''); ?></textarea>
    </div>

    <button 
      class="btn btn-primary w-100 py-2 fw-bold"
      style="border-radius: 12px; font-size: 1.1rem;"
    >
      Send Message
    </button>
  </form>
</div>

<style>
  /* Responsive adjustments */
  @media (max-width: 576px) {
    .card {
      padding: 20px !important;
    }
  }

  /* Hover effect for button */
  .btn-primary:hover {
    filter: brightness(1.1);
  }
</style>

<?php include 'footer.php'; ?>
