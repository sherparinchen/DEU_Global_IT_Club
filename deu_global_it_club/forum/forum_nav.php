<?php
require_once '../functions.php';
?>

<nav class="bg-light border-bottom mb-4">
  <div class="container py-2">

    <ul class="nav nav-pills gap-2">

      <!-- All Questions -->
      <li class="nav-item">
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>"
           href="/deu_global_it_club/forum/index.php">
           All Questions
        </a>
      </li>

      <!-- Ask Question (guest allowed) -->
      <li class="nav-item">
        <a class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'create.php' ? 'active' : '' ?>"
           href="/deu_global_it_club/forum/create.php">
           Ask Question
        </a>
      </li>

      <!-- Admin only -->
      <?php if (is_admin()): ?>
        <li class="nav-item">
          <a class="nav-link"
             href="/deu_global_it_club/forum/admin/manage_posts.php">
             Manage Posts
          </a>
        </li>

        <li class="nav-item">
          <a class="nav-link"
             href="/deu_global_it_club/forum/admin/manage_comments.php">
             Manage Comments
          </a>
        </li>
      <?php endif; ?>

    </ul>

  </div>
</nav>
