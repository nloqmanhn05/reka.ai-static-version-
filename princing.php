<?php
$pageTitle = 'Pricing & Services — reka.ai';
$pageDescription = 'Pricing and services for custom autonomous AI agent systems by reka.ai.';
$pricingNavLabel = 'Services';

$catalog = require __DIR__ . '/includes/packages.php';
$packages = $catalog['packages'];
$terms = $catalog['terms'];
$monthlyFeeNote = $catalog['monthly_fee_note'];

function pe(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

require __DIR__ . '/includes/header.php';
?>
        <main>
            <section class="section" id="services">
                <div class="container">
                    <?php $breadcrumbs = [['label' => 'Services']]; require __DIR__ . '/includes/breadcrumb.php'; ?>

                    <div class="section-header">
                        <h3 class="section-eyebrow">Pricing and Services</h3>
                        <h2 class="section-title">AI agents that handle the repetitive work, <em>so your team doesn't</em></h2>
                        <p class="section-lede">Pick a plan, or tell us what you need. Prices are in RM and built for
                            Malaysian SMEs.</p>
                    </div>

                    <div class="services-table-wrap card">
                        <table class="services-table">
                            <thead>
                                <tr>
                                    <?php foreach ($packages as $pkg): ?>
                                        <th<?= $pkg['popular'] ? ' class="is-popular"' : '' ?>>
                                            <div class="plan-title-row">
                                                <h4><?= pe($pkg['name']) ?></h4>
                                                <?php if ($pkg['popular']): ?>
                                                    <span class="plan-badge">Most popular</span>
                                                <?php endif; ?>
                                            </div>
                                            <p class="plan-best"><?= pe($pkg['best_for']) ?></p>
                                            <div class="plan-price"><?= pe($pkg['price']) ?> <span><?= pe($pkg['billing']) ?></span></div>
                                            <div class="plan-monthly"><?= $pkg['monthly'] !== '' ? pe($pkg['monthly']) : '' ?></div>
                                        </th>
                                    <?php endforeach; ?>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="table-row-desc">
                                    <?php foreach ($packages as $pkg): ?>
                                        <td<?= $pkg['popular'] ? ' class="is-popular"' : '' ?>>
                                            <p><?= pe($pkg['description']) ?></p>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr class="table-row-delivery">
                                    <?php foreach ($packages as $pkg): ?>
                                        <td<?= $pkg['popular'] ? ' class="is-popular"' : '' ?>>
                                            <div class="plan-delivery">
                                                <i class="bi bi-clock" aria-hidden="true"></i>
                                                <span>Delivery: <?= pe($pkg['delivery']) ?></span>
                                            </div>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr>
                                    <?php foreach ($packages as $pkg): ?>
                                        <td<?= $pkg['popular'] ? ' class="is-popular"' : '' ?>>
                                            <ul class="plan-list">
                                                <?php foreach ($pkg['features'] as $feature): ?>
                                                    <li><?= pe($feature) ?></li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                                <tr class="table-row-action">
                                    <?php foreach ($packages as $pkg): ?>
                                        <td<?= $pkg['popular'] ? ' class="is-popular"' : '' ?>>
                                            <a href="<?= pe($pkg['cta_href']) ?>"
                                                class="btn <?= $pkg['popular'] ? 'btn-solid' : 'btn-ghost' ?>"><span><?= pe($pkg['cta_label']) ?></span></a>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="guarantee-strip">
                        <a href="assets/pdf/pricing.pdf" download="reka-ai-pricing.pdf"
                            class="btn btn-solid guarantee-download-btn">
                            <span>Download full price list (PDF)</span>
                        </a>
                    </div>

                    <p class="plan-footnote"><?= pe($monthlyFeeNote) ?></p>

                    <div class="terms-strip" aria-label="Terms at a glance">
                        <?php foreach ($terms as $term): ?>
                            <div class="terms-item">
                                <i class="bi <?= pe($term['icon']) ?>" aria-hidden="true"></i>
                                <div>
                                    <div class="terms-label"><?= pe($term['label']) ?></div>
                                    <p class="terms-text"><?= pe($term['text']) ?></p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>
<?php require __DIR__ . '/includes/footer.php'; ?>
