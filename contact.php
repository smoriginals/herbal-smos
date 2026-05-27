<?php
// =============================================
// contact.php - Luxury Contact Page
// =============================================
$pageTitle   = 'Contact Us';
$successMsg  = '';
$errorMsg    = '';

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim(htmlspecialchars($_POST['name']    ?? '', ENT_QUOTES, 'UTF-8'));
    $email   = trim(htmlspecialchars($_POST['email']   ?? '', ENT_QUOTES, 'UTF-8'));
    $subject = trim(htmlspecialchars($_POST['subject'] ?? '', ENT_QUOTES, 'UTF-8'));
    $message = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

    if (empty($name) || empty($email) || empty($message)) {
        $errorMsg = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Please enter a valid email address.';
    } else {
        // TODO: Connect mail or DB when ready
        // mail($to, $subject, $message, $headers);
        $successMsg = 'Thank you, ' . $name . '! Your message has been received. We\'ll get back to you within 24 hours.';
    }
}

require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label">Get in Touch</span>
        <h1>We'd Love to Hear<br>From You</h1>
        <p>Whether you have a question, need a wellness consultation, or simply want to say hello — we're here.</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">›</span>
            <span style="color:var(--gold);">Contact</span>
        </nav>
    </div>
</section>

<!-- ══════════════════════════════════════
     CONTACT SECTION
══════════════════════════════════════ -->
<section class="section" style="background:var(--cream);">
    <div class="container">
        <div class="contact-grid">
            <!-- Left: Info Cards + Map -->
            <div data-reveal>
                <span class="section-label">Reach Us</span>
                <h2 class="section-title" style="text-align:left;font-size:clamp(1.6rem,3vw,2.4rem);">Ways to<br>Connect</h2>
                <div class="divider divider-left"></div>
                <p style="margin-bottom:2rem;">Our wellness experts are available Monday–Saturday, 9am–6pm PST. Premium members receive priority 24/7 support.</p>

                <div class="contact-info-cards">
                    <div class="contact-info-card">
                        <div class="contact-icon">📍</div>
                        <div>
                            <h5>Visit Our Studio</h5>
                            <p>123 Wellness Lane, Green Valley<br>Los Angeles, CA 90210, USA</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">📞</div>
                        <div>
                            <h5>Call Us</h5>
                            <p>+1 (800) 555-HERB (4372)<br>Mon–Sat, 9am–6pm PST</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">✉️</div>
                        <div>
                            <h5>Email Us</h5>
                            <p>hello@verdanaherbals.com<br>support@verdanaherbals.com</p>
                        </div>
                    </div>
                    <div class="contact-info-card">
                        <div class="contact-icon">💬</div>
                        <div>
                            <h5>Live Chat</h5>
                            <p>Chat with a wellness expert<br>Average response: &lt; 5 minutes</p>
                        </div>
                    </div>
                </div>

                <!-- Map placeholder -->
                <div class="map-placeholder">
                    <div style="text-align:center;">
                        <div style="font-size:2.5rem;margin-bottom:.5rem;">🗺️</div>
                        <p style="color:var(--green-mid);font-weight:600;">Interactive Map</p>
                        <p style="font-size:.82rem;">Google Maps embed goes here</p>
                    </div>
                </div>
            </div>

            <!-- Right: Form -->
            <div class="contact-form-card" data-reveal data-delay=".15s">
                <span class="section-label">Send a Message</span>
                <h3 style="color:var(--green-deep);margin-bottom:1.8rem;font-size:1.6rem;">Tell Us How We Can Help</h3>

                <?php if ($successMsg): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $successMsg ?></div>
                <?php endif; ?>
                <?php if ($errorMsg): ?>
                <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $errorMsg ?></div>
                <?php endif; ?>

                <form method="POST" action="contact.php" novalidate>
                    <div class="form-grid-2">
                        <div class="form-group">
                            <label class="form-label" for="name">Full Name *</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="name" name="name" class="form-control" placeholder="Your full name" required
                                       value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="email">Email Address *</label>
                            <div class="input-icon-wrap">
                                <i class="fas fa-envelope input-icon"></i>
                                <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com" required
                                       value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="phone">Phone Number</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-phone input-icon"></i>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+1 (555) 000-0000">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="subject">Subject</label>
                        <div class="input-icon-wrap">
                            <i class="fas fa-tag input-icon"></i>
                            <select id="subject" name="subject" class="form-control" style="cursor:pointer;">
                                <option value="">Select a topic</option>
                                <option value="product">Product Enquiry</option>
                                <option value="wellness">Wellness Consultation</option>
                                <option value="order">Order Support</option>
                                <option value="wholesale">Wholesale / Partnerships</option>
                                <option value="other">General Enquiry</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="message">Your Message *</label>
                        <textarea id="message" name="message" class="form-control" rows="5" placeholder="Tell us how we can help you..." required style="resize:vertical;"><?= htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-green btn-full" style="font-size:.95rem;padding:1rem 2rem;">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     PREMIUM SUPPORT SECTION
══════════════════════════════════════ -->
<section class="section-sm" style="background:var(--white);">
    <div class="container">
        <div class="cta-banner" data-reveal>
            <h2>Need Personalised<br>Wellness Guidance?</h2>
            <p>Book a free 30-minute consultation with one of our certified Ayurvedic practitioners and receive a custom herbal protocol tailored to your unique constitution.</p>
            <a href="signup.php" class="btn btn-green"><i class="fas fa-calendar-alt"></i> Book Free Consultation</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
