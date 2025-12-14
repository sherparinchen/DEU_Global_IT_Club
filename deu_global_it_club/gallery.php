<?php include 'header.php'; ?>

<h3 class="text-primary fw-bold mb-4">Gallery</h3>

<div class="row g-4">
<?php
require_once 'config.php';
$conn = db_connect();

$res = $conn->query("SELECT * FROM gallery ORDER BY id DESC");

while ($g = $res->fetch_assoc()):
    
    // Image path (with safe fallback)
    $img = (!empty($g['image']) && file_exists(__DIR__ . "/uploads/gallery/" . $g['image']))
        ? "uploads/gallery/" . $g['image']
        : "assets/images/gallery-placeholder.png";
?>
  
  <div class="col-12 col-sm-6 col-md-4">
    <div class="card border-0 shadow-lg gallery-card h-100" style="border-radius: 16px; overflow: hidden;">

      <!-- Responsive, always-fitting image -->
      <div class="gallery-img-wrapper">
        <img 
          src="/deu_global_it_club/<?php echo e($img); ?>"
          alt="<?php echo e($g['title']); ?>"
          class="gallery-img"
        >
      </div>

      <div class="card-body">
        <h5 class="fw-semibold text-primary mb-1"><?php echo e($g['title']); ?></h5>
        <p class="text-muted small mb-0"><?php echo e($g['description']); ?></p>
      </div>

    </div>
  </div>

<?php endwhile; $conn->close(); ?>
</div>

<!-- IMAGE LIGHTBOX -->
<div id="imageLightbox" class="lightbox">
  <span class="lightbox-close">&times;</span>
  <img class="lightbox-img" id="lightboxImg">
  <div class="lightbox-caption" id="lightboxCaption"></div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
  const lightbox = document.getElementById("imageLightbox");
  const lightboxImg = document.getElementById("lightboxImg");
  const lightboxCaption = document.getElementById("lightboxCaption");
  const closeBtn = document.querySelector(".lightbox-close");

  document.querySelectorAll(".gallery-img").forEach(img => {
    img.addEventListener("click", () => {
      lightboxImg.src = img.src;
      lightboxCaption.innerText = img.alt || "";
      lightbox.classList.add("active");
      document.body.style.overflow = "hidden";
    });
  });

  closeBtn.addEventListener("click", closeLightbox);
  lightbox.addEventListener("click", e => {
    if (e.target === lightbox) closeLightbox();
  });

  function closeLightbox() {
    lightbox.classList.remove("active");
    document.body.style.overflow = "";
  }
});
</script>


<style>
/* Ensures image always fits + stylish */
.gallery-img-wrapper {
  width: 100%;
  height: 240px;
  overflow: hidden;
  border-bottom: 3px solid #0d6efd20;
}

/* Image styling */
.gallery-img {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transition: transform .4s ease, opacity .3s;
  border-radius: 0;
}

/* Hover zoom effect */
.gallery-card:hover .gallery-img {
  transform: scale(1.08);
  opacity: 0.92;
}

/* Card hover effect */
.gallery-card {
  transition: transform .25s ease, box-shadow .25s ease;
  border-radius: 18px !important;
}

.gallery-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 12px 25px rgba(0,0,0,0.12);
}

/* ============ LIGHTBOX ============ */
.lightbox {
  position: fixed;
  inset: 0;
  background: rgba(0, 0, 0, 0.85);
  display: flex;
  align-items: center;
  justify-content: center;
  flex-direction: column;
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease;
  z-index: 9999;
}

.lightbox.active {
  opacity: 1;
  visibility: visible;
}

.lightbox-img {
  max-width: 90%;
  max-height: 85vh;
  border-radius: 12px;
  box-shadow: 0 15px 40px rgba(0,0,0,0.4);
  animation: zoomIn 0.3s ease;
}

.lightbox-caption {
  color: #fff;
  margin-top: 12px;
  font-size: 1rem;
  opacity: 0.85;
}

.lightbox-close {
  position: absolute;
  top: 25px;
  right: 35px;
  font-size: 42px;
  color: #fff;
  cursor: pointer;
  font-weight: 300;
}

@keyframes zoomIn {
  from { transform: scale(0.85); opacity: 0; }
  to { transform: scale(1); opacity: 1; }
}


/* Small screens: reduce image height */
@media (max-width: 576px) {
  .gallery-img-wrapper {
    height: 190px;
  }
}
</style>

<?php include 'footer.php'; ?>
