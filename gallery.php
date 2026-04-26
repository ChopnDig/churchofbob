<?php
/**
 * Gallery Page
 * 
 * Displays the Bobstagram image gallery.
 */

// Page specific variables
$page_title = 'Bobstagram';
$meta_description = 'View photos of Supreme Leader Bob as he travels across the United Kingdom, from London to Glasgow, spreading his message of pigeon feeding.';

// Load required files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h2>Bobstagram</h2>
        <p class="page-subtitle">Bob's travels across the United Kingdom</p>
    </div>
</section>

<div class="container">
    <!-- Gallery Description -->
    <section class="gallery-intro">
        <p><?php echo h($gallery_description); ?></p>
        <div class="upload-note">
            <span class="note-icon">📸</span>
            <small>To add images, upload PNG files with the specified names to your server</small>
        </div>
    </section>
    
    <!-- Gallery Grid -->
    <section class="gallery-section">
        <div class="gallery-grid" id="bob-gallery">
            <?php foreach ($config['gallery']['images'] as $imageName => $location): ?>
                <?php echo renderGalleryItem($imageName, $location); ?>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Required Images List -->
    <section class="content-section required-images">
        <h3>Required Image Files</h3>
        <p>Upload these PNG files to display Bob's adventures:</p>
        <ul class="image-list">
            <?php foreach ($config['gallery']['images'] as $imageName => $location): ?>
            <li><code><?php echo h($imageName); ?></code> — <?php echo h($location); ?></li>
            <?php endforeach; ?>
        </ul>
    </section>
    
    <!-- Call to Action -->
    <section class="cta-section">
        <div class="cta-box">
            <p>Want to see Bob in your city?</p>
            <a href="mailto:<?php echo h($config['site']['email']); ?>" class="btn btn-primary">Invite Bob →</a>
        </div>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>