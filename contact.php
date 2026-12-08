<?php
$pageTitle = 'Contact Our Team — reka.ai';
$pageDescription = 'Meet and contact the founding engineering and operations team behind reka.ai.';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="section contact-team-section" id="team-contact">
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
            <h3 class="section-eyebrow">Our Reka</h3>
            <h2 class="section-title">Meet the <em>builders</em> behind reka.ai</h2>
            <p class="section-lede">Whether it's a question, an idea, or just curiosity about AI, we'd love to hear from
              you. Share what's on your mind, challenge our thinking, or simply say hello. Every conversation helps us
              learn, and we're always glad to hear how others see technology shaping their work and their community.</p>
          </div>

          <div class="team-table-wrap card">
            <table class="team-table">
              <tbody>
                <tr>
                  <!-- Person 1 -->
                  <td>
                    <div class="member-photo">
                      <img src="assets/team/member-1.jpg" alt="Loqman Hakim" />
                    </div>
                    <div class="member-info">
                      <span class="member-role">2250509</span>
                      <h4 class="member-name">Nur Loqman Hakim Bin Mohd Nasir</h4>
                      <a href="mailto:loqman@reka.ai" class="member-email">loqman@reka.ai</a>
                    </div>
                  </td>

                  <!-- Person 2 -->
                  <td>
                    <div class="member-photo">
                      <img src="assets/team/member-2.png" alt="Aniq" />
                    </div>
                    <div class="member-info">
                      <span class="member-role">2250497</span>
                      <h4 class="member-name">Nor Aniq Bin Nor Azim </h4>
                      <a href="mailto:aniq@reka.ai" class="member-email">aniq@reka.ai</a>
                    </div>
                  </td>

                  <!-- Person 3 -->
                  <td>
                    <div class="member-photo">
                      <img src="assets/team/member-3.jpg" alt="peter" />
                    </div>
                    <div class="member-info">
                      <span class="member-role">2250515</span>
                      <h4 class="member-name">Peter Chan Wei Soon</h4>
                      <a href="mailto:peter@reka.ai" class="member-email">peter@reka.ai</a>
                    </div>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
