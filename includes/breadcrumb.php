<?php
$breadcrumbs = $breadcrumbs ?? [];
$quickLinks = [
    ['label' => 'About', 'href' => 'about.php'],
    ['label' => 'Experience', 'href' => 'experience.php'],
    ['label' => 'Contact', 'href' => 'contact.php'],
    ['label' => 'Services', 'href' => 'princing.php'],
    ['label' => 'Catalog', 'href' => 'assets/pdf/pricing.pdf', 'external' => true],
];
?>
<nav class="breadcrumb-nav" aria-label="Breadcrumb">
  <ol class="breadcrumb-list">
    <li class="breadcrumb-item">
      <a href="index.php" class="breadcrumb-link">Home</a>
    </li>
    <li class="breadcrumb-sep" aria-hidden="true">
      <i class="bi bi-chevron-right"></i>
    </li>
    <li class="breadcrumb-item breadcrumb-ellipsis-wrap" data-breadcrumb-menu>
      <button type="button" class="breadcrumb-ellipsis-btn" aria-haspopup="menu" aria-expanded="false"
        aria-label="Toggle quick navigation menu">
        <i class="bi bi-three-dots" aria-hidden="true"></i>
      </button>
      <div class="breadcrumb-dropdown" role="menu" hidden>
        <?php foreach ($quickLinks as $item): ?>
          <a href="<?= htmlspecialchars($item['href'], ENT_QUOTES, 'UTF-8') ?>"
            class="breadcrumb-dropdown-item" role="menuitem"
            <?= !empty($item['external']) ? 'target="_blank" rel="noopener noreferrer"' : '' ?>>
            <?= htmlspecialchars($item['label'], ENT_QUOTES, 'UTF-8') ?>
          </a>
        <?php endforeach; ?>
      </div>
    </li>
    <?php foreach ($breadcrumbs as $crumb): ?>
      <li class="breadcrumb-sep" aria-hidden="true">
        <i class="bi bi-chevron-right"></i>
      </li>
      <li class="breadcrumb-item">
        <?php if (!empty($crumb['href'])): ?>
          <a href="<?= htmlspecialchars($crumb['href'], ENT_QUOTES, 'UTF-8') ?>" class="breadcrumb-link">
            <?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?>
          </a>
        <?php else: ?>
          <span class="breadcrumb-page" aria-current="page">
            <?= htmlspecialchars($crumb['label'], ENT_QUOTES, 'UTF-8') ?>
          </span>
        <?php endif; ?>
      </li>
    <?php endforeach; ?>
  </ol>
</nav>
