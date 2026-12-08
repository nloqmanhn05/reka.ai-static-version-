<?php
$pageTitle = 'About Us';
$pageDescription = 'About reka.ai — students-turned-builders applying AI to real business problems for Malaysian SMEs.';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="section contact-team-section" id="about">
        <div class="container">
          <div class="back-home-row">
            <a href="index.php" class="back-home-btn">
              <svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                stroke-linejoin="round" aria-hidden="true">
                <path d="M15 10H5" />
                <path d="M10 15l-5-5 5-5" />
              </svg>
              <span>Back home</span>
            </a>
          </div>

          <div class="section-header">
            <h3 class="section-eyebrow">About Us</h3>
            <h2 class="section-title">Students-turned-builders applying AI to <em>real business problems</em></h2>
            <p class="section-lede">Founded by three Computer Science students( Peter Chan Wei Soon, Nor Aniq Nor Azim,
              Nur Loqman Hakim Mohd Nasir ) with deep hands-on experience in
              fintech, UX design, and community scaling.</p>
          </div>

          <div class="about-grid">
            <div class="card team-card">
              <div class="team-photo-frame">
                <video src="assets/video/reka.ai.mp4" autoplay loop muted playsinline preload="metadata"></video>
              </div>
              <div class="team-caption">
                Turn your AI model to your AI Agents.
              </div>
            </div>

            <div class="about-content">
              <h3>Who We Are</h3>
              <p>
                <strong>reka.ai</strong> is a Malaysia-based AI agent studio founded by Peter Chan Wei Soon, Nor Aniq
                Nor Azim,
                and Nur Loqman Hakim Mohd Nasir with practical engineering execution across fintech platforms,
                high-volume payment
                processing, and community technology initiatives.
              </p>
              <p>
                We reject generic conversational chatbots. Instead, we architect autonomous, narrow-scope AI agents that
                integrate directly into your daily operational tools (WhatsApp, Excel, Google Sheets, CRMs, and internal
                ERPs) to systematically eliminate repetitive administrative overhead.
              </p>
            </div>
          </div>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
