<?php
$pageTitle = 'reka.ai Customize Your Agents for Your Business';
$pageDescription = 'reka.ai builds custom autonomous AI agents for Malaysian SMEs. Model-agnostic infrastructure with Claude, Gemini, and GPT.';
$bodyClass = 'home';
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
            <span class="headline-line"><em>AI agents</em> that help</span>
            <span class="headline-line">your business <span class="word-rotator" data-words="escalate,automate,elevate,operate"><em>escalate</em></span></span>
          </h1>

          <p class="lede">
            We design, build, and manage custom AI agents for Malaysian SMEs. We use the best models like Claude,
            Gemini, and
            GPT, so you get the right engine for each task and never get locked into one vendor.
          </p>
        </div>

        <div class="stats">
          <div class="stat">
            <i class="bi bi-cpu stat-icon" aria-hidden="true"></i>
            <span>Multi-Model AI Orchestration</span>
          </div>

          <div class="stat">
            <i class="bi bi-arrow-down-square-fill stat-icon" aria-hidden="true"></i>
            <span>Measurable Reduction in Manual Ops</span>
          </div>

          <div class="stat">
            <i class="bi bi-people stat-icon" aria-hidden="true"></i>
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
          <div class="section-header reveal">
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
              <div class="belief-col reveal">
                <div class="belief-num">01</div>
                <h3 class="belief-title">Build <em>digital literacy</em></h3>
                <p class="belief-desc">
                  We design agents that teach as they work, so people grow more confident and skilled with technology
                  instead of feeling left behind by it.
                </p>
              </div>

              <!-- 02 -->
              <div class="belief-col reveal">
                <div class="belief-num">02</div>
                <h3 class="belief-title">Free people to <em>focus on what matters</em></h3>
                <p class="belief-desc">
                  Our agents take over repetitive, time-consuming tasks, so you and your team can spend your energy on
                  the
                  work that needs your judgment and creativity.
                </p>
              </div>

              <!-- 03 -->
              <div class="belief-col reveal">
                <div class="belief-num">03</div>
                <h3 class="belief-title">Make AI <em>accessible to all</em></h3>
                <p class="belief-desc">
                  Powerful tools shouldn’t be reserved for large companies. We build solutions that are simple to use,
                  affordable to adopt, and open to everyone, whatever their technical background.
                </p>
              </div>
            </div>
          </div>

          <div class="beliefs-footer reveal">
            <span class="beliefs-tagline">AI that works for everyone.</span>
          </div>
        </div>
      </section>

      <!-- Section 5: Contact (§5) -->
      <section class="section" id="contact">
        <div class="container">
          <div class="section-header reveal">
            <h2 class="section-title">Let's find your <em>first agent</em>.</h2>
            <p class="section-lede">Tell us what slows your business down. We'll reply within 1 business day.</p>
          </div>

          <div class="contact-wrap">
            <form id="contact-form" class="contact-form reveal" action="submit-contact.php" method="post" novalidate>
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
                <label for="contact-message-trigger">Which plan are you interested in? *</label>
                <div class="select-picker" data-select-picker>
                  <input type="hidden" id="contact-message" name="message" class="form-input" required
                    aria-describedby="contact-message-msg" />
                  <button type="button" id="contact-message-trigger" class="select-picker-trigger" data-empty="true"
                    aria-haspopup="listbox" aria-expanded="false" aria-controls="contact-message-popover"
                    aria-describedby="contact-message-msg">
                    <span class="select-picker-label">Select a plan...</span>
                    <i class="bi bi-chevron-down picker-icon" aria-hidden="true"></i>
                  </button>
                  <div id="contact-message-popover" class="select-popover" role="listbox" aria-label="Select a plan"
                    hidden>
                    <button type="button" class="select-option" role="option" data-value="Custom Coding">
                      <span>Custom Coding</span>
                      <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="select-option" role="option" data-value="SME Plan Agents">
                      <span>SME Plan Agents</span>
                      <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="select-option" role="option" data-value="Starter AI Agent System">
                      <span>Starter AI Agent System</span>
                      <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                    </button>
                    <button type="button" class="select-option" role="option" data-value="Custom Agent System">
                      <span>Custom Agent System</span>
                      <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                    </button>
                  </div>
                </div>
                <span id="contact-message-msg" class="field-msg"
                  data-support="Choose the plan that best fits your needs" data-error="Please select a plan">Choose the
                  plan that best fits your needs</span>
              </div>

              <div class="form-row">
                <div class="form-group">
                  <label for="contact-date-trigger">Meeting Date *</label>
                  <div class="date-picker" data-date-picker>
                    <input type="hidden" id="contact-date" name="meeting_date" class="form-input" required
                      aria-describedby="contact-date-msg" />
                    <button type="button" id="contact-date-trigger" class="date-picker-trigger" data-empty="true"
                      aria-haspopup="dialog" aria-expanded="false" aria-controls="contact-date-popover"
                      aria-describedby="contact-date-msg">
                      <span class="date-picker-label">Select date</span>
                      <i class="bi bi-chevron-down picker-icon" aria-hidden="true"></i>
                    </button>
                    <div id="contact-date-popover" class="date-popover" role="dialog" aria-label="Choose meeting date"
                      hidden>
                      <div class="calendar-header">
                        <button type="button" class="calendar-nav-btn" data-cal-prev aria-label="Previous month">
                          <i class="bi bi-chevron-left" aria-hidden="true"></i>
                        </button>
                        <div class="calendar-caption-dropdowns">
                          <select class="calendar-select" data-cal-month aria-label="Month"></select>
                          <select class="calendar-select" data-cal-year aria-label="Year"></select>
                        </div>
                        <button type="button" class="calendar-nav-btn" data-cal-next aria-label="Next month">
                          <i class="bi bi-chevron-right" aria-hidden="true"></i>
                        </button>
                      </div>
                      <div class="calendar-weekdays" aria-hidden="true">
                        <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
                      </div>
                      <div class="calendar-grid" data-cal-grid></div>
                    </div>
                  </div>
                  <span id="contact-date-msg" class="field-msg" data-support="Pick a date for our discovery call"
                    data-error="Please select a meeting date">Pick a date for our discovery call</span>
                </div>
                <div class="form-group">
                  <label for="contact-time">Meeting Time *</label>
                  <input type="time" id="contact-time" name="meeting_time" step="1" value="10:30:00"
                    class="form-input form-input-time" required aria-describedby="contact-time-msg" />
                  <span id="contact-time-msg" class="field-msg" data-support="Preferred time (MYT / GMT+8)"
                    data-error="Please select a meeting time">Preferred time (MYT / GMT+8)</span>
                </div>
              </div>

              <div class="form-submit-row">
                <button type="submit" class="btn btn-solid">
                  <span>Submit</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </section>
      <div id="form-status" class="form-status" role="status" aria-live="polite"></div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
