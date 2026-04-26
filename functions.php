<?php
/**
 * Helper Functions
 * 
 * Reusable functions for rendering components and templates.
 */

/**
 * Safely escape HTML output
 */
function h($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

/**
 * Generate URL for internal pages
 */
function url($page = '') {
    global $config;
    $base = rtrim($config['site']['base_url'], '/');
    if (empty($page) || $page === 'index') {
        return $base . '/index.php';
    }
    return $base . '/' . h($page) . '.php';
}

/**
 * Check if navigation item is active
 */
function isActive($slug) {
    global $current_page;
    return $current_page === $slug ? 'active' : '';
}

/**
 * Render a gallery item
 */
function renderGalleryItem($imageName, $location) {
    ob_start();
    ?>
    <div class="gallery-item">
        <img src="<?php echo h($imageName); ?>" 
             alt="Bob the pigeon in <?php echo h($location); ?>" 
             loading="lazy">
        <div class="gallery-caption">
            <span class="location-marker">📍</span>
            <?php echo h($location); ?>
        </div>
        <div class="gallery-placeholder" style="display:none;">
            📸 <?php echo h($imageName); ?> coming soon!
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Render a single tenet card
 */
function renderTenet($title, $content, $icon = '✦', $scripture_ref = '') {
    ob_start();
    ?>
    <div class="tenet-card">
        <div class="tenet-icon"><?php echo h($icon); ?></div>
        <h3><?php echo h($title); ?></h3>
        <p><?php echo h($content); ?></p>
        <?php if ($scripture_ref): ?>
            <small class="scripture-ref">— <?php echo h($scripture_ref); ?></small>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Render a quote block
 */
function renderQuote($quote, $context = '', $author = '', $chapter = '') {
    ob_start();
    ?>
    <div class="sacred-quote">
        <div class="quote-mark" aria-hidden="true">"</div>
        <p class="quote-text"><?php echo h($quote); ?></p>
        <?php if ($context): ?>
            <p class="quote-context"><?php echo h($context); ?></p>
        <?php endif; ?>
        <div class="quote-attribution">
            <?php if ($author): ?>
                <span class="quote-author">— <?php echo h($author); ?></span>
            <?php endif; ?>
            <?php if ($chapter): ?>
                <span class="quote-chapter"><?php echo h($chapter); ?></span>
            <?php endif; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * Get page title with site name
 */
function getPageTitle($page_title = '') {
    global $config;
    if (empty($page_title)) {
        return h($config['site']['title']);
    }
    return h($page_title) . ' | ' . h($config['site']['name']);
}

/**
 * Generate meta description for current page
 */
function getMetaDescription($custom = '') {
    global $config;
    if (!empty($custom)) {
        return h($custom);
    }
    return h($config['site']['subtitle'] . ' - ' . $config['site']['tagline']);
}
?>