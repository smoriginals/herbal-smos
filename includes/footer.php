<?php
// =============================================
// includes/footer.php - Main Site Footer
// =============================================
require_once __DIR__ . '/config.php';
?>

<!-- ── FOOTER ── -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand -->
            <div class="footer-brand">
                <div class="flex" style="align-items:center;gap:.6rem;margin-bottom:1rem;">
                    <div class="logo-icon" style="width:40px;height:40px;background:linear-gradient(135deg,#c9a84c,#e8c97a);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.1rem;">🌿</div>
                    <span class="logo-text"><?= SITE_NAME ?></span>
                </div>
                <p><?= SITE_TAGLINE ?>. We craft premium herbal wellness products from the purest natural ingredients, lovingly harvested and ethically sourced.</p>
                <div class="footer-social">
                    <a href="#" class="social-btn" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="social-btn" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-btn" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-btn" aria-label="Pinterest"><i class="fab fa-pinterest-p"></i></a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-col">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="<?= SITE_URL ?>/index.php">Home</a></li>
                    <li><a href="<?= SITE_URL ?>/about.php">About Us</a></li>
                    <li><a href="<?= SITE_URL ?>/contact.php">Contact</a></li>
                    <li><a href="<?= SITE_URL ?>/login.php">Login</a></li>
                    <li><a href="<?= SITE_URL ?>/signup.php">Sign Up</a></li>
                </ul>
            </div>

            <!-- Products -->
            <div class="footer-col">
                <h5>Our Products</h5>
                <ul>
                    <li><a href="#">Herbal Juices</a></li>
                    <li><a href="#">Wellness Teas</a></li>
                    <li><a href="#">Essential Oils</a></li>
                    <li><a href="#">Herbal Capsules</a></li>
                    <li><a href="#">Organic Skincare</a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="footer-col footer-newsletter">
                <h5>Stay Connected</h5>
                <p>Subscribe to receive exclusive offers, wellness tips, and new product launches directly to your inbox.</p>
                <form class="newsletter-form" onsubmit="return false;">
                    <input type="email" placeholder="Your email address" aria-label="Email">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-arrow-right"></i></button>
                </form>
                <div style="margin-top:1.5rem;">
                    <p style="font-size:.78rem;color:rgba(255,255,255,.45);margin:0;">📍 123 Wellness Lane, Green Valley, CA 90210</p>
                    <p style="font-size:.78rem;color:rgba(255,255,255,.45);margin:.4rem 0;">📞 +1 (800) 555-HERB</p>
                    <p style="font-size:.78rem;color:rgba(255,255,255,.45);margin:0;">✉️ hello@verdanaherbals.com</p>
                </div>
            </div>
        </div>

        <!-- Footer Bottom -->
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <?= SITE_NAME ?>. All rights reserved. Crafted with 🌿 &amp; ❤️</p>
            <div class="footer-bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Cookie Policy</a>
            </div>
        </div>
    </div>
</footer>

<!-- Main JS -->
<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
</body>
</html>
