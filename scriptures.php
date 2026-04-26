<?php
/**
 * Scriptures Page
 * 
 * Information about The Holy Bobble.
 */

// Page specific variables
$page_title = 'The Holy Bobble';
$meta_description = 'Read The Holy Bobble, the sacred text of the Church of Bob UK. Contains the complete teachings of Supreme Leader Bob.';

// Load required files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h2>The Holy Bobble</h2>
        <p class="page-subtitle">The sacred text of the Church of Bob UK</p>
    </div>
</section>

<div class="container">
    <!-- Introduction -->
    <section class="content-section intro-section">
        <p><?php echo h($scriptures_description); ?></p>
        <div class="holy-symbol">📖🕊️📖</div>
    </section>
    
    <!-- Download Section -->
    <section class="content-section download-section">
        <div class="holy-boble-container">
            <div class="bobble-preview">
                <div class="preview-icon">📚</div>
                <h3>The Complete Holy Bobble</h3>
                <p>Includes all sacred teachings, Bobmandments, and the Chronicles of the Pigeon</p>
            </div>
            <div class="holy-boble">
                <a href="<?php echo h($config['content']['holy_bobble_pdf']); ?>" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="btn btn-primary btn-large">
                    📖 Read The Holy Bobble
                </a>
            </div>
        </div>
    </section>
    
    <!-- Chapter Guide -->
    <section class="content-section chapters">
        <h3>What's Inside The Holy Bobble</h3>
        <div class="chapters-grid">
            <div class="chapter-card">
                <span class="chapter-number">I</span>
                <h4>Genesis of Bob</h4>
                <p>The creation story and first words of Bob</p>
            </div>
            <div class="chapter-card">
                <span class="chapter-number">II</span>
                <h4>The Bobmandments</h4>
                <p>The four sacred laws</p>
            </div>
            <div class="chapter-card">
                <span class="chapter-number">III</span>
                <h4>Chronicles of the Pigeon</h4>
                <p>Stories of divine pigeon encounters</p>
            </div>
            <div class="chapter-card">
                <span class="chapter-number">IV</span>
                <h4>The Revelation of the Stick</h4>
                <p>Prophecies and teachings for the faithful</p>
            </div>
        </div>
    </section>
    
    <!-- Quotes Section -->
    <section class="content-section quotes-section">
        <h3>Sacred Passages</h3>
        <?php foreach ($quotes as $quote): ?>
            <?php echo renderQuote($quote['text'], $quote['context'], $quote['author'], $quote['chapter']); ?>
        <?php endforeach; ?>
    </section>
    
    <!-- Call to Action -->
    <section class="content-section join-section">
        <h3>Join the Flock</h3>
        <p>Receive your digital copy of The Holy Bobble and weekly pigeon-feeding reminders.</p>
        <a href="mailto:<?php echo h($config['site']['email']); ?>?subject=Join%20the%20Flock" 
           class="btn btn-secondary">
            ✉️ Subscribe to the Flock
        </a>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>