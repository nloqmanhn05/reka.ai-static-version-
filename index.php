<?php
$pageTitle = 'reka.ai Customize Your Agents for Your Business';
$pageDescription = 'reka.ai builds custom autonomous AI agents for Malaysian SMEs. Model-agnostic infrastructure with Claude, Gemini, and GPT.';
$bodyClass = '';
$isHome = true;
$extraHead = <<<'HTML'
  <meta property="og:title" content="reka.ai Customize Your Agents for Your Business" />
  <meta property="og:description"
    content="Custom AI agents built around how your business actually works. Zero vendor lock-in." />
  <meta property="og:type" content="website" />
  <meta name="twitter:card" content="summary_large_image" />
HTML;

require __DIR__ . '/includes/header.php';
?>
    <main>
      <!-- Section 1: Hero -->
      <section class="hero" id="top">
        <div class="hero-copy">
          <h1 class="hero-h1">
            <span class="headline-line"><em>AI agents</em> that helps</span>
            <span class="headline-line">your business <em>escalate</em></span>
          </h1>

          <p class="lede">
            We design, build, and manage custom AI agents for Malaysian SMEs. We use the best model liek Claude,
            Gemini, and
            GPT, so you get the right engine for each task and never get locked into one vendor.
          </p>
        </div>

        <div class="stats">
          <div class="stat">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <defs>
                <linearGradient id="pillGrad1" x1="3" y1="2" x2="14" y2="22" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#ffffff" stop-opacity="0.38" />
                  <stop offset="100%" stop-color="#3a3a3a" stop-opacity="0.62" />
                </linearGradient>
                <linearGradient id="pillGrad2" x1="3" y1="2" x2="14" y2="22" gradientUnits="userSpaceOnUse">
                  <stop offset="0%" stop-color="#3a3a3a" stop-opacity="0.38" />
                  <stop offset="100%" stop-color="#ffffff" stop-opacity="0.62" />
                </linearGradient>
              </defs>
              <rect x="3.4" y="2.6" width="7.2" height="18.8" rx="3.6" fill="url(#pillGrad1)" />
              <rect x="13.4" y="2.6" width="7.2" height="18.8" rx="3.6" fill="url(#pillGrad2)" />
              <rect x="9.2" y="10.9" width="5.6" height="2.2" rx="1.1" fill="#4a4a4a" />
            </svg>
            <span>Multi-Model AI Orchestration</span>
          </div>

          <div class="stat">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <rect x="2.4" y="2.4" width="19.2" height="19.2" rx="6.2" fill="#ffffff" />
              <path d="M12 7.1v7.4" stroke="#111111" stroke-width="1.85" stroke-linecap="round" />
              <path d="M8.15 12.35L12 16.2l3.85-3.85" stroke="#111111" stroke-width="1.85" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
            <span>Measurable Reduction in Manual Ops</span>
          </div>

          <div class="stat">
            <svg class="stat-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
              stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
              <circle cx="9" cy="7" r="4"></circle>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
              <path d="M16 3.13a4 4 0 0 1 0 7.75"></path>
            </svg>
            <span>Engineered for Local Malaysian Operators</span>
          </div>
        </div>
      </section>

      <!-- Section 2: We Believe -->
      <section class="section beliefs-section" id="beliefs">
        <div class="beliefs-bg-video">
          <video autoplay muted loop playsinline preload="auto">
            <source src="assets/video/we-believe.mp4" type="video/mp4" />
          </video>
          <div class="beliefs-bg-overlay"></div>
        </div>

        <div class="container">
          <div class="section-header">
            <h3 class="section-eyebrow">Our Core</h3>
            <h2 class="section-title">We <em>Believe</em></h2>
            <p class="section-lede">
              We create custom AI agents to give everyone, from small businesses to first-time users, the same advantage
              that big companies already have.
            </p>
          </div>

          <div class="beliefs-table-card card">
            <div class="beliefs-table-grid">
              <!-- 01 -->
              <div class="belief-col">
                <div class="belief-num">01</div>
                <h3 class="belief-title">Build <em>digital literacy</em></h3>
                <p class="belief-desc">
                  We design agents that teach as they work, so people grow more confident and skilled with technology
                  instead of feeling left behind by it.
                </p>
              </div>

              <!-- 02 -->
              <div class="belief-col">
                <div class="belief-num">02</div>
                <h3 class="belief-title">Free people to <em>focus on what matters</em></h3>
                <p class="belief-desc">
                  Our agents take over repetitive, time-consuming tasks, so you and your team can spend your energy on
                  the
                  work that needs your judgment and creativity.
                </p>
              </div>

              <!-- 03 -->
              <div class="belief-col">
                <div class="belief-num">03</div>
                <h3 class="belief-title">Make AI <em>accessible to all</em></h3>
                <p class="belief-desc">
                  Powerful tools shouldn’t be reserved for large companies. We build solutions that are simple to use,
                  affordable to adopt, and open to everyone, whatever their technical background.
                </p>
              </div>
            </div>
          </div>

          <div class="beliefs-footer">
            <span class="beliefs-tagline">AI that works for everyone.</span>
          </div>
        </div>
      </section>

      <!-- Section 5: Contact (§5) -->
      <section class="section" id="contact">
        <div class="container">
          <div class="section-header">
            <h2 class="section-title">Let's find your <em>first agent</em>.</h2>
            <p class="section-lede">Tell us what slows your business down. We'll reply within 1 business day.</p>
          </div>

          <div class="contact-wrap">
            <form id="contact-form" class="contact-form" action="submit-contact.php" method="post" novalidate>
              <div class="form-row">
                <div class="form-group">
                  <label for="contact-name">Contact Person *</label>
                  <input type="text" id="contact-name" name="name" class="form-input" placeholder="e.g. Amirul Hakim"
                    required aria-describedby="contact-name-msg" />
                  <span id="contact-name-msg" class="field-msg" data-support="Full name for correspondence"
                    data-error="Please enter your name">Full name for correspondence</span>
                </div>
                <div class="form-group">
                  <label for="contact-email">Email Address *</label>
                  <input type="email" id="contact-email" name="email" class="form-input" placeholder="amirul@company.my"
                    required aria-describedby="contact-email-msg" />
                  <span id="contact-email-msg" class="field-msg" data-support="We will send our response here"
                    data-error="Enter a valid email address (e.g. name@company.my)">We will send our response
                    here</span>
                </div>
              </div>

              <div class="form-group">
                <label for="contact-company">Company Name <span>(Optional)</span></label>
                <input type="text" id="contact-company" name="company" class="form-input"
                  placeholder="e.g. Nexus Logistics Sdn Bhd" aria-describedby="contact-company-msg" />
                <span id="contact-company-msg" class="field-msg" data-support="Your registered business or brand"
                  data-error="">Your registered business or brand</span>
              </div>

              <div class="form-group">
                <label for="contact-message">Which plan are you interested in? *</label>
                <select id="contact-message" name="message" class="form-select" required
                  aria-describedby="contact-message-msg">
                  <option value="" disabled selected>Select a plan...</option>
                  <option value="Custom Coding">Custom Coding</option>
                  <option value="SME Plan Agents">SME Plan Agents</option>
                  <option value="Starter AI Agent System">Starter AI Agent System</option>
                  <option value="Custom Agent System">Custom Agent System</option>
                </select>
                <span id="contact-message-msg" class="field-msg"
                  data-support="Choose the plan that best fits your needs" data-error="Please select a plan">Choose the
                  plan that best fits your needs</span>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="contact-date">Meeting Date *</label>
                  <input type="date" id="contact-date" name="meeting_date" class="form-input" required
                    aria-describedby="contact-date-msg" />
                  <span id="contact-date-msg" class="field-msg" data-support="Pick a date for our discovery call"
                    data-error="Please select a meeting date">Pick a date for our discovery call</span>
                </div>
                <div class="form-group">
                  <label for="contact-time">Meeting Time *</label>
                  <input type="time" id="contact-time" name="meeting_time" class="form-input" required
                    aria-describedby="contact-time-msg" />
                  <span id="contact-time-msg" class="field-msg" data-support="Preferred time (MYT / GMT+8)"
                    data-error="Please select a meeting time">Preferred time (MYT / GMT+8)</span>
                </div>
              </div>

              <div class="form-submit-row">
                <button type="submit" class="btn btn-solid">
                  <span>Submit</span>
                </button>
              </div>

              <div id="form-status" class="form-status" role="status"></div>
            </form>
          </div>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
