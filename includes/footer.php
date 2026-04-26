<?php
/**
 * Footer Template
 * 
 * Shared footer for all pages.
 */
?>
    </main>
    
    <!-- Footer Section -->
    <footer class="site-footer" role="contentinfo">
        <div class="footer-content">
            <div class="footer-logo">
                <span class="footer-icon">🕊️</span>
                <p>&copy; <?php echo date('Y'); ?> <?php echo h($config['site']['name']); ?></p>
            </div>
            
            <div class="footer-nav">
                <ul class="footer-links">
                    <?php foreach ($config['navigation']['items'] as $item): ?>
                    <li><a href="<?php echo url($item['slug']); ?>"><?php echo h($item['label']); ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <div class="footer-contact">
                <p class="email-label">✉️ Contact:</p>
                <p class="email"><?php echo h($config['site']['email']); ?></p>
            </div>
            
            <div class="footer-message">
                <p><?php echo h($config['site']['footer_message']); ?></p>
            </div>
        </div>
    </footer>
    
    <!-- Gallery Image Loader Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Gallery image error handling
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            galleryItems.forEach(item => {
                const img = item.querySelector('img');
                const placeholder = item.querySelector('.gallery-placeholder');
                const caption = item.querySelector('.gallery-caption');
                
                if (img && placeholder) {
                    img.onerror = function() {
                        img.style.display = 'none';
                        if (caption) caption.style.display = 'none';
                        placeholder.style.display = 'flex';
                    };
                    
                    img.onload = function() {
                        img.style.display = 'block';
                        if (caption) caption.style.display = 'flex';
                        placeholder.style.display = 'none';
                    };
                    
                    if (img.complete && img.naturalWidth === 0) {
                        img.onerror();
                    }
                }
            });
            
            // Mobile navigation toggle
            const toggleBtn = document.querySelector('.mobile-nav-toggle');
            const navList = document.querySelector('.nav-list');
            
            if (toggleBtn && navList) {
                toggleBtn.addEventListener('click', function() {
                    const expanded = navList.classList.toggle('nav-open');
                    toggleBtn.setAttribute('aria-expanded', expanded);
                    toggleBtn.textContent = expanded ? '✕ Close' : '☰ Menu';
                });
            }
        });
    </script>
    
    <!-- Smooth scroll for anchor links -->
    <script>
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
</body>
</html>