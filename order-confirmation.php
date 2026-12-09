<?php
// Prototype: shows a stored order request. No payment is taken or tracked.
$catalog = require __DIR__ . '/includes/packages.php';
$packages = $catalog['packages'];
$timeline = $catalog['timeline'];
$bank = $catalog['bank_details'];

function pe(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$ref = strtoupper(trim((string) ($_GET['ref'] ?? '')));
$order = null;
$lookupError = false;

if (preg_match('/^REKA-\d{8}-[A-F0-9]{6}$/', $ref) === 1) {
    try {
        require_once __DIR__ . '/includes/db.php';
        $stmt = get_db_connection()->prepare(
            'SELECT reference, package_key, package_name, price_label, payment_method, created_at
             FROM payments WHERE reference = :reference LIMIT 1'
        );
        $stmt->execute([':reference' => $ref]);
        $row = $stmt->fetch();
        $order = $row === false ? null : $row;
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $lookupError = true;
    }
}

$pkg = $order !== null ? ($packages[$order['package_key']] ?? null) : null;
$isTransfer = $order !== null && $order['payment_method'] === 'Bank Transfer';

$pageTitle = ($order !== null ? 'Order request received' : 'Order not found') . ' — reka.ai';
$pageDescription = 'Your reka.ai order request details and next steps.';
$pricingNavLabel = 'Services';
require __DIR__ . '/includes/header.php';
?>
    <main>
      <section class="section" id="order-confirmation">
        <div class="container">
          <?php
          $breadcrumbs = [
              ['label' => 'Services', 'href' => 'princing.php'],
              ['label' => 'Order request'],
          ];
          require __DIR__ . '/includes/breadcrumb.php';
          ?>

          <?php if ($order !== null): ?>
            <div class="section-header">
              <div class="confirm-icon" aria-hidden="true"><i class="bi bi-check-lg"></i></div>
              <h3 class="section-eyebrow">Step 2 of 2 complete</h3>
              <h2 class="section-title">Order request <em>received</em></h2>
              <p class="section-lede">Keep your reference number. We will email your invoice and onboarding details
                within 1 business day.</p>
            </div>

            <div class="confirm-grid">
              <div class="confirm-main">
                <div class="card confirm-card">
                  <div class="payment-summary-eyebrow">Reference number</div>
                  <div class="confirm-ref">
                    <code id="order-ref"><?= pe($order['reference']) ?></code>
                    <button type="button" class="btn btn-ghost confirm-copy" data-copy-target="order-ref">
                      <span>Copy</span>
                    </button>
                  </div>
                  <dl class="payment-summary-meta confirm-meta">
                    <div>
                      <dt>Package</dt>
                      <dd><?= pe($order['package_name']) ?></dd>
                    </div>
                    <div>
                      <dt>Price</dt>
                      <dd><?= pe($order['price_label']) ?></dd>
                    </div>
                    <?php if ($pkg !== null): ?>
                      <div>
                        <dt>Delivery</dt>
                        <dd><?= pe($pkg['delivery']) ?></dd>
                      </div>
                    <?php endif; ?>
                    <div>
                      <dt>Payment method</dt>
                      <dd><?= pe($order['payment_method']) ?></dd>
                    </div>
                    <div>
                      <dt>Status</dt>
                      <dd>Order request received</dd>
                    </div>
                  </dl>
                </div>

                <div class="card confirm-card">
                  <?php if ($isTransfer): ?>
                    <div class="payment-summary-eyebrow">Bank transfer details</div>
                    <dl class="payment-summary-meta confirm-meta">
                      <div>
                        <dt>Bank</dt>
                        <dd><?= pe($bank['bank']) ?></dd>
                      </div>
                      <div>
                        <dt>Account name</dt>
                        <dd><?= pe($bank['account_name']) ?></dd>
                      </div>
                      <div>
                        <dt>Account number</dt>
                        <dd><?= pe($bank['account_number']) ?></dd>
                      </div>
                      <div>
                        <dt>Payment note</dt>
                        <dd><?= pe($order['reference']) ?></dd>
                      </div>
                    </dl>
                    <p class="payment-fine-print confirm-fine">Please include your reference number in the payment
                      description so we can match your transfer.</p>
                  <?php else: ?>
                    <div class="payment-summary-eyebrow">Payment</div>
                    <p class="confirm-text">We will email your invoice with a payment link for
                      <strong><?= pe($order['payment_method']) ?></strong> within 1 business day.</p>
                  <?php endif; ?>
                </div>
              </div>

              <aside class="card confirm-card confirm-next">
                <div class="payment-summary-eyebrow">What happens next</div>
                <ol class="timeline">
                  <?php foreach ($timeline as $step): ?>
                    <li class="timeline-step">
                      <span class="timeline-title"><?= pe($step['title']) ?></span>
                      <span class="timeline-text"><?= pe($step['text']) ?></span>
                    </li>
                  <?php endforeach; ?>
                </ol>
              </aside>
            </div>

            <div class="confirm-actions">
              <a href="index.php" class="btn btn-solid"><span>Back to home</span></a>
              <a href="princing.php" class="btn btn-ghost"><span>View all plans</span></a>
            </div>
          <?php else: ?>
            <div class="section-header">
              <h3 class="section-eyebrow">Order request</h3>
              <h2 class="section-title">We couldn't find <em>that order</em></h2>
              <p class="section-lede">
                <?= $lookupError
                    ? 'The order service is not available right now. Please try again in a moment.'
                    : 'Check the reference number in your link, or place a new order from the plans page.' ?>
              </p>
            </div>
            <div class="confirm-actions">
              <a href="princing.php" class="btn btn-solid"><span>View plans</span></a>
              <a href="index.php#contact" class="btn btn-ghost"><span>Contact us</span></a>
            </div>
          <?php endif; ?>
        </div>
      </section>
    </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
