<?php
// =============================================
// admin/dashboard.php - Luxury Admin Dashboard
// =============================================
$panelTitle = 'Dashboard';
require_once 'includes/header.php';

// Sample recent orders data
$recentOrders = [
    ['#VH-00821','Sophia Langford','Noni Gold Elixir x2','$76.00','Shipped','2026-04-16'],
    ['#VH-00820','Marcus Chen','Tulsi Clarity Tonic','$24.00','Processing','2026-04-16'],
    ['#VH-00819','Priya Nair','Ashwagandha Reserve','$52.00','Delivered','2026-04-15'],
    ['#VH-00818','David Kim','Aloe Vera Luxe Gel','$29.00','Shipped','2026-04-15'],
    ['#VH-00817','Emma Wilson','Moringa Vitality','$34.00','Pending','2026-04-14'],
];
?>

<div class="panel-content">

    <!-- Welcome Banner -->
    <div class="welcome-card">
        <div>
            <h2>Good <?= (date('H') < 12) ? 'Morning' : (date('H') < 17 ? 'Afternoon' : 'Evening') ?>, <?= htmlspecialchars($_SESSION['admin_name']) ?>!</h2>
            <p>Here's what's happening at <?= SITE_NAME ?> today — <?= date('l, F j, Y') ?>.</p>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="stat-cards">
        <div class="stat-card" data-reveal>
            <div class="stat-header">
                <div class="stat-icon gold"><i class="fas fa-users" style="color:var(--gold);"></i></div>
                <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 12%</span>
            </div>
            <div class="stat-value" data-count="2847" data-suffix="">0</div>
            <div class="stat-label">Total Registered Users</div>
        </div>
        <div class="stat-card green" data-reveal data-delay=".08s">
            <div class="stat-header">
                <div class="stat-icon green"><i class="fas fa-shopping-bag" style="color:var(--green-mid);"></i></div>
                <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 8%</span>
            </div>
            <div class="stat-value" data-count="1294" data-suffix="">0</div>
            <div class="stat-label">Total Orders This Month</div>
        </div>
        <div class="stat-card blue" data-reveal data-delay=".16s">
            <div class="stat-header">
                <div class="stat-icon blue"><i class="fas fa-box" style="color:#3b82f6;"></i></div>
                <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 3%</span>
            </div>
            <div class="stat-value" data-count="154" data-suffix="">0</div>
            <div class="stat-label">Active Products</div>
        </div>
        <div class="stat-card purple" data-reveal data-delay=".24s">
            <div class="stat-header">
                <div class="stat-icon purple"><i class="fas fa-dollar-sign" style="color:#7c3aed;"></i></div>
                <span class="stat-trend up"><i class="fas fa-arrow-up"></i> 21%</span>
            </div>
            <div class="stat-value">$<span data-count="48290" data-suffix="">0</span></div>
            <div class="stat-label">Revenue This Month</div>
        </div>
    </div>

    <!-- Quick Stats Row -->
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1.5rem;margin-bottom:2rem;" class="quick-actions">
        <div class="quick-action" onclick="location.href='user-list.php'">
            <div class="icon">👥</div>
            <span>User List</span>
        </div>
        <div class="quick-action">
            <div class="icon">📦</div>
            <span>Products</span>
        </div>
        <div class="quick-action">
            <div class="icon">📊</div>
            <span>Reports</span>
        </div>
    </div>

    <!-- Recent Orders Table -->
    <div class="panel-table-card" data-reveal>
        <div class="panel-table-header">
            <h4>Recent Orders</h4>
            <a href="#" class="btn btn-outline" style="padding:.4rem 1rem;font-size:.78rem;">View All Orders</a>
        </div>
        <div class="table-responsive">
            <table class="luxury-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                    <tr>
                        <td style="font-weight:600;color:var(--green-deep);"><?= $order[0] ?></td>
                        <td><?= htmlspecialchars($order[1]) ?></td>
                        <td><?= htmlspecialchars($order[2]) ?></td>
                        <td style="font-weight:600;color:var(--gold);"><?= $order[3] ?></td>
                        <td>
                            <?php
                            $cls = match($order[4]) {
                                'Delivered'  => 'status-active',
                                'Shipped'    => 'status-pending',
                                'Processing' => 'status-pending',
                                default      => 'status-inactive',
                            };
                            ?>
                            <span class="status-badge <?= $cls ?>"><?= $order[4] ?></span>
                        </td>
                        <td><?= $order[5] ?></td>
                        <td>
                            <button class="action-btn" title="View"><i class="fas fa-eye"></i></button>
                            <button class="action-btn" title="Edit"><i class="fas fa-edit"></i></button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Bottom Grid: Top Products + Activity -->
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;margin-top:1.5rem;">

        <!-- Top Products -->
        <div class="panel-table-card" data-reveal>
            <div class="panel-table-header">
                <h4>Top Products</h4>
                <span class="badge badge-gold">This Month</span>
            </div>
            <div style="padding:1rem 1.5rem;">
                <?php
                $topProducts = [
                    ['Noni Gold Elixir','312 units','$11,856',85],
                    ['Ashwagandha Reserve','278 units','$14,456',78],
                    ['Tulsi Clarity Tonic','192 units','$4,608',55],
                    ['Aloe Vera Luxe Gel','178 units','$5,162',50],
                ];
                foreach ($topProducts as [$name, $sold, $revenue, $pct]):
                ?>
                <div style="margin-bottom:1.2rem;">
                    <div style="display:flex;justify-content:space-between;margin-bottom:.3rem;">
                        <span style="font-size:.88rem;font-weight:600;color:var(--green-deep);"><?= $name ?></span>
                        <span style="font-size:.82rem;color:var(--text-light);"><?= $sold ?></span>
                    </div>
                    <div style="height:6px;background:var(--cream-dark);border-radius:3px;overflow:hidden;">
                        <div style="height:100%;width:<?= $pct ?>%;background:linear-gradient(90deg,var(--gold),var(--gold-light));border-radius:3px;"></div>
                    </div>
                    <div style="font-size:.78rem;color:var(--gold);font-weight:600;margin-top:.2rem;"><?= $revenue ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Recent Activity Feed -->
        <div class="panel-table-card" data-reveal data-delay=".1s">
            <div class="panel-table-header">
                <h4>Recent Activity</h4>
            </div>
            <div style="padding:1rem 1.5rem;">
                <?php
                $activity = [
                    ['fas fa-user-plus','New user registered','Sophia Langford joined','2 min ago','var(--gold)'],
                    ['fas fa-shopping-cart','New order placed','Order #VH-00821 received','15 min ago','var(--green-mid)'],
                    ['fas fa-star','New review posted','5-star review on Ashwagandha','1 hr ago','#f39c12'],
                    ['fas fa-box','Product updated','Moringa Vitality stock updated','3 hrs ago','#3b82f6'],
                    ['fas fa-tag','Promo code created','WELLNESS20 coupon activated','5 hrs ago','#7c3aed'],
                ];
                foreach ($activity as [$icon, $title, $desc, $time, $color]):
                ?>
                <div style="display:flex;align-items:flex-start;gap:.9rem;margin-bottom:1rem;padding-bottom:1rem;border-bottom:1px solid var(--cream);">
                    <div style="width:34px;height:34px;border-radius:50%;background:rgba(0,0,0,.04);display:flex;align-items:center;justify-content:center;font-size:.85rem;color:<?= $color ?>;flex-shrink:0;">
                        <i class="<?= $icon ?>"></i>
                    </div>
                    <div>
                        <div style="font-size:.85rem;font-weight:600;color:var(--green-deep);"><?= $title ?></div>
                        <div style="font-size:.78rem;color:var(--text-light);"><?= $desc ?></div>
                    </div>
                    <div style="margin-left:auto;font-size:.72rem;color:var(--text-light);white-space:nowrap;"><?= $time ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</div><!-- end .panel-content -->

<?php require_once 'includes/footer.php'; ?>
