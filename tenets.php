<?php
/**
 * Tenets Page
 * 
 * Displays the Sacred Bobmandments.
 */

// Page specific variables
$page_title = 'The Sacred Bobmandments';
$meta_description = 'The Four Sacred Bobmandments of the Church of Bob UK: Feed the Pigeons, No Pigeon Eating, Be Good Folks, and Bob Is a Barbie Girl.';

// Load required files
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/functions.php';

// Include header
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-header">
    <div class="container">
        <h2>The Sacred Bobmandments</h2>
        <p class="page-subtitle">The divine laws handed down by Supreme Leader Bob</p>
    </div>
</section>

<div class="container">
    <!-- Tenets Grid -->
    <section class="tenets-showcase">
        <div class="tenets-grid">
            <?php foreach ($tenets as $tenet): ?>
                <?php echo renderTenet($tenet['title'], $tenet['content'], $tenet['icon'], $tenet['scripture_ref']); ?>
            <?php endforeach; ?>
        </div>
    </section>
    
    <!-- Explanation Section -->
    <section class="content-section explanation">
        <h3>Understanding the Bobmandments</h3>
        
        <div class="explanation-item">
            <h4>🐦 The First Bobmandment: Feed The Pigeons</h4>
            <p>Feeding pigeons is the highest form of worship. Every crumb shared is a prayer answered. The pigeons are Bob's messengers on Earth.</p>
        </div>
        
        <div class="explanation-item">
            <h4>🚫 The Second Bobmandment: No Pigeon Eating</h4>
            <p>To eat a pigeon is to consume a divine messenger. This is the greatest sacrilege. Chough is also forbidden as they are cousins to the sacred pigeons.</p>
        </div>
        
        <div class="explanation-item">
            <h4>💝 The Third Bobmandment: Just Be Good Folks</h4>
            <p>Simplicity is divine. No complex rituals needed. Just be kind, be good, and spread joy. It really is that simple.</p>
        </div>
        
        <div class="explanation-item">
            <h4>🎀 The Fourth Bobmandment: Bob Is A Barbie Girl</h4>
            <p>In a world of plastic, Bob is fantastical. This mysterious truth reminds us that divinity comes in many forms. Life is plastic, it's fantastic!</p>
        </div>
    </section>
    
    <!-- Quote Section -->
    <section class="content-section quote-section">
        <?php echo renderQuote($quotes[0]['text'], $quotes[0]['context'], $quotes[0]['author'], $quotes[0]['chapter']); ?>
    </section>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>