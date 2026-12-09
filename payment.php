<?php
$catalog = require __DIR__ . '/includes/packages.php';
$allPackages = $catalog['packages'];
$paymentMethods = $catalog['payment_methods'];
$paymentMethodIcons = $catalog['payment_method_icons'] ?? [];
$timeline = $catalog['timeline'];

$packages = $allPackages;

$requestedPackage = strtolower(trim((string) ($_GET['package'] ?? 'starter')));
$selectedKey = array_key_exists($requestedPackage, $packages) ? $requestedPackage : 'starter';
$selectedPackage = $packages[$selectedKey];
$isSelectedBuyable = !empty($selectedPackage['buyable']);

function pe(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pageTitle = 'Checkout — ' . $selectedPackage['name'] . ' — reka.ai';
$pageDescription = 'Review and place your ' . $selectedPackage['name'] . ' package order with reka.ai.';
$pricingNavLabel = 'Services';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="section" id="checkout">
        <div class="container">
          <?php
          $breadcrumbs = [
              ['label' => 'Services', 'href' => 'princing.php'],
              ['label' => 'Checkout (' . $selectedPackage['name'] . ')'],
          ];
          require __DIR__ . '/includes/breadcrumb.php';
          ?>

          <div class="section-header">
            <h3 class="section-eyebrow">Step 2 of 2</h3>
            <h2 class="section-title">Review your <em>order</em></h2>
            <p class="section-lede">Confirm your details, package and preferred payment method. We will send your
              invoice and onboarding details within 1 business day.</p>
          </div>

          <div class="payment-grid">
            <form id="payment-form" class="contact-form" action="submit-payment.php" method="POST"
              data-packages="<?= pe(json_encode($packages, JSON_UNESCAPED_UNICODE)) ?>"
              novalidate>
              <div class="form-row">
                <div class="form-group">
                  <label for="payment-name">Full Name *</label>
                  <input type="text" id="payment-name" name="name" class="form-input" placeholder="e.g. Ahmad Razak"
                    required aria-describedby="payment-name-msg" />
                  <span id="payment-name-msg" class="field-msg" data-support="Your full name or person in charge"
                    data-error="Please enter your full name">Your full name or person in charge</span>
                </div>

                <div class="form-group">
                  <label for="payment-email">Email Address *</label>
                  <input type="email" id="payment-email" name="email" class="form-input" placeholder="name@company.my"
                    required aria-describedby="payment-email-msg" />
                  <span id="payment-email-msg" class="field-msg" data-support="Where we'll send your invoice"
                    data-error="Enter a valid email address">Where we'll send your invoice</span>
                </div>
              </div>

              <div class="form-group">
                <label for="payment-phone">Phone Number *</label>
                <input type="tel" id="payment-phone" name="phone" class="form-input" placeholder="e.g. +60 12-345 6789"
                  required aria-describedby="payment-phone-msg" />
                <span id="payment-phone-msg" class="field-msg" data-support="For WhatsApp or kickoff coordination"
                  data-error="Enter a valid phone number (e.g. +60 12-345 6789)">For WhatsApp or kickoff coordination</span>
              </div>

              <div class="form-group">
                <div class="label-row">
                  <label for="payment-package-trigger">Package *</label>
                  <a href="princing.php" class="change-plan-link">Compare all plans</a>
                </div>
                <div id="payment-package-picker" class="select-picker" data-select-picker
                  data-default-label="Select a package...">
                  <input type="hidden" id="payment-package" name="package" class="form-input"
                    value="<?= pe($selectedKey) ?>" required
                    aria-describedby="payment-package-msg" />
                  <button type="button" id="payment-package-trigger" class="select-picker-trigger" data-empty="false"
                    aria-haspopup="listbox" aria-expanded="false" aria-controls="payment-package-popover"
                    aria-describedby="payment-package-msg">
                    <span class="select-picker-label"><?= pe($selectedPackage['name'] . ' (' . $selectedPackage['price_label'] . ')') ?></span>
                    <i class="bi bi-chevron-down picker-icon" aria-hidden="true"></i>
                  </button>
                  <div id="payment-package-popover" class="select-popover" role="listbox" aria-label="Package" hidden>
                    <?php foreach ($packages as $key => $pkg): ?>
                      <button type="button" class="select-option<?= $key === $selectedKey ? ' is-selected' : '' ?>"
                        role="option" data-value="<?= pe($key) ?>"
                        data-label="<?= pe($pkg['name'] . ' (' . $pkg['price_label'] . ')') ?>">
                        <span class="select-option-text">
                          <span class="select-option-title"><?= pe($pkg['name']) ?></span>
                          <span class="select-option-sub"><?= pe($pkg['price_label']) ?></span>
                        </span>
                        <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                      </button>
                    <?php endforeach; ?>
                  </div>
                </div>
                <span id="payment-package-msg" class="field-msg" data-support="Need a custom build? Book a call instead"
                  data-error="Please select a package">Need a custom build? Book a call instead</span>
              </div>

              <div class="form-group">
                <label for="payment-method-trigger">Payment Method *</label>
                <div id="payment-method-picker" class="select-picker" data-select-picker
                  data-default-label="Select payment method...">
                  <input type="hidden" id="payment-method" name="payment_method" class="form-input"
                    <?= $isSelectedBuyable ? 'required' : '' ?>
                    aria-describedby="payment-method-msg" />
                  <button type="button" id="payment-method-trigger" class="select-picker-trigger" data-empty="true"
                    <?= $isSelectedBuyable ? '' : 'disabled' ?>
                    aria-haspopup="listbox" aria-expanded="false" aria-controls="payment-method-popover"
                    aria-describedby="payment-method-msg">
                    <span class="select-picker-label"><?= $isSelectedBuyable ? 'Select payment method...' : 'Not required for Custom' ?></span>
                    <i class="bi bi-chevron-down picker-icon" aria-hidden="true"></i>
                  </button>
                  <div id="payment-method-popover" class="select-popover" role="listbox" aria-label="Payment Method"
                    hidden>
                    <?php foreach ($paymentMethods as $methodName => $methodDesc): ?>
                      <button type="button" class="select-option" role="option"
                        data-value="<?= pe($methodName) ?>" data-label="<?= pe($methodName) ?>">
                        <span class="select-option-leading">
                          <i class="bi <?= pe($paymentMethodIcons[$methodName] ?? 'bi-wallet2') ?> select-option-icon" aria-hidden="true"></i>
                          <span class="select-option-text">
                            <span class="select-option-title"><?= pe($methodName) ?></span>
                            <span class="select-option-sub"><?= pe($methodDesc) ?></span>
                          </span>
                        </span>
                        <i class="bi bi-check2 select-option-check" aria-hidden="true"></i>
                      </button>
                    <?php endforeach; ?>
                  </div>
                </div>
                <span id="payment-method-msg" class="field-msg" data-support="Choose how you'd like to pay"
                  data-disabled-msg="Payment method is not required for Custom (scoped on a call)"
                  data-error="Please choose a payment method"><?= $isSelectedBuyable ? "Choose how you'd like to pay" : 'Payment method is not required for Custom (scoped on a call)' ?></span>
              </div>

              <div class="form-submit-row payment-submit-row">
                <button type="submit" class="btn btn-solid payment-submit-btn">
                  <span data-submit-label><?= $isSelectedBuyable ? 'Place order · ' . pe($selectedPackage['price']) : 'Book call' ?></span>
                </button>
              </div>
              <p class="payment-fine-print">Placing an order sends us your request. You can still change details
                before paying your invoice.</p>
            </form>

            <aside class="payment-summary card" id="payment-summary" aria-live="polite">
              <div class="payment-summary-eyebrow">Order summary</div>
              <h3 class="payment-summary-name" data-summary-name><?= pe($selectedPackage['name']) ?></h3>
              <div class="payment-summary-total">
                <span class="payment-summary-total-label">Setup price</span>
                <div class="payment-summary-price">
                  <span data-summary-price><?= pe($selectedPackage['price']) ?></span>
                  <span class="payment-summary-billing" data-summary-billing><?= pe($selectedPackage['billing']) ?></span>
                </div>
                <div class="payment-summary-monthly" data-summary-monthly<?= $selectedPackage['monthly'] === '' ? ' hidden' : '' ?>><?= pe($selectedPackage['monthly']) ?></div>
              </div>
              <dl class="payment-summary-meta">
                <div>
                  <dt>Delivery</dt>
                  <dd data-summary-delivery><?= pe($selectedPackage['delivery']) ?></dd>
                </div>
                <div>
                  <dt>Payment</dt>
                  <dd>50% deposit on invoice, 50% on delivery</dd>
                </div>
              </dl>
              <p class="payment-summary-desc" data-summary-desc><?= pe($selectedPackage['description']) ?></p>
              <ul class="plan-list" data-summary-features>
                <?php foreach ($selectedPackage['features'] as $feature): ?>
                  <li><?= pe($feature) ?></li>
                <?php endforeach; ?>
              </ul>

              <div class="timeline-block">
                <div class="payment-summary-eyebrow">What happens next</div>
                <ol class="timeline">
                  <?php foreach ($timeline as $step): ?>
                    <li class="timeline-step">
                      <span class="timeline-title"><?= pe($step['title']) ?></span>
                      <span class="timeline-text"><?= pe($step['text']) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ol>
              </div>
            </aside>
          </div>
        </div>
      </section>
      <div id="payment-confirm-dialog" class="alert-dialog-overlay" role="alertdialog" aria-modal="true"
        aria-labelledby="alert-dialog-title" aria-describedby="alert-dialog-description" hidden>
        <div class="alert-dialog-content">
          <div class="alert-dialog-header">
            <h3 id="alert-dialog-title" class="alert-dialog-title">Place this order request?</h3>
            <p id="alert-dialog-description" class="alert-dialog-description" data-dialog-desc>
              Please confirm you would like to proceed with this order.
            </p>
          </div>
          <div class="alert-dialog-footer">
            <button type="button" class="alert-dialog-cancel" data-dialog-cancel>Cancel</button>
            <button type="button" class="alert-dialog-action" data-dialog-confirm>Place order</button>
          </div>
        </div>
      </div>
      <div id="form-status" class="form-status" role="status" aria-live="polite"></div>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
