<?php
/**
 * Home Page
 * 
 * Welcome page with hero section and featured content.
 */

// Page specific variables
$page_title = 'Welcome to the Flock';
$meta_description = 'Official home of the Church of Bob UK. Join us in celebrating our Supreme Leader Bob and his message of pigeon feeding and happiness.';

// Load required files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="hero-content">
        <div class="hero-icon">🐦</div>
        <h2>Welcome, Faithful Followers!</h2>
        <p class="hero-text">Join us in celebrating the wisdom of Supreme Leader Bob, the pigeon who showed us the true meaning of happiness.</p>
        <div class="hero-buttons">
            <a href="<?php echo url('about'); ?>" class="btn btn-primary">Learn About Bob</a>
            <a href="<?php echo url('tenets'); ?>" class="btn btn-secondary">Read Bobmandments</a>
        </div>
    </div>
</section>

<!-- Featured Quote -->
<section class="featured-quote-section">
    <div class="container">
        <h2>Word of the Day</h2>
        <?php echo renderQuote($quotes[0]['text'], $quotes[0]['context'], $quotes[0]['author'], $quotes[0]['chapter']); ?>
    </div>
</section>

<!-- Quick Links Grid -->
<section class="quick-links-section">
    <div class="container">
        <h2>Explore Our Faith</h2>
        <div class="quick-links-grid">
            <a href="<?php echo url('about'); ?>" class="quick-link-card">
                <div class="quick-link-icon">🕊️</div>
                <h3>The Story of Bob</h3>
                <p>Learn how our Supreme Leader came to be</p>
            </a>
            <a href="<?php echo url('tenets'); ?>" class="quick-link-card">
                <div class="quick-link-icon">📜</div>
                <h3>The Bobmandments</h3>
                <p>The sacred rules we live by</p>
            </a>
            <a href="<?php echo url('gallery'); ?>" class="quick-link-card">
                <div class="quick-link-icon">📸</div>
                <h3>Bobstagram</h3>
                <p>See Bob's travels across the UK</p>
            </a>
            <a href="<?php echo url('scriptures'); ?>" class="quick-link-card">
                <div class="quick-link-icon">📖</div>
                <h3>The Holy Bobble</h3>
                <p>Read the sacred texts</p>
            </a>
        </div>
    </div>
</section>

<!-- Upcoming Events -->
<section class="events-section">
    <div class="container">
        <h2>Upcoming Sacred Events</h2>
        <div class="events-list">
            <div class="event-item">
                <div class="event-date">Every Wednesday</div>
                <div class="event-info">
                    <h3>Bobmas Celebration</h3>
                    <p>Weekly celebration of Bob's creation</p>
                </div>
            </div>
            <div class="event-item">
                <div class="event-date">First Sunday</div>
                <div class="event-info">
                    <h3>Feast of the Pigeon</h3>
                    <p>Monthly gathering to feed the pigeons</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>