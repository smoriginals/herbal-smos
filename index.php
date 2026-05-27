<?php
// =============================================
// index.php - Luxury Homepage
// =============================================
$pageTitle = 'Premium Herbal Wellness';
require_once 'includes/header.php';
?>

<!-- ══════════════════════════════════════
     HERO SECTION
══════════════════════════════════════ -->
<section class="hero" id="home">
    <!-- Background decorative circles -->
    <div class="hero-bg-circle c1"></div>
    <div class="hero-bg-circle c2"></div>

    <div class="container">
        <div class="hero-inner">
            <!-- Content -->
            <div class="hero-content" data-reveal>
                <span class="section-label">✦ Premium Herbal Wellness Since 2010</span>
                <h1>Nature's Finest,<br>Distilled for <em style="font-style:italic;color:var(--gold);">You</em></h1>
                <p>Experience the luxury of pure herbal wellness. Our hand-crafted formulations blend ancient botanical wisdom with modern science for transformative vitality.</p>
                <div class="hero-actions">
                    <a href="#products" class="btn btn-primary"><i class="fas fa-leaf"></i> Explore Collection</a>
                    <a href="about.php"  class="btn btn-outline">Our Story</a>
                </div>
                <div class="hero-stats">
                    <div class="hero-stat">
                        <div class="num" data-count="150" data-suffix="+">0</div>
                        <div class="lbl">Herbal Products</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num" data-count="50000" data-suffix="+">0</div>
                        <div class="lbl">Happy Customers</div>
                    </div>
                    <div class="hero-stat">
                        <div class="num" data-count="14" data-suffix=" Yrs">0</div>
                        <div class="lbl">Experience</div>
                    </div>
                </div>
            </div>

            <!-- Hero Image -->
            <div class="hero-image-wrap float-anim" data-reveal data-delay=".2s">
                <div class="hero-image-card">
                    <img src="https://images.unsplash.com/photo-1612540136494-f79bef7e3c69?w=800&q=80"
                         alt="Premium Herbal Wellness Products" loading="lazy">
                    <!-- Overlay badge -->
                    <div class="hero-badge">🏆 #1 Herbal Brand</div>
                    <!-- Glass tag -->
                    <div class="hero-glass-tag">
                        <strong>100% Organic</strong>
                        Certified Natural Ingredients
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     MARQUEE STRIP
══════════════════════════════════════ -->
<div class="strip">
    <div class="strip-inner">
        <?php
        $items = ['Pure Herbal Extracts','Ayurvedic Formula','No Chemicals','Organically Sourced','Lab Tested','100% Natural','Cold Pressed','Premium Quality'];
        // Duplicate for seamless loop
        $all = array_merge($items, $items);
        foreach ($all as $item):
        ?>
        <div class="strip-item"><i class="fas fa-star" style="font-size:.6rem;"></i> <?= $item ?></div>
        <?php endforeach; ?>
    </div>
</div>

<!-- ══════════════════════════════════════
     FEATURES / WHY CHOOSE US
══════════════════════════════════════ -->
<section class="section" id="features" style="background:var(--cream);">
    <div class="container">
        <div class="text-center" data-reveal>
            <span class="section-label">Why Verdana Herbals</span>
            <h2 class="section-title">The Verdana Difference</h2>
            <div class="divider"></div>
            <p class="section-subtitle">Every product we craft is a testament to purity, potency, and premium quality — because you deserve nothing less.</p>
        </div>
        <div class="features-grid" style="margin-top:3.5rem;">
            <?php
            $features = [
                ['🌱', 'Farm-to-Bottle','We work directly with certified organic farms, ensuring complete traceability from seed to your shelf.'],
                ['🔬', 'Lab Certified','Every batch undergoes rigorous third-party testing for purity, potency, and safety before release.'],
                ['♻️', 'Eco-Conscious','Sustainable harvesting, biodegradable packaging, and carbon-neutral delivery in every order.'],
                ['👩‍⚕️', 'Expert Formulated','Crafted by PhD herbalists and Ayurvedic practitioners with decades of botanical expertise.'],
            ];
            foreach ($features as $i => [$icon, $title, $desc]):
            ?>
            <div class="feature-card" data-reveal data-delay="<?= $i * 0.1 ?>s">
                <div class="feature-icon"><?= $icon ?></div>
                <h4><?= $title ?></h4>
                <p><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     ABOUT / BRAND STORY (Homepage Snippet)
══════════════════════════════════════ -->
<section class="section" style="background:var(--white);">
    <div class="container">
        <div class="about-grid">
            <!-- Images -->
            <div class="about-images" data-reveal>
                <img class="about-img-main"
                     src="https://images.unsplash.com/photo-1540420773420-3366772f4999?w=700&q=80"
                     alt="Herbal farm fresh ingredients" loading="lazy">
                <img class="about-img-accent"
                     src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=500&q=80"
                     alt="Premium herbal wellness" loading="lazy">
            </div>
            <!-- Content -->
            <div class="about-content" data-reveal data-delay=".15s">
                <span class="section-label">Our Story</span>
                <h2 class="section-title">Rooted in Nature,<br>Elevated by Science</h2>
                <div class="divider divider-left"></div>
                <p style="margin-bottom:1.5rem;">Founded in the foothills of the Himalayas, Verdana Herbals was born from a profound respect for nature's healing wisdom. For over a decade, we have been translating ancient botanical knowledge into modern luxury wellness products.</p>
                <div class="about-points">
                    <div class="about-point">
                        <div class="about-point-icon"><i class="fas fa-seedling"></i></div>
                        <div class="about-point-text">
                            <h5>Ethically Sourced</h5>
                            <p>Every ingredient is responsibly wild-crafted or grown on certified organic farms that prioritize biodiversity.</p>
                        </div>
                    </div>
                    <div class="about-point">
                        <div class="about-point-icon"><i class="fas fa-award"></i></div>
                        <div class="about-point-text">
                            <h5>Award-Winning Formulas</h5>
                            <p>Recognised by the Global Wellness Summit as one of the top 10 herbal brands for three consecutive years.</p>
                        </div>
                    </div>
                    <div class="about-point">
                        <div class="about-point-icon"><i class="fas fa-heart"></i></div>
                        <div class="about-point-text">
                            <h5>Community Driven</h5>
                            <p>We invest 5% of every sale into herbal conservation programs and farmer welfare initiatives worldwide.</p>
                        </div>
                    </div>
                </div>
                <a href="about.php" class="btn btn-green" style="margin-top:2rem;">Learn Our Story <i class="fas fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     BEST SELLING PRODUCTS
══════════════════════════════════════ -->
<section class="section" id="products" style="background:var(--cream);">
    <div class="container">
        <div class="text-center" data-reveal>
            <span class="section-label">Bestsellers</span>
            <h2 class="section-title">Our Finest Offerings</h2>
            <div class="divider"></div>
            <p class="section-subtitle">Handpicked formulations adored by wellness enthusiasts worldwide.</p>
        </div>
        <div class="products-grid" style="margin-top:3.5rem;">
            <?php
            $products = [
                ['Noni Gold Elixir', 'Immunity Boost', 'Cold-pressed noni with turmeric & ginger for daily immunity support.', '$38.00', '/ml', '★★★★★', 'https://images.unsplash.com/photo-1614621163898-1c59e48ac22b?w=500&q=80'],
                ['Tulsi Clarity Tonic', 'Herbal Tea', 'Sacred tulsi leaves blended with brahmi for mental clarity & calm.', '$24.00', '/pack', '★★★★★', 'https://images.unsplash.com/photo-1563822249366-3efb23b8e0c9?w=500&q=80'],
                ['Ashwagandha Reserve', 'Adaptogen', 'Premium KSM-66 ashwagandha for stress resilience & vitality.', '$52.00', '/jar', '★★★★★', 'https://images.unsplash.com/photo-1592921870789-04563d55041c?w=500&q=80'],
                ['Aloe Vera Luxe Gel', 'Skincare', 'Pure aloe vera with rosehip & sandalwood for radiant skin.', '$29.00', '/bottle', '★★★★☆', 'https://images.unsplash.com/photo-1598440947619-2c35fc9aa908?w=500&q=80'],
                ['Triphala Digest Plus', 'Gut Health', 'Ancient three-fruit formula expertly dosed for digestive wellness.', '$22.00', '/pack', '★★★★★', 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=500&q=80'],
                ['Moringa Vitality', 'Superfood', 'Miracle moringa powder — nature\'s most complete nutritional source.', '$34.00', '/250g', '★★★★★', 'https://images.unsplash.com/photo-1550583724-b2692b85b150?w=500&q=80'],
                ['Lavender Dream Oil', 'Aromatherapy', 'Pure lavender essential oil for deep relaxation & sleep support.', '$44.00', '/30ml', '★★★★★', 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=500&q=80'],
                ['Giloy Immunity Drops', 'Immunity', 'Liquid giloy extract — the Ayurvedic root of immortality.', '$31.00', '/60ml', '★★★★☆', 'https://images.unsplash.com/photo-1576671081837-49000212a370?w=500&q=80'],
            ];
            foreach ($products as $i => [$name, $cat, $desc, $price, $unit, $stars, $img]):
            ?>
            <div class="product-card" data-reveal data-delay="<?= ($i % 4) * 0.1 ?>s">
                <div class="product-img-wrap">
                    <img src="<?= $img ?>" alt="<?= $name ?>" loading="lazy">
                    <div class="product-overlay">
                        <a href="login.php" class="btn btn-primary" style="font-size:.78rem;padding:.6rem 1rem;width:100%;justify-content:center;">
                            <i class="fas fa-shopping-bag"></i> Add to Cart
                        </a>
                    </div>
                </div>
                <div class="product-body">
                    <div class="product-category"><?= $cat ?></div>
                    <h4><?= $name ?></h4>
                    <p><?= $desc ?></p>
                    <div class="product-footer">
                        <div>
                            <div class="product-price"><?= $price ?><span><?= $unit ?></span></div>
                            <div class="product-stars"><?= $stars ?></div>
                        </div>
                        <button onclick="location.href='login.php'" class="btn btn-outline" style="padding:.4rem .9rem;font-size:.75rem;">
                            Buy Now
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     BENEFITS
══════════════════════════════════════ -->
<section class="section benefits">
    <div class="container" style="position:relative;z-index:1;">
        <div class="text-center" data-reveal>
            <span class="section-label" style="color:var(--gold);">Transformative Results</span>
            <h2 class="section-title" style="color:var(--white);">What Nature Gives You</h2>
            <div class="divider"></div>
            <p class="section-subtitle">Thousands of customers report life-changing wellness improvements within 30 days.</p>
        </div>
        <div class="benefits-grid">
            <?php
            $benefits = [
                ['01', 'Enhanced Immunity', 'Build a robust immune shield naturally. Our adaptogenic blends activate your body\'s innate defence systems for year-round protection.'],
                ['02', 'Deep Vitality', 'Experience steady, natural energy without crashes. Herbal tonics nourish your mitochondria for lasting vitality from sunrise to sunset.'],
                ['03', 'Radiant Skin & Hair', 'Feed your beauty from within. Antioxidant-rich botanical extracts reverse oxidative damage for luminous skin and lustrous hair.'],
                ['04', 'Stress Resilience', 'Adaptogenic herbs modulate cortisol, calm the nervous system, and build long-term resilience to life\'s inevitable stressors.'],
                ['05', 'Digestive Harmony', 'Ancient Ayurvedic formulas restore gut microbiome balance, improve nutrient absorption, and eliminate digestive discomfort.'],
                ['06', 'Restorative Sleep', 'Nervine herbs gently quiet the mind and deepen sleep cycles, so you wake refreshed and ready to thrive every morning.'],
            ];
            foreach ($benefits as $i => [$num, $title, $desc]):
            ?>
            <div class="benefit-card" data-reveal data-delay="<?= ($i % 3) * 0.1 ?>s">
                <div class="benefit-num"><?= $num ?></div>
                <h4><?= $title ?></h4>
                <p><?= $desc ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     TESTIMONIALS
══════════════════════════════════════ -->
<section class="section" style="background:var(--cream);">
    <div class="container">
        <div class="text-center" data-reveal>
            <span class="section-label">Customer Love</span>
            <h2 class="section-title">What Our Community Says</h2>
            <div class="divider"></div>
        </div>
        <div class="testimonials-slider" style="margin-top:3.5rem;">
            <?php
            $testimonials = [
                ['The Noni Gold Elixir has completely transformed my immunity. I haven\'t had a cold in 8 months since starting this routine. Absolutely life-changing!', 'Sophia Langford', 'Wellness Coach, NYC', 'https://randomuser.me/api/portraits/women/44.jpg'],
                ['The packaging alone feels like opening a luxury gift. But what truly impresses is the quality — you can taste and feel the difference from the first sip.', 'Marcus Chen', 'Executive Chef, San Francisco', 'https://randomuser.me/api/portraits/men/32.jpg'],
                ['As a naturopathic doctor, I recommend Verdana to my clients. The lab certifications, sourcing transparency, and clinical efficacy are unmatched in the market.', 'Dr. Priya Nair', 'Naturopathic Physician, LA', 'https://randomuser.me/api/portraits/women/68.jpg'],
            ];
            foreach ($testimonials as $i => [$text, $name, $role, $avatar]):
            ?>
            <div class="testi-card" data-reveal data-delay="<?= $i * 0.12 ?>s">
                <div class="testi-quote">"</div>
                <p class="testi-text"><?= $text ?></p>
                <div class="testi-stars">★★★★★</div>
                <div class="testi-author">
                    <img class="testi-avatar" src="<?= $avatar ?>" alt="<?= $name ?>">
                    <div>
                        <div class="testi-name"><?= $name ?></div>
                        <div class="testi-role"><?= $role ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- ══════════════════════════════════════
     CTA BANNER
══════════════════════════════════════ -->
<section class="section-sm" style="background:var(--white);">
    <div class="container">
        <div class="cta-banner" data-reveal>
            <span class="section-label" style="color:var(--green-deep);">Limited Time Offer</span>
            <h2>Start Your Wellness<br>Journey Today</h2>
            <p>Join 50,000+ wellness enthusiasts. New members enjoy 20% off their first order plus complimentary wellness consultation.</p>
            <div class="flex-center" style="gap:1rem;flex-wrap:wrap;">
                <a href="signup.php" class="btn btn-green"><i class="fas fa-leaf"></i> Join Verdana</a>
                <a href="contact.php" class="btn btn-outline" style="border-color:var(--green-deep);color:var(--green-deep);">Talk to an Expert</a>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
