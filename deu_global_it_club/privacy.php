<?php
declare(strict_types=1);

require_once __DIR__ . '/header.php';
?>

<div class="container my-5">

  <div class="text-center mb-5">
    <h2 class="fw-bold">Privacy Policy</h2>
    <p class="text-muted">
      DEU Global IT Club · Last updated: <?= date('F Y') ?>
    </p>
  </div>

  <div class="card shadow-sm">
    <div class="card-body p-4">

      <h5 class="fw-semibold">1. Introduction</h5>
      <p>
        DEU Global IT Club respects your privacy and is committed to protecting
        user data across our website and forum platform.
      </p>

      <h5 class="fw-semibold mt-4">2. Information We Collect</h5>
      <ul>
        <li>Forum posts, comments, and replies</li>
        <li>Optional names or anonymous identifiers</li>
        <li>Uploaded images and avatars</li>
        <li>Admin login credentials (securely hashed)</li>
      </ul>

      <h5 class="fw-semibold mt-4">3. How We Use Data</h5>
      <ul>
        <li>Display discussions and content</li>
        <li>Moderate forum activity</li>
        <li>Maintain platform security</li>
      </ul>

      <h5 class="fw-semibold mt-4">4. Cookies & Sessions</h5>
      <p>
        Sessions are used only for authentication. No third-party trackers
        or advertisements are used.
      </p>

      <h5 class="fw-semibold mt-4">5. Data Control</h5>
      <p>
        Administrators may remove posts or comments that violate guidelines.
        Users may post anonymously where allowed.
      </p>

      <h5 class="fw-semibold mt-4">6. Security</h5>
      <p>
        Reasonable safeguards are implemented, but no system is completely secure.
      </p>

      <h5 class="fw-semibold mt-4">7. Contact</h5>
      <p>
        For privacy concerns, please contact the DEU Global IT Club administrators.
      </p>

    </div>
  </div>

</div>

<?php require_once __DIR__ . '/footer.php'; ?>
