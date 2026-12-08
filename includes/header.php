<?php
$pageTitle = $pageTitle ?? 'reka.ai';
$pageDescription = $pageDescription ?? '';
$bodyClass = $bodyClass ?? 'contact-page';
$isHome = $isHome ?? false;
$logoHref = $isHome ? '#top' : 'index.php';
$pricingNavLabel = $pricingNavLabel ?? 'Pricing';
$extraHead = $extraHead ?? '';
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
  <link rel="stylesheet" href="src/css/style.css?v=2.1" />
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
        <a href="about.php" class="nav-link">About</a>
        <a href="contact.php" class="nav-link">Contact</a>
        <a href="experience.php" class="nav-link">Experience</a>
        <a href="princing.php" class="nav-link"><?= htmlspecialchars($pricingNavLabel, ENT_QUOTES, 'UTF-8') ?></a>
      </nav>

      <button type="button" class="burger" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
        <span class="burger-bar"></span>
      </button>
    </header>
