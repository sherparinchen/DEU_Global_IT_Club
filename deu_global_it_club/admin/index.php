<?php
declare(strict_types=1);

require_once '../functions.php';
require_once '../config.php';

require_login();
require_admin();

$user = $_SESSION['user'];

include '../header.php';
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
.dashboard-title {
    font-size: 2rem;
    font-weight: 700;
    color: #212529;
    text-align: center;
    margin-bottom: 0.25rem;
}

.dashboard-sub {
    text-align: center;
    color: #6c757d;
    margin-bottom: 2rem;
    font-size: 0.95rem;
}

.dashboard-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.25rem;
}

.dash-card {
    background: #ffffff;
    border-radius: 1rem;
    padding: 1.75rem 1.5rem;
    text-align: center;
    border: 1px solid #e9ecef;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    transition: transform 0.25s ease, box-shadow 0.25s ease;
    display: flex;
    flex-direction: column;
    height: 100%;
}

.dash-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 28px rgba(0,0,0,0.14);
}

.dash-icon {
    font-size: 2.5rem;
    color: #0d6efd;
    margin-bottom: 0.75rem;
}

.dash-card h5 {
    font-weight: 600;
    margin-bottom: 0.5rem;
}

.dash-desc {
    font-size: 0.85rem;
    color: #6c757d;
    margin-bottom: 1rem;
}

.dash-btn {
    margin-top: auto;
    font-weight: 600;
}
</style>

<div class="container py-4">

    <h3 class="dashboard-title">Admin Dashboard</h3>
    <p class="dashboard-sub">
        Logged in as <strong><?= e($user['username']); ?></strong>
        · Role: <?= e($user['role']); ?>
    </p>

    <div class="dashboard-grid">

        <div class="dash-card">
            <i class="bi bi-calendar-event dash-icon"></i>
            <h5>Manage Events</h5>
            <p class="dash-desc">Create, update, and organize club events.</p>
            <a href="events_crud.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

        <div class="dash-card">
            <i class="bi bi-people dash-icon"></i>
            <h5>Manage Members</h5>
            <p class="dash-desc">View, edit, and control member access.</p>
            <a href="members_crud.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

        <div class="dash-card">
            <i class="bi bi-images dash-icon"></i>
            <h5>Manage Gallery</h5>
            <p class="dash-desc">Upload and organize gallery images.</p>
            <a href="gallery_crud.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

        <div class="dash-card">
            <i class="bi bi-chat-left-text dash-icon"></i>
            <h5>Forum Moderation</h5>
            <p class="dash-desc">View, Manage and Edit Threads.</p>
            <a href="forum_manage.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

        <div class="dash-card">
            <i class="bi bi-envelope dash-icon"></i>
            <h5>Messages</h5>
            <p class="dash-desc">Read and manage contact messages.</p>
            <a href="messages.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

        <div class="dash-card">
            <i class="bi bi-gear dash-icon"></i>
            <h5>Account Settings</h5>
            <p class="dash-desc">Update your profile and password.</p>
            <a href="account_settings.php" class="btn btn-outline-primary dash-btn">
                Open
            </a>
        </div>

    </div>
</div>

<?php include '../footer.php'; ?>
