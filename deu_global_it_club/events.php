<?php include 'header.php'; ?>

<style>
  /* ================================
        EVENTS PAGE - BLUE THEME
     ================================ */
  :root {
    --blue-dark: #0a1e3f;
    --blue-mid: #1d4e89;
    --blue-light: #4fa3ff;
    --blue-soft: #e7f2ff;
  }

  .events-title {
    font-weight: 800;
    color: var(--blue-dark);
    margin-bottom: 25px;
    border-left: 5px solid var(--blue-light);
    padding-left: 12px;
  }

  /* Responsive grid */
  .events-grid {
    display: grid;
    gap: 25px;
    grid-template-columns: 1fr;
  }

  @media (min-width: 576px) {
    .events-grid {
      grid-template-columns: 1fr 1fr;
    }
  }

  @media (min-width: 992px) {
    .events-grid {
      grid-template-columns: 1fr 1fr 1fr;
    }
  }

  .event-card {
    border: none;
    border-radius: 16px;
    overflow: hidden;
    background: #fff;
    box-shadow: 0 6px 25px rgba(0,0,0,0.12);
    transition: 0.3s ease;
    animation: fadeIn 0.5s ease;
  }

  .event-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0,0,0,0.18);
  }

  /* === IMAGE ALWAYS FITS, RESPONSIVE, NO CROPPING === */
  .event-img-wrapper {
    width: 100%;
    background: #f8f9fa;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 12px; /* gives clean spacing */
  }

  .event-img {
    max-width: 100%;
    height: auto;
    border-radius: 12px;
    object-fit: contain !important; /* ensures whole image fits */
  }

  .event-card h5 {
    font-weight: 700;
    color: var(--blue-mid);
  }

  .event-date {
    font-size: 0.9rem;
    color: var(--blue-dark);
    font-weight: 600;
  }

  /* ===== EVENT CARD CONTENT REFINEMENT ===== */

.event-card .card-body {
  padding: 20px 22px 24px;
  display: flex;
  flex-direction: column;
  gap: 12px;
}

/* Title */
.event-card h5 {
  font-size: 1.15rem;
  line-height: 1.4;
  margin-bottom: 4px;
  color: var(--blue-dark);
}

/* Description text */
.event-card p {
  font-size: 0.95rem;
  line-height: 1.65;
  color: #374151; /* neutral professional gray */
  margin: 0;
  text-align: left;
}

/* Date styling */
.event-date {
  margin-top: 10px;
  font-size: 0.85rem;
  font-weight: 600;
  color: var(--blue-mid);
  display: flex;
  align-items: center;
  gap: 6px;
}

/* Optional subtle divider */
.event-date::before {
  content: "";
  flex: 1;
  height: 1px;
  background: #e5e7eb;
  margin-right: 6px;
}


  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(8px); }
    to   { opacity: 1; transform: translateY(0); }
  }
</style>

<h3 class="events-title">Events</h3>

<?php
require_once 'config.php';
$conn = db_connect();

if (!$conn) {
    echo '<div class="alert alert-danger text-center">Database connection failed. Please try again later.</div>';
    include 'footer.php';
    exit;
}

$res = $conn->query('SELECT * FROM events ORDER BY date DESC');

if (!$res) {
    echo '<div class="alert alert-danger text-center">Error loading events. Please try again later.</div>';
    include 'footer.php';
    exit;
}

if ($res->num_rows === 0):
?>
  <div class="alert alert-info text-center my-4">No events have been posted yet.</div>

<?php else: ?>
<div class="events-grid">
<?php
  while ($row = $res->fetch_assoc()):
?>

<div class="event-card">

  <!-- Responsive IMG wrapper -->
  <?php if (!empty($row['image'])): ?>
    <div class="event-img-wrapper">
      <img 
        src="uploads/<?php echo htmlspecialchars($row['image']); ?>"
        alt="Event Image"
        class="event-img"
        onerror="this.src='assets/images/fallback.png';"
      >
    </div>
  <?php endif; ?>

  <div class="card-body">

    <h5><?php echo htmlspecialchars($row['title']); ?></h5>

<p>
  <?php echo nl2br(htmlspecialchars($row['description'])); ?>
</p>

<div class="event-date">
  <span><?php echo htmlspecialchars($row['date']); ?></span>
</div>


  </div>
</div>

<?php endwhile; ?>
</div>
<?php endif; ?>

<?php
$conn->close();
include 'footer.php';
?>
