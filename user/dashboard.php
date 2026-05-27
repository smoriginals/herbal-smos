<?php
// =============================================
// user/dashboard.php - User Dashboard
// =============================================
$panelTitle = 'My Dashboard';
require_once 'includes/header.php';

// Sample recent orders
$myOrders = [
    ['#VH-00821','Noni Gold Elixir x2','$76.00','Shipped','2026-04-16'],
    ['#VH-00804','Tulsi Clarity Tonic','$24.00','Delivered','2026-04-02'],
    ['#VH-00789','Ashwagandha Reserve','$52.00','Delivered','2026-03-20'],
];
?>

<div class="panel-content">

    <!-- Welcome Card -->
    <div class="welcome-card" data-reveal>
        <div>
            <h2>Welcome back, <?= $userName ?>! 🌿</h2>
            <p>Your wellness journey is blooming. Here's your personal dashboard for <?= date('F Y') ?>.</p>
            <div style="display:flex;gap:1rem;margin-top:1.5rem;flex-wrap:wrap;">
                <a href="#" class="btn btn-white" style="font-size:.82rem;padding:.6rem 1.2rem;color:var(--green-deep);">
                    <i class="fas fa-shopping-bag"></i> Shop Now
                </a>
                <a href="#" class="btn" style="background:rgba(255,255,255,.15);color:var(--white);border:1px solid rgba(255,255,255,.3);border-radius:50px;font-size:.82rem;padding:.6rem 1.2rem;">
                    <i class="fas fa-calendar-alt"></i> Book Consultation
                </a>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="stat-cards" data-reveal>
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon gold"><i class="fas fa-shopping-bag" style="color:var(--gold);"></i></div>
                <span class="stat-trend up">+2 this month</span>
            </div>
            <div class="stat-value">8</div>
            <div class="stat-label">Total Orders</div>
        </div>
        <div class="stat-card green">
            <div class="stat-header">
                <div class="stat-icon green"><i class="fas fa-heart" style="color:var(--green-mid);"></i></div>
                <span class="badge badge-green">Active</span>
            </div>
            <div class="stat-value">12</div>
            <div class="stat-label">Wishlist Items</div>
        </div>
        <div class="stat-card blue">
            <div class="stat-header">
                <div class="stat-icon blue"><i class="fas fa-star" style="color:#3b82f6;"></i></div>
            </div>
            <div class="stat-value">2,450</div>
            <div class="stat-label">Wellness Points</div>
        </div>
        <div class="stat-card purple">
            <div class="stat-header">
                <div class="stat-icon purple"><i class="fas fa-dollar-sign" style="color:#7c3aed;"></i></div>
            </div>
            <div class="stat-value">$384</div>
            <div class="stat-label">Total Spent</div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="margin-bottom:2rem;" data-reveal>
        <h4 style="color:var(--green-deep);margin-bottom:1rem;">Quick Actions</h4>
        <div class="quick-actions">
            <div class="quick-action">
                <div class="icon">🛍️</div>
                <span>Browse Products</span>
            </div>
            <div class="quick-action">
                <div class="icon">📦</div>
                <span>Track Order</span>
            </div>
            <div class="quick-action">
                <div class="icon">❤️</div>
                <span>My Wishlist</span>
            </div>
            <div class="quick-action">
                <div class="icon">🌿</div>
                <span>Wellness Plan</span>
            </div>
            <div class="quick-action">
                <div class="icon">⭐</div>
                <span>Write Review</span>
            </div>
            <div class="quick-action">
                <div class="icon">📅</div>
                <span>Book Session</span>
            </div>
            <div class="quick-action">
                <div class="icon">🎟️</div>
                <span>My Coupons</span>
            </div>
            <div class="quick-action" onclick="location.href='logout.php'">
                <div class="icon">🚪</div>
                <span>Logout</span>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display:grid;grid-template-columns:2fr 1fr;gap:1.5rem;">

        <!-- Recent Orders -->
        <div class="panel-table-card" data-reveal>
            <div class="panel-table-header">
                <h4>My Recent Orders</h4>
                <a href="#" class="btn btn-outline" style="padding:.4rem .9rem;font-size:.78rem;">View All</a>
            </div>
            <div class="table-responsive">
                <table class="luxury-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Product</th>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($myOrders as $order): ?>
                        <tr>
                            <td style="font-weight:600;color:var(--green-deep);"><?= $order[0] ?></td>
                            <td><?= htmlspecialchars($order[1]) ?></td>
                            <td style="font-weight:600;color:var(--gold);"><?= $order[2] ?></td>
                            <td>
                                <?php $cls = $order[3]==='Delivered'?'status-active':'status-pending'; ?>
                                <span class="status-badge <?= $cls ?>"><?= $order[3] ?></span>
                            </td>
                            <td style="font-size:.82rem;color:var(--text-light);"><?= $order[4] ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Profile Summary -->
        <div style="display:flex;flex-direction:column;gap:1.5rem;">

            <!-- Profile Card -->
            <div class="panel-table-card" data-reveal data-delay=".1s">
                <div class="panel-table-header">
                    <h4>Profile Summary</h4>
                    <button class="btn btn-outline" style="padding:.3rem .8rem;font-size:.75rem;"><i class="fas fa-edit"></i> Edit</button>
                </div>
                <div style="padding:1.5rem;text-align:center;">
                    <div style="width:72px;height:72px;border-radius:50%;background:linear-gradient(135deg,var(--gold),var(--gold-light));display:flex;align-items:center;justify-content:center;font-weight:700;font-size:1.8rem;color:var(--green-deep);margin:0 auto 1rem;">
                        <?= $initials ?>
                    </div>
                    <h4 style="color:var(--green-deep);margin-bottom:.3rem;"><?= $userName ?></h4>
                    <p style="font-size:.82rem;color:var(--text-light);margin-bottom:.5rem;"><?= $userEmail ?></p>
                    <span class="badge badge-gold" style="font-size:.72rem;">★ Premium Member</span>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:.8rem;margin-top:1.2rem;text-align:left;">
                        <div style="background:var(--cream);border-radius:8px;padding:.8rem;text-align:center;">
                            <div style="font-family:var(--font-serif);font-size:1.4rem;font-weight:700;color:var(--gold);">8</div>
                            <div style="font-size:.72rem;color:var(--text-light);">Orders</div>
                        </div>
                        <div style="background:var(--cream);border-radius:8px;padding:.8rem;text-align:center;">
                            <div style="font-family:var(--font-serif);font-size:1.4rem;font-weight:700;color:var(--gold);">2,450</div>
                            <div style="font-size:.72rem;color:var(--text-light);">Points</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="panel-table-card" data-reveal data-delay=".15s">
                <div class="panel-table-header"><h4>Recent Activity</h4></div>
                <div style="padding:1rem 1.5rem;">
                    <?php
                    $activities = [
                        ['fas fa-shopping-bag','Order #VH-00821 shipped','16 Apr','var(--gold)'],
                        ['fas fa-star','Review posted on Tulsi Tonic','10 Apr','#f39c12'],
                        ['fas fa-gift','Earned 152 wellness points','04 Apr','var(--green-mid)'],
                        ['fas fa-heart','Added Moringa to wishlist','01 Apr','#e74c3c'],
                    ];
                    foreach ($activities as [$icon,$text,$date,$color]):
                    ?>
                    <div style="display:flex;align-items:center;gap:.8rem;padding:.65rem 0;border-bottom:1px solid var(--cream);">
                        <div style="width:30px;height:30px;border-radius:50%;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;font-size:.8rem;color:<?= $color ?>;flex-shrink:0;">
                            <i class="<?= $icon ?>"></i>
                        </div>
                        <div style="flex:1;font-size:.83rem;color:var(--text-mid);"><?= $text ?></div>
                        <div style="font-size:.75rem;color:var(--text-light);white-space:nowrap;"><?= $date ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>
    </div>

</div><!-- end .panel-content -->

<?php require_once 'includes/footer.php'; ?>
