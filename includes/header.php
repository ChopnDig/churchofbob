<?php
/**
 * Header Template
 * 
 * Shared header for all pages - contains DOCTYPE, head, navigation.
 */
?>
<!DOCTYPE html>
<html lang="<?php echo $config['site']['language']; ?>">
<head>
    <meta charset="<?php echo $config['site']['charset']; ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo getMetaDescription($meta_description ?? ''); ?>">
    <meta name="keywords" content="Church of Bob, Bob UK, Pigeon Religion, Bobmandments, Holy Bobble">
    <meta name="author" content="Church of Bob UK">
    
    <title><?php echo getPageTitle($page_title ?? ''); ?></title>
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="<?php echo CSS_PATH; ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    
    <!-- Open Graph / Social Media -->
    <meta property="og:title" content="<?php echo getPageTitle($page_title ?? ''); ?>">
    <meta property="og:description" content="<?php echo getMetaDescription($meta_description ?? ''); ?>">
    <meta property="og:type" content="website">
</head>
<body>
    <!-- Accessibility Skip Link -->
    <a href="#main-content" class="skip-to-content">Skip to main content</a>
    
    <!-- Header Section -->
    <header class="site-header" role="banner">
        <div class="pigeon-decoration" aria-hidden="true">🕊️</div>
        
        <div class="header-content">
            <a href="<?php echo url('index'); ?>" class="home-link">
                <h1 class="site-title"><?php echo h($config['site']['name']); ?></h1>
            </a>
            <p class="site-subtitle"><?php echo h($config['site']['subtitle']); ?></p>
            <p class="site-tagline"><?php echo h($config['site']['tagline']); ?></p>
        </div>
        
        <!-- Navigation -->
        <nav class="main-nav" aria-label="Main navigation">
            <button class="mobile-nav-toggle" aria-label="Toggle menu">☰ Menu</button>
            <ul class="nav-list">
                <?php foreach ($config['navigation']['items'] as $item): ?>
                <li>
                    <a href="<?php echo url($item['slug']); ?>" 
                       class="nav-link <?php echo isActive($item['slug']); ?>">
                        <span class="nav-icon"><?php echo h($item['icon']); ?></span>
                        <span><?php echo h($item['label']); ?></span>
                    </a>
                </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </header>
    
    <main id="main-content" class="main-content">