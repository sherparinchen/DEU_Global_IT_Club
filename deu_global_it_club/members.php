<?php include 'header.php'; ?>

<h3 class="text-primary fw-bold mb-4">Members</h3>

<div class="row g-4">
<?php
require_once 'config.php';
$conn = db_connect();

$res = $conn->query("SELECT * FROM members ORDER BY id DESC");

while ($m = $res->fetch_assoc()):

    // PHP-level image check + safe fallback
    $imgPath = __DIR__ . "/uploads/members/" . ($m['image'] ?? '');
    $img = (!empty($m['image']) && file_exists($imgPath))
        ? "uploads/members/" . $m['image']
        : "assets/default_profile.png"; 
?>
  
  <div class="col-12 col-sm-6 col-md-4">
    <div class="card member-card border-0 shadow-lg h-100">

      <!-- Image wrapper ensures fit + consistent height -->
      <div class="member-img-wrapper">
        <img 
          src="/deu_global_it_club/<?php echo e($img); ?>" 
          alt="<?php echo e($m['name']); ?>"
          class="member-img"
          onerror="this.onerror=null; this.src='/deu_global_it_club/assets/default_profile.png';"
        >
      </div>

      <div class="card-body">
        <h5 class="fw-semibold text-primary mb-1"><?php echo e($m['name']); ?></h5>
        <p class="text-muted small mb-0"><?php echo e($m['role']); ?></p>
      </div>

    </div>
  </div>

<?php endwhile; $conn->close(); ?>
</div>

<style>
/* Image wrapper ensures perfect fit */
.member-img-wrapper {
  width: 100%;
  height: 260px;
  overflow: hidden;
  border-bottom: 3px solid #0d6efd20;
}

/* Image styling: responsive + always fits */
.member-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .45s ease, opacity .35s;
}

/* Hover zoom on card */
.member-card:hover .member-img {
  transform: scale(1.08);
  opacity: 0.92;
}

/* Card hover effect */
.member-card {
  border-radius: 18px !important;
  transition: transform .25s ease, box-shadow .25s ease;
}

.member-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

/* Mobile: reduce image height */
@media (max-width: 576px) {
  .member-img-wrapper {
    height: 200px;
  }
}
</style>

<!-- JS fallback if image fails to load -->
<script>
// Additional JS-level error handling
document.querySelectorAll('.member-img').forEach(img => {
  img.addEventListener('error', () => {
    img.src = '/deu_global_it_club/assets/default_profile.png';
  });
});
</script>

<?php include 'footer.php'; ?>
