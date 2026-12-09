<?php
$pageTitle = $pageTitle ?? 'reka.ai';
$pageDescription = $pageDescription ?? '';
$bodyClass = $bodyClass ?? 'contact-page';
$isHome = $isHome ?? false;
$logoHref = $isHome ? '#top' : 'index.php';
$pricingNavLabel = $pricingNavLabel ?? 'Services';
$extraHead = $extraHead ?? '';
$navCatalog = require __DIR__ . '/packages.php';
$navPackages = $navCatalog['packages'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8') ?></title>
  <meta name="description"
    content="<?= htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8') ?>" />
  <?= $extraHead ?>
  <link rel="icon" href="data:," />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />
  <script>document.documentElement.classList.add('js');</script>
  <link rel="stylesheet" href="src/css/style.css?v=2.4" />
</head>

<body<?= $bodyClass !== '' ? ' class="' . htmlspecialchars($bodyClass, ENT_QUOTES, 'UTF-8') . '"' : '' ?>>
  <div class="hero-photo">
    <video autoplay muted loop playsinline preload="auto">
      <source src="assets/video/hero-compat.mp4" type="video/mp4" />
    </video>
  </div>

  <div class="page">
    <div class="menu-backdrop"></div>

    <!-- Header -->
    <header class="header">
      <a href="<?= $logoHref ?>" class="logo" aria-label="reka.ai">
        <span>reka<span class="logo-suffix">.ai</span></span>
      </a>

      <nav id="site-nav" aria-label="Primary">
        <ul class="nav-menu-list">
          <li class="nav-menu-item" data-nav-item>
            <button type="button" class="nav-menu-trigger" aria-expanded="false">
              <span>Getting started</span>
              <i class="bi bi-chevron-down nav-chevron" aria-hidden="true"></i>
            </button>
            <div class="nav-menu-content" hidden>
              <ul class="nav-menu-sublist">
                <li>
                  <a href="about.php" class="nav-list-item">
                    <div class="nav-list-title">About</div>
                    <p class="nav-list-desc">Our mission, founding team, and how we build autonomous AI agents for Malaysian SMEs.</p>
                  </a>
                </li>
                <li>
                  <a href="experience.php" class="nav-list-item">
                    <div class="nav-list-title">Experience</div>
                    <p class="nav-list-desc">Engineering and hackathon projects shipped by our founding team.</p>
                  </a>
                </li>
                <li>
                  <a href="contact.php" class="nav-list-item">
                    <div class="nav-list-title">Contact</div>
                    <p class="nav-list-desc">Reach our founders directly or book a discovery call.</p>
                  </a>
                </li>
              </ul>
            </div>
          </li>

          <li class="nav-menu-item" data-nav-item>
            <button type="button" class="nav-menu-trigger" aria-expanded="false">
              <span><?= htmlspecialchars($pricingNavLabel, ENT_QUOTES, 'UTF-8') ?></span>
              <i class="bi bi-chevron-down nav-chevron" aria-hidden="true"></i>
            </button>
            <div class="nav-menu-content nav-menu-content-wide" hidden>
              <div class="nav-menu-section-label">Price</div>
              <ul class="nav-menu-grid">
                <?php foreach ($navPackages as $pkg): ?>
                  <li>
                    <div class="nav-list-item nav-list-static">
                      <div class="nav-list-title">
                        <span><?= htmlspecialchars($pkg['name'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span class="nav-list-price"><?= htmlspecialchars($pkg['price_label'], ENT_QUOTES, 'UTF-8') ?></span>
                      </div>
                      <p class="nav-list-desc"><?= htmlspecialchars($pkg['description'], ENT_QUOTES, 'UTF-8') ?></p>
                    </div>
                  </li>
                <?php endforeach; ?>
              </ul>
              <div class="nav-menu-footer">
                <a href="princing.php" class="nav-menu-footer-link">
                  <span>Click here for details</span>
                </a>
              </div>
            </div>
          </li>

          <li class="nav-menu-item">
            <a href="assets/pdf/pricing.pdf" target="_blank" rel="noopener noreferrer" class="nav-link">Catalog</a>
          </li>
        </ul>
      </nav>

      <button type="button" class="burger" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
      </button>
    </header>
