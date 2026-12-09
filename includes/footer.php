<?php
$isHome = $isHome ?? false;
$logoHref = $isHome ? '#top' : 'index.php';
?>
    <!-- Footer -->
    <footer class="site-footer">
      <div class="footer-inner">
        <div class="footer-left">
          <a href="<?= $logoHref ?>" class="logo" aria-label="reka.ai">
            <span>reka<span class="logo-suffix">.ai</span></span>
          </a>
          <span class="footer-tagline">© 2026 reka.ai. All rights reserved.</span>
        </div>

        <nav class="footer-links" aria-label="Footer Navigation">
          <div class="footer-col">
            <h4 class="footer-col-title">Company</h4>
            <ul class="footer-list">
              <li><a href="about.php" class="footer-link">About</a></li>
              <li><a href="experience.php" class="footer-link">Experience</a></li>
              <li><a href="princing.php" class="footer-link">Services</a></li>
              <li><a href="contact.php" class="footer-link">Contact</a></li>
            </ul>
          </div>

          <div class="footer-col">
            <h4 class="footer-col-title">Reference</h4>
            <ul class="footer-list">
              <li><a href="https://x.ai/company" target="_blank" rel="noopener noreferrer" class="footer-link">x.ai</a>
              </li>
            </ul>
          </div>
        </nav>
      </div>
    </footer>
  </div>

  <script src="src/js/main.js?v=2.4" defer></script>
</body>

</html>
