<?php $sectionPrefix = ($pageTitle ?? '') === 'Enquiry form – Aurelia Greens' ? 'index.php' : ''; ?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101C30">
    <meta name="description" content="Discover Aurelia Greens, an illustrative residential design concept in Whitefield, Bengaluru. Explore imagined residences, architecture and lifestyle.">
    <title><?= htmlspecialchars($pageTitle ?? 'Aurelia Greens – Whitefield, Bengaluru', ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<a class="skip-link" href="#main-content">Skip to content</a>
<header class="site-header">
    <div class="container nav-container">
        <a class="brand" href="index.php" aria-label="Aurelia Greens home">
            <span class="brand-mark" aria-hidden="true"><svg viewBox="0 0 40 40" fill="none"><path d="M20 34V17m0 7c-8 0-13-5-13-13 8 0 13 5 13 13Zm0-7c0-8 5-13 13-13 0 8-5 13-13 13Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
            <span class="brand-name">AURELIA <i>GREENS</i><small>WHITEFIELD · BENGALURU</small></span>
        </a>
        <button class="menu-toggle" type="button" aria-label="Open navigation menu" aria-expanded="false" aria-controls="primary-navigation">
            <span></span><span></span>
        </button>
        <nav class="primary-navigation" id="primary-navigation" aria-label="Main navigation">
            <a href="<?= $sectionPrefix ?>#overview">The vision</a><a href="<?= $sectionPrefix ?>#highlights">Highlights</a><a href="<?= $sectionPrefix ?>#residences">Residences</a><a href="<?= $sectionPrefix ?>#amenities">Amenities</a><a href="<?= $sectionPrefix ?>#location">Location</a>
            <a class="nav-cta" href="<?= $sectionPrefix ?>#contact">Enquire now <span aria-hidden="true">↗</span></a>
        </nav>
    </div>
</header>
