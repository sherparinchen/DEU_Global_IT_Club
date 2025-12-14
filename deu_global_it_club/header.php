<?php
require_once 'functions.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DEU Global IT Club</title>
  
  <!-- Bootstrap CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" href="/deu_global_it_club/assets/images/logo.svg">
  <style>
    /* =============================
       ADVANCED BLUE THEME VARIABLES
    ============================== */
    :root {
      --blue-dark: #06172f;
      --blue-mid: #0f3568;
      --blue-light: #4fa3ff;
      --blue-bright: #7ec2ff;
      --blue-soft: #d7e9ff;
    }

    /* =============================
       NAVBAR MODERN DESIGN
    ============================== */
    .navbar-custom {
      background: linear-gradient(95deg, var(--blue-dark), var(--blue-mid));
      padding: 14px 0;
      box-shadow: 0 6px 25px rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(8px);
      position: sticky;
      top: 0;
      z-index: 9999;
    }

    .navbar-brand {
      font-weight: 800;
      font-size: clamp(1.2rem, 2vw, 1.6rem);
      letter-spacing: 0.4px;
      color: #fff !important;
      display: flex;
      align-items: center;
      gap: 10px;
      text-transform: uppercase;
      text-shadow: 0 0 8px rgba(100, 170, 255, 0.6);
    }

    /* Logo image */
    #logo img {
      width: 70px;
      height: 70px;
      object-fit: contain;
      display: block;
    }

    /* Logo fallback circle if image fails */
    .logo-fallback {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      background: var(--blue-light);
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
      font-size: 1rem;
      box-shadow: 0 0 10px rgba(79, 163, 255, 0.7);
    }

    .navbar-nav .nav-link {
      color: #e3f1ff !important;
      font-weight: 500;
      margin-right: 10px;
      transition: 0.25s ease;
      letter-spacing: 0.2px;
      font-size: 1rem;
      padding: 8px 10px;
      border-radius: 6px;
    }

    .navbar-nav .nav-link:hover,
    .navbar-nav .nav-link:focus {
      color: var(--blue-bright) !important;
      background: rgba(255, 255, 255, 0.07);
      transform: translateY(-2px);
    }

    .navbar-nav .nav-link.active {
      color: var(--blue-bright) !important;
      font-weight: 700;
      background: rgba(255, 255, 255, 0.12);
    }

    /* Login Button */
    .btn-login {
      background: var(--blue-light);
      border: none;
      font-weight: 600;
      padding: 8px 20px;
      border-radius: 8px;
      transition: 0.3s ease;
      color: #002a52 !important;
      box-shadow: 0 0 12px rgba(79, 163, 255, 0.5);
    }

    .btn-login:hover {
      background: var(--blue-bright);
      transform: translateY(-2px);
    }

    /* Admin links */
    .navbar-nav .admin-link {
      color: #bcdcff !important;
      font-weight: 500;
    }

    .navbar-toggler {
      border-color: rgba(255, 255, 255, 0.4);
    }

    .navbar-toggler-icon {
      filter: brightness(0) invert(1);
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
      .navbar-nav .nav-link {
        margin-bottom: 6px;
        font-size: 1.05rem;
      }
      .btn-login {
        width: 100%;
        margin-top: 10px;
      }
    }

    @media (max-width: 480px) {
      .navbar-brand {
        font-size: 1.1rem;
      }
    }
  </style>
</head>

<body>

<!-- =============================
     CONNECTION & JS ERROR HANDLER
============================== -->
<div id="connectionAlert" class="alert alert-danger text-center py-2 d-none"></div>

<script>
  // Connection Loss Detection
  window.addEventListener("offline", () => {
    const a = document.getElementById("connectionAlert");
    a.textContent = "⚠️ No internet connection detected.";
    a.classList.remove("d-none");
  });

  window.addEventListener("online", () => {
    const a = document.getElementById("connectionAlert");
    a.textContent = "";
    a.classList.add("d-none");
  });

  // JS Error Handler (soft)
  window.onerror = function(message, source, lineno) {
    console.warn("Frontend error:", message);
  };
</script>

<!-- =============================
        NAVBAR
============================== -->
<nav class="navbar navbar-expand-lg navbar-custom">
  <div class="container">

    <!-- ===== LOGO / BRAND ===== -->
    <a class="navbar-brand" href="/deu_global_it_club/">

      <!-- Actual logo image -->
      <div id="logo">
        <img src="/deu_global_it_club/assets/images/logo.png" alt="DEU Global IT Club Logo" 
             onerror="this.style.display='none'; this.nextElementSibling.style.display='flex'">
      </div>

      <!-- Fallback if image fails -->
      <div class="logo-fallback" style="display:none;">IT</div>

      DEU Global IT Club
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navmenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse mt-3 mt-lg-0" id="navmenu">

      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/about.php">About</a></li>
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/events.php">Events</a></li>
        <li class="nav-item">
  <a class="nav-link <?= str_contains($_SERVER['REQUEST_URI'], '/forum') ? 'active' : '' ?>"
     href="/deu_global_it_club/forum/index.php">
     Forum
  </a>
</li>
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/members.php">Members</a></li>
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/gallery.php">Gallery</a></li>
        <li class="nav-item"><a class="nav-link" href="/deu_global_it_club/contact.php">Contact</a></li>
      </ul>

      <ul class="navbar-nav ms-auto">
        <?php if(is_logged_in()): ?>
          <li class="nav-item"><a class="nav-link admin-link" href="/deu_global_it_club/admin/">Admin Panel</a></li>
          <li class="nav-item"><a class="nav-link admin-link" href="/deu_global_it_club/admin/logout.php">Logout</a></li>

        <?php else: ?>
          <li class="nav-item">
            <a class="btn-login" href="/deu_global_it_club/admin/login.php" style="text-decoration: none"> Admin Login</a>
          </li>
        <?php endif; ?>
      </ul>


    </div>
  </div>
</nav>

<div class="container my-4">
