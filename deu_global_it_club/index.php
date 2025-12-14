<?php include 'header.php'; ?>

<style>
/* ============================
   BLUE THEME COLORS
============================= */
:root {
    --blue-dark: #0a1e3f;
    --blue-mid: #1d4e89;
    --blue-light: #4fa3ff;
    --blue-soft: #e8f3ff;
}

/* ============= HERO SECTION ============= */
.hero-section {
    position: relative;
    background: linear-gradient(
        rgba(10, 30, 63, 0.75), 
        rgba(10, 30, 63, 0.75)
    ),
    url('assets/images/background_login.jpg') no-repeat center center / cover;
    color: white;
    padding: 140px 0;
    text-align: center;
}

.hero-content {
    position: relative;
    z-index: 2;
    animation: fadeIn 1s ease;
}

.hero-content h1 {
    font-size: 3.2rem;
    font-weight: 800;
    letter-spacing: 1px;
    color: #ffffff;
}

.hero-content p {
    opacity: 0.9;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
}

/* ============= WHAT WE DO CARDS ============= */
.info-card {
    transition: 0.3s;
    border-radius: 15px;
    padding: 30px;
    background: white;
    border: 1px solid var(--blue-soft);
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
}

.info-card h5 {
    color: var(--blue-mid);
}

.info-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.18);
}

/* ============= EVENT CARDS ============= */
.event-card {
    border-radius: 15px;
    overflow: hidden;
    border: 1px solid var(--blue-soft);
    background: white;
    box-shadow: 0 8px 20px rgba(0,0,0,0.10);
    transition: 0.3s ease;
}

.event-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.18);
}

.event-card img {
    width: 100%;
    height: 260px;
    object-fit: cover;
}

.event-body h5 {
    color: var(--blue-dark);
}
/* ============= EVENT CARD FIXES ============= */
.event-card {
    display: flex;
    flex-direction: row;
    gap: 20px;
}

.event-card img {
    width: 35%;
    height: 220px;
    object-fit: cover;
    flex-shrink: 0;
}

/* Text container */
.event-body {
    flex: 1;
}

/* Limit description to 3 lines (desktop) */
.event-body p {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* Mobile stays stacked */
@media (max-width: 768px) {
    .event-card {
        flex-direction: column;
    }

    .event-card img {
        width: 100%;
        height: 260px;
    }

    .event-body p {
        -webkit-line-clamp: unset;
    }
}


.event-body small {
    color: var(--blue-mid);
}

.btn-primary {
    background: var(--blue-mid);
    border-color: var(--blue-mid);
}

.btn-primary:hover {
    background: var(--blue-dark);
    border-color: var(--blue-dark);
}

/* ============= RECENT DISCUSSIONS ============= */
.discussion-card {
    border-radius: 14px;
    background: white;
    border: 1px solid var(--blue-soft);
    padding: 20px;
    height: 100%;
    transition: 0.3s ease;
    box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.discussion-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 28px rgba(0,0,0,0.15);
}

.discussion-card h6 {
    color: var(--blue-dark);
    font-weight: 700;
}

.discussion-meta {
    font-size: 0.85rem;
    color: var(--blue-mid);
}

.discussion-card p {
    font-size: 0.95rem;
    color: #555;
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

</style>

<!-- =========================
     HERO SECTION
========================= -->
<section class="hero-section">
    <div class="hero-content container">
        <h1>DEU Global IT Club</h1>
        <p class="lead mt-3 fs-4">
            Inspiring innovation, collaboration, and excellence in technology.
        </p>
    </div>
</section>

<!-- =========================
     ABOUT SECTION
========================= -->
<div class="container py-5">
    
    <div class="text-center mb-5">
        <h2 class="fw-bold display-6" style="color: var(--blue-dark);">Who We Are</h2>
        <p class="text-muted fs-5 mt-3 px-md-5">
            The DEU Global IT Club is a student-driven community dedicated to promoting 
            learning, innovation, and hands-on experience in the world of Information Technology.
            We empower students through workshops, projects, competitions, and leadership opportunities.
        </p>
    </div>

    <!-- ============= WHAT WE DO ============= -->
    <div class="row text-center mb-5">

        <div class="col-md-4 mb-4">
            <div class="info-card h-100">
                <h5 class="fw-bold mb-3">💡 Workshops</h5>
                <p class="text-muted">Hands-on sessions covering programming, AI, cybersecurity, and more.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="info-card h-100">
                <h5 class="fw-bold mb-3">🤝 Collaboration</h5>
                <p class="text-muted">Students work together on real-world tech projects and innovation challenges.</p>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="info-card h-100">
                <h5 class="fw-bold mb-3">🚀 Innovation</h5>
                <p class="text-muted">We join hackathons, competitions, and national tech events to grow skills.</p>
            </div>
        </div>

    </div>

    <!-- =========================
     RECENT DISCUSSIONS
========================= -->
<h3 class="fw-bold text-center mb-4" style="color: var(--blue-dark);">
    Recent Discussions
</h3>

<div class="row mb-5">
<?php
require_once 'config.php';
$conn = db_connect();

$stmt = $conn->prepare(
    "SELECT id, title, content, created_at
     FROM forum_posts
     WHERE status = 'approved'
     ORDER BY created_at DESC
     LIMIT 3"
);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0):
    while ($d = $result->fetch_assoc()):
?>
    <div class="col-md-4 mb-4">
        <div class="discussion-card">
            <h6>
                <?= htmlspecialchars($d['title']) ?>
            </h6>

            <div class="discussion-meta mb-2">
                🕒 <?= htmlspecialchars(date('M d, Y', strtotime($d['created_at']))) ?>
            </div>

            <p>
                <?= htmlspecialchars(
                    mb_strimwidth($d['content'], 0, 160, '...')
                ) ?>
            </p>

            <a href="forum/view.php?id=<?= (int)$d['id'] ?>"
               class="fw-bold text-decoration-none"
               style="color: var(--blue-mid);">
                Join Discussion →
            </a>
        </div>
    </div>
<?php
    endwhile;
else:
?>
    <p class="text-muted text-center">
        No discussions yet. Be the first to start one.
    </p>
<?php
endif;

$stmt->close();
$conn->close();
?>
</div>

<div class="text-center mb-5">
    <a href="forum/index.php" class="btn btn-primary btn-lg fw-bold px-4">
        View All Discussions
    </a>
</div>


    <!-- =========================
         UPCOMING EVENTS
    ========================= -->
    <h3 class="fw-bold text-center mb-4" style="color: var(--blue-dark);">Upcoming Events</h3>

    <?php
    require_once 'config.php';
    $conn = db_connect();

    $stmt = $conn->prepare("SELECT title, description, date, image 
                            FROM events 
                            ORDER BY date DESC 
                            LIMIT 3");
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0):
        while ($row = $result->fetch_assoc()):
    ?>

    <div class="event-card mb-4">
        <?php if (!empty($row['image'])): ?>
            <img src="uploads/<?php echo htmlspecialchars($row['image']); ?>">
        <?php endif; ?>

        <div class="event-body p-3">
            <h5 class="fw-bold">
                <?php echo htmlspecialchars($row['title']); ?>
            </h5>

            <p class="text-muted">
    <?php
        echo htmlspecialchars(
            mb_strimwidth($row['description'], 0, 220, '...')
        );
    ?>
</p>

<a href="events.php" class="fw-bold text-decoration-none" style="color: var(--blue-mid);">
    Read More →
</a>


            <small>
                📅 <?php echo htmlspecialchars($row['date']); ?>
            </small>
        </div>
    </div>

    <?php endwhile; else: ?>

        <p class="text-muted text-center">No upcoming events at the moment.</p>

    <?php endif;

    $stmt->close();
    $conn->close();
    ?>

    <div class="text-center mt-4">
        <a href="events.php" class="btn btn-primary btn-lg fw-bold px-4">
            View More Events
        </a>
    </div>

</div>

<?php include 'footer.php'; ?>
