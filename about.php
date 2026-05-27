<?php
// =============================================
// about.php - Luxury About Page
// =============================================
$pageTitle = 'About Us';
require_once 'includes/header.php';
?>

<!-- Page Hero -->
<section class="page-hero">
    <div class="container" style="position:relative;z-index:1;">
        <span class="section-label">Our Story</span>
        <h1>Rooted in Nature,<br>Driven by Purpose</h1>
        <p>We believe that true wellness comes from nature — pure, unaltered, and powerfully alive.</p>
        <nav class="breadcrumb">
            <a href="index.php">Home</a>
            <span class="sep">›</span>
            <span style="color:var(--gold);">About</span>
        </nav>
    </div>
</section>

<!-- ══════════════════════════════════════
     BRAND STORY
══════════════════════════════════════ -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="about-grid">
            <div class="about-images" data-reveal>
                <img class="about-img-main"
                     src="https://images.unsplash.com/photo-1465146344425-f00d5f5c8f07?w=700&q=80"
                     alt="Herbal garden origin" loading="lazy">
                <img class="about-img-accent"
                     src="https://images.unsplash.com/photo-1511690656952-34342bb7c2f2?w=500&q=80"
                     alt="Herbal preparation" loading="lazy">
            </div>
            <div class="about-content" data-reveal data-delay=".15s">
                <span class="section-label">The Beginning</span>
                <h2 class="section-title">Where It All Began</h2>
                <div class="divider divider-left"></div>
                <p style="margin-bottom:1.2rem;">In 2010, our founders — a botanist and an Ayurvedic practitioner — retreated to the Himalayan foothills with a singular mission: to create wellness products that were as pure as nature intended and as luxurious as you deserve.</p>
                <p style="margin-bottom:1.2rem;">What began as a small-batch herbal workshop has grown into a globally recognised luxury wellness brand, trusted by 50,000+ customers across 40 countries — yet our founding principles remain unchanged.</p>
                <p>Every Verdana product is still crafted with the same reverence for botanical science, the same commitment to zero compromise, and the same passionate belief that wellness should never cost the earth — literally or figuratively.</p>
                <div style="display:flex;gap:2rem;margin-top:2.5rem;flex-wrap:wrap;">
                    <div>
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">50K+</div>
                        <div style="font-size:.82rem;color:var(--text-light);text-transform:uppercase;letter-spacing:.1em;">Happy Customers</div>
                    </div>
                    <div>
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">150+</div>
                        <div style="font-size:.82rem;color:var(--text-light);text-transform:uppercase;letter-spacing:.1em;">Herbal Products</div>
                    </div>
                    <div>
                        <div style="font-family:var(--font-serif);font-size:2.2rem;font-weight:700;color:var(--gold);">40+</div>
                        <div style="font-size:.82rem;color:var(--text-light);text-transform:uppercase;letter-spacing:.1em;">Countries Served</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     MISSION / VISION / VALUES
══════════════════════════════════════ -->
<section class="section" style="background:var(--cream);">
    <div class="container">
        <div class="text-center" data-reveal>
            <span class="section-label">Our Foundation</span>
            <h2 class="section-title">Mission, Vision & Values</h2>
            <div class="divider"></div>
        </div>
        <div class="mission-grid" style="margin-top:3.5rem;">
            <?php
            $pillars = [
                ['🌍', 'Our Mission', 'To democratise luxury herbal wellness — making the most potent, pure botanical formulations accessible to every person who values natural living without compromise.'],
                ['🔭', 'Our Vision', 'A world where every home has access to the healing power of nature. We envision wellness that is regenerative, equitable, and deeply rooted in botanical science.'],
                ['💎', 'Our Values', 'Purity before profit. Transparency in everything. Reverence for nature. Respect for communities. Relentless pursuit of quality that sets the global benchmark.'],
            ];
            foreach ($pillars as [$icon, $title, $desc]):
            ?>
            <div class="mission-card" data-reveal>
                <div class="mission-icon"><?= $icon ?></div>
                <h3><?= $title ?></h3>
                <p><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     WHY CHOOSE US
══════════════════════════════════════ -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="about-grid">
            <div class="about-content" data-reveal>
                <span class="section-label">Why Verdana</span>
                <h2 class="section-title">The Standards That<br>Set Us Apart</h2>
                <div class="divider divider-left"></div>
                <div class="about-points" style="margin-top:1.5rem;">
                    <?php
                    $points = [
                        ['🌿', 'Certified Organic', 'Every ingredient holds USDA Organic or equivalent international certification.'],
                        ['🔬', 'Third-Party Tested', 'Independent lab testing for heavy metals, pesticide residues, microbials, and potency.'],
                        ['🌱', 'Regenerative Sourcing', 'We partner only with farms that replenish what they harvest, protecting biodiversity.'],
                        ['📦', 'Sustainable Packaging', 'Glass, recycled paper, and plant-based inks. Net-zero plastic commitment by 2025.'],
                        ['❤️', 'Social Impact', '5% of every purchase funds farmer welfare programs and herbal conservation projects.'],
                    ];
                    foreach ($points as [$icon, $title, $desc]):
                    ?>
                    <div class="about-point">
                        <div class="about-point-icon"><?= $icon ?></div>
                        <div class="about-point-text">
                            <h5><?= $title ?></h5>
                            <p><?= $desc ?></p>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div style="display:flex;flex-direction:column;gap:1.2rem;" data-reveal data-delay=".15s">
                <img src="https://images.unsplash.com/photo-1591348278863-a8fb3887e2aa?w=650&q=80"
                     alt="Organic herbal laboratory"
                     style="border-radius:var(--radius-md);object-fit:cover;height:260px;width:100%;box-shadow:var(--shadow-md);" loading="lazy">
                <img src="https://images.unsplash.com/photo-1501004318641-b39e6451bec6?w=650&q=80"
                     alt="Nature ingredients"
                     style="border-radius:var(--radius-md);object-fit:cover;height:240px;width:100%;box-shadow:var(--shadow-md);" loading="lazy">
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     TEAM
══════════════════════════════════════ -->
<section class="section" style="background:var(--cream);">
    <div class="container">
        <div class="text-center" data-reveal>
            <span class="section-label">The People</span>
            <h2 class="section-title">Meet Our Experts</h2>
            <div class="divider"></div>
            <p class="section-subtitle">A passionate team of botanists, herbalists, and wellness visionaries.</p>
        </div>
        <div class="team-grid" style="margin-top:3.5rem;">
            <?php
            $team = [
                ['Dr. Ananya Sharma','Chief Botanist','https://randomuser.me/api/portraits/women/65.jpg'],
                ['Rajan Mehta','Ayurvedic Director','https://randomuser.me/api/portraits/men/41.jpg'],
                ['Elena Vasquez','Head of Formulation','https://randomuser.me/api/portraits/women/29.jpg'],
                ['James Okafor','Quality Assurance Lead','https://randomuser.me/api/portraits/men/55.jpg'],
            ];
            foreach ($team as [$name, $role, $img]):
            ?>
            <div class="team-card" data-reveal>
                <div class="team-img">
                    <img src="<?= $img ?>" alt="<?= $name ?>" loading="lazy">
                </div>
                <div class="team-body">
                    <h4><?= $name ?></h4>
                    <span><?= $role ?></span>
                    <div class="footer-social" style="justify-content:center;margin-top:.8rem;">
                        <a href="#" class="social-btn" style="width:30px;height:30px;font-size:.75rem;"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="social-btn" style="width:30px;height:30px;font-size:.75rem;"><i class="fab fa-twitter"></i></a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="section-sm" style="background:var(--white);">
    <div class="container">
        <div class="cta-banner" data-reveal>
            <h2>Ready to Experience<br>the Verdana Difference?</h2>
            <p>Begin your premium herbal wellness journey today and feel nature's finest working for you.</p>
            <div class="flex-center" style="gap:1rem;flex-wrap:wrap;">
                <a href="signup.php" class="btn btn-green"><i class="fas fa-leaf"></i> Join the Community</a>
                <a href="contact.php" class="btn btn-outline" style="border-color:var(--green-deep);color:var(--green-deep);">Get in Touch</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
