<?php
// =============================================
// admin/user-list.php - User Management Page
// =============================================
$panelTitle = 'User Management';
require_once 'includes/header.php';

// Sample users data (replace with DB query when ready)
$users = [
    [1,'Sophia Langford','sophia@gmail.com','+1 310-555-0101','Premium','Active','2026-01-05'],
    [2,'Marcus Chen','marcus@gmail.com','+1 415-555-0202','Standard','Active','2026-01-19'],
    [3,'Dr. Priya Nair','priya@clinic.com','+1 213-555-0303','Premium','Active','2026-02-03'],
    [4,'David Kim','david.k@outlook.com','+1 650-555-0404','Standard','Inactive','2026-02-14'],
    [5,'Emma Wilson','emma.w@icloud.com','+1 312-555-0505','Standard','Active','2026-02-28'],
    [6,'James Okafor','james.o@yahoo.com','+1 404-555-0606','Premium','Active','2026-03-07'],
    [7,'Nina Patel','nina.p@gmail.com','+1 718-555-0707','Standard','Pending','2026-03-15'],
    [8,'Lucas Ford','lucas.f@hotmail.com','+1 206-555-0808','Standard','Active','2026-03-22'],
    [9,'Aisha Mahmood','aisha.m@gmail.com','+1 480-555-0909','Premium','Active','2026-04-01'],
    [10,'Oliver Braun','oliver.b@gmail.com','+1 503-555-1010','Standard','Inactive','2026-04-08'],
];
?>

<div class="panel-content">

    <!-- Page Title Row -->
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;flex-wrap:wrap;gap:1rem;">
        <div>
            <h3 style="color:var(--green-deep);margin:0;">All Users</h3>
            <p style="font-size:.85rem;color:var(--text-light);margin:0;"><?= count($users) ?> registered members</p>
        </div>
        <div style="display:flex;gap:.8rem;flex-wrap:wrap;">
            <button class="btn btn-outline" style="padding:.55rem 1.1rem;font-size:.82rem;">
                <i class="fas fa-filter"></i> Filter
            </button>
            <button class="btn btn-outline" style="padding:.55rem 1.1rem;font-size:.82rem;">
                <i class="fas fa-download"></i> Export CSV
            </button>
            <button class="btn btn-primary" style="padding:.55rem 1.1rem;font-size:.82rem;">
                <i class="fas fa-user-plus"></i> Add User
            </button>
        </div>
    </div>

    <!-- Search / Filter Bar -->
    <div class="panel-table-card" style="padding:1.2rem 1.5rem;margin-bottom:1.5rem;" data-reveal>
        <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
            <div class="input-icon-wrap" style="flex:1;min-width:200px;">
                <i class="fas fa-search input-icon"></i>
                <input type="text" class="form-control" placeholder="Search users by name or email..."
                       style="padding-left:2.8rem;background:var(--cream);"
                       oninput="filterTable(this.value)">
            </div>
            <select class="form-control" style="width:auto;min-width:140px;background:var(--cream);" onchange="filterByStatus(this.value)">
                <option value="">All Statuses</option>
                <option value="Active">Active</option>
                <option value="Inactive">Inactive</option>
                <option value="Pending">Pending</option>
            </select>
            <select class="form-control" style="width:auto;min-width:140px;background:var(--cream);">
                <option value="">All Plans</option>
                <option value="Premium">Premium</option>
                <option value="Standard">Standard</option>
            </select>
        </div>
    </div>

    <!-- Users Table -->
    <div class="panel-table-card" data-reveal>
        <div class="panel-table-header">
            <h4>Registered Members</h4>
            <span class="badge badge-green">Total: <?= count($users) ?></span>
        </div>
        <div class="table-responsive">
            <table class="luxury-table" id="userTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>User</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Plan</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="userTableBody">
                    <?php foreach ($users as $user): ?>
                    <tr class="user-row">
                        <td style="color:var(--text-light);font-size:.82rem;">#<?= str_pad($user[0], 4, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <div class="user-cell">
                                <div class="user-cell-avatar"><?= strtoupper(substr($user[1], 0, 1)) ?></div>
                                <span style="font-weight:600;color:var(--green-deep);"><?= htmlspecialchars($user[1]) ?></span>
                            </div>
                        </td>
                        <td><?= htmlspecialchars($user[2]) ?></td>
                        <td><?= htmlspecialchars($user[3]) ?></td>
                        <td>
                            <span class="badge <?= $user[4]==='Premium' ? 'badge-gold':'badge-green' ?>">
                                <?= $user[4]==='Premium' ? '★ ':''; ?><?= $user[4] ?>
                            </span>
                        </td>
                        <td>
                            <?php
                            $cls = match($user[5]) {
                                'Active'   => 'status-active',
                                'Inactive' => 'status-inactive',
                                default    => 'status-pending',
                            };
                            ?>
                            <span class="status-badge <?= $cls ?>"><?= $user[5] ?></span>
                        </td>
                        <td style="color:var(--text-light);font-size:.85rem;"><?= $user[6] ?></td>
                        <td>
                            <button class="action-btn" title="View Profile"><i class="fas fa-eye"></i></button>
                            <button class="action-btn" title="Edit User"><i class="fas fa-edit"></i></button>
                            <button class="action-btn" title="Send Email"><i class="fas fa-envelope"></i></button>
                            <button class="action-btn" title="Delete" style="color:#e74c3c;"
                                    onclick="confirmDelete('<?= htmlspecialchars($user[1]) ?>')">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Pagination (visual) -->
        <div style="padding:1rem 1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.8rem;border-top:1px solid var(--cream-dark);">
            <p style="font-size:.82rem;color:var(--text-light);margin:0;">Showing 1–<?= count($users) ?> of <?= count($users) ?> users</p>
            <div style="display:flex;gap:.4rem;">
                <?php for ($p = 1; $p <= 3; $p++): ?>
                <button style="width:32px;height:32px;border:1.5px solid <?= $p===1?'var(--gold)':'var(--cream-dark)' ?>;border-radius:6px;background:<?= $p===1?'var(--gold-pale)':'var(--white)' ?>;font-size:.82rem;cursor:pointer;font-weight:<?= $p===1?'700':'400' ?>;color:var(--green-deep);"><?= $p ?></button>
                <?php endfor; ?>
                <button style="padding:0 .8rem;height:32px;border:1.5px solid var(--cream-dark);border-radius:6px;background:var(--white);font-size:.82rem;cursor:pointer;color:var(--text-light);">Next →</button>
            </div>
        </div>
    </div>

</div><!-- end .panel-content -->

<script>
// Client-side search filter
function filterTable(query) {
    var rows = document.querySelectorAll('#userTableBody .user-row');
    query = query.toLowerCase();
    rows.forEach(function(row) {
        var text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });
}

// Status filter
function filterByStatus(status) {
    var rows = document.querySelectorAll('#userTableBody .user-row');
    rows.forEach(function(row) {
        if (!status) { row.style.display = ''; return; }
        row.style.display = row.textContent.includes(status) ? '' : 'none';
    });
}

// Delete confirmation
function confirmDelete(name) {
    if (confirm('Are you sure you want to delete user "' + name + '"? This action cannot be undone.')) {
        alert('User "' + name + '" deleted successfully. (Demo — connect DB to implement.)');
    }
}
</script>

<?php require_once 'includes/footer.php'; ?>
