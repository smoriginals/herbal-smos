<?php
// =============================================
// admin/login.php - Admin Login Page
// =============================================
require_once '../includes/config.php';

// Redirect if already logged in
if (isset($_SESSION['admin_id'])) {
    header('Location: dashboard.php');
    exit;
}

$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(htmlspecialchars($_POST['email']    ?? '', ENT_QUOTES, 'UTF-8'));
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errorMsg = 'Please enter your credentials.';
    } elseif ($email === 'admin@verdana.com' && $password === 'admin123') {
        $_SESSION['admin_id']   = 1;
        $_SESSION['admin_name'] = 'Admin User';
        $_SESSION['admin_role'] = 'Administrator';
        header('Location: dashboard.php');
        exit;
    } else {
        $errorMsg = 'Invalid admin credentials.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | <?= SITE_NAME ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-page" style="background:linear-gradient(135deg,#0a1a12 0%,#1a3c2e 60%,#111a0d 100%);">
    <div style="position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.1),transparent);top:-100px;right:-100px;pointer-events:none;"></div>

    <div class="auth-card animate-fadeInUp">
        <div class="auth-logo">
            <div class="logo-icon" style="background:linear-gradient(135deg,#1a3c2e,#2d5a3d);">🛡️</div>
            <h2>Admin Portal</h2>
            <p><?= SITE_NAME ?> — Restricted Access</p>
        </div>

        <div style="background:rgba(201,168,76,.08);border:1px solid rgba(201,168,76,.2);border-radius:var(--radius-sm);padding:.75rem 1rem;margin-bottom:1.2rem;font-size:.8rem;color:var(--green-mid);">
            <strong>Demo:</strong> admin@verdana.com / admin123
        </div>

        <?php if ($errorMsg): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-triangle"></i> <?= $errorMsg ?></div>
        <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label class="form-label" for="email">Admin Email</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="admin@verdana.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-icon-wrap" style="position:relative;">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Enter admin password" required style="padding-right:3rem;">
                    <button type="button" onclick="togglePasswd()"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                        <i class="fas fa-eye" id="pwEye"></i>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-green btn-full" style="padding:1rem;">
                <i class="fas fa-sign-in-alt"></i> Access Admin Panel
            </button>
        </form>

        <div style="text-align:center;margin-top:1.5rem;">
            <a href="<?= SITE_URL ?>/index.php" style="font-size:.82rem;color:var(--text-light);">← Back to Website</a>
        </div>
    </div>
</div>

<script>
function togglePasswd() {
    var f = document.getElementById('password');
    var i = document.getElementById('pwEye');
    f.type = f.type==='password' ? 'text' : 'password';
    i.className = f.type==='password' ? 'fas fa-eye' : 'fas fa-eye-slash';
}
</script>
</body>
</html>
