

<!-- ============================================================
     MODERN BLUE THEMED FOOTER
============================================================ -->
<footer class="footer-custom mt-5">
  <div class="container text-center py-4">

    <div class="footer-brand fw-bold mb-2">
      DEU Global IT Club
    </div>

    <small class="footer-text">
      © <?php echo date('Y'); ?> DEU Global IT Club — All Rights Reserved
    </small>

    <div class="mt-3">
      <a href="/deu_global_it_club/privacy.php" class="footer-link">Privacy Policy</a>
      <span class="mx-2 text-light opacity-50">|</span>
      <a href="/deu_global_it_club/contact.php" class="footer-link">Contact</a>
    </div>

  </div>
</footer>

<!-- ============================================================
     JS + ERROR FALLBACK
============================================================ -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        onerror="console.error('Bootstrap failed to load.')">
</script>

<script src="/deu_global_it_club/assets/js/main.js"
        onerror="console.error('main.js failed to load — check file path!')">
</script>

</body>
</html>

<!-- ============================================================
     FOOTER STYLES
============================================================ -->
<style>
  :root {
    --blue-dark: #0a1e3f;
    --blue-mid:  #1d4e89;
    --blue-light:#4fa3ff;
    --blue-soft:#d7e9ff;
  }

  .footer-custom {
    background: linear-gradient(180deg, var(--blue-dark), var(--blue-mid));
    color: #d7e9ff;
    box-shadow: 0 -5px 25px rgba(0,0,0,0.25);
  }

  .footer-brand {
    font-size: 1.3rem;
    color: #fff;
    letter-spacing: 0.5px;
  }

  .footer-text {
    color: #d7e9ff;
    opacity: 0.85;
  }

  .footer-link {
    color: var(--blue-light);
    text-decoration: none;
    font-weight: 500;
    transition: 0.2s ease;
  }

  .footer-link:hover {
    color: #72c3ff;
    text-decoration: underline;
  }

  /* RESPONSIVENESS */
  @media (max-width: 575px) {
    .footer-brand { font-size: 1.1rem; }
    .footer-link { display: inline-block; margin-top: 5px; }
  }
</style>
