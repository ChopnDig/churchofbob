<?php
/**
 * About Page
 * 
 * Detailed information about Supreme Leader Bob.
 */

// Page specific variables
$page_title = 'About Supreme Leader Bob';
$meta_description = 'Learn about the origin, teachings, and founding of the Church of Bob UK. Discover the wisdom of our Supreme Leader.';

// Load required files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h2>About Our Supreme Leader Bob</h2>
        <p class="page-subtitle">The story of the pigeon who changed everything</p>
    </div>
</section>

<div class="container">
    <!-- Origin Story -->
    <section class="content-section origin-story">
        <h3>The Divine Creation</h3>
        <div class="two-column">
            <div class="column">
                <p><?php echo h($about['origin']); ?></p>
                <p><?php echo h($about['founding']); ?></p>
            </div>
            <div class="column sacred-fact-box">
                <div class="fact-card">
                    <span class="fact-icon">📅</span>
                    <strong>Sacred Day:</strong> Wednesday
                    <small>The day of Bob's creation</small>
                </div>
                <div class="fact-card">
                    <span class="fact-icon">🔨</span>
                    <strong>Materials:</strong> Polystyrene, Masking Tape, Hot Glue
                    <small>Painfully assembled with divine purpose</small>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Teachings -->
    <section class="content-section teachings">
        <h3>The Sacred Teachings</h3>
        <p><?php echo h($about['teaching']); ?></p>
        
        <div class="teaching-points">
            <div class="teaching-point">
                <span class="teaching-icon">😊</span>
                <h4>Happiness</h4>
                <p>Find joy in the simple things, like feeding pigeons</p>
            </div>
            <div class="teaching-point">
                <span class="teaching-icon">🦚</span>
                <h4>Pride</h4>
                <p>Be proud of who you are and your love for pigeons</p>
            </div>
            <div class="teaching-point">
                <span class="teaching-icon">🐦</span>
                <h4>Feeding Pigeons</h4>
                <p>The highest form of worship and devotion</p>
            </div>
        </div>
    </section>
    
    <!-- Sacred Holidays -->
    <section class="content-section holidays">
        <h3>Sacred Holidays & Celebrations</h3>
        <div class="holidays-list">
            <?php foreach ($about['holidays'] as $holiday => $description): ?>
            <div class="holiday-item">
                <span class="holiday-name"><?php echo h($holiday); ?></span>
                <span class="holiday-description"><?php echo h($description); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Gallery Link -->
    <section class="content-section cta-section">
        <h3>See Bob in Action</h3>
        <p>View Bob's travels across the United Kingdom in our gallery.</p>
        <a href="<?php echo url('gallery'); ?>" class="btn btn-primary">Visit Bobstagram →</a>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>