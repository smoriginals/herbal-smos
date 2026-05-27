<?php
// =============================================
// login.php - Luxury Login Page
// =============================================
require_once 'includes/config.php';

$errorMsg   = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim(htmlspecialchars($_POST['email']    ?? '', ENT_QUOTES, 'UTF-8'));
    $password = $_POST['password'] ?? '';
    $role     = $_POST['role']     ?? 'user';

    // Basic validation
    if (empty($email) || empty($password)) {
        $errorMsg = 'Please enter your email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Invalid email address.';
    } else {
        /* ── Demo login logic (replace with DB query when ready) ── */
        if ($role === 'admin' && $email === 'admin@verdana.com' && $password === 'admin123') {
            $_SESSION['admin_id']   = 1;
            $_SESSION['admin_name'] = 'Admin User';
            $_SESSION['admin_role'] = 'Administrator';
            header('Location: admin/dashboard.php');
            exit;
        } elseif ($role === 'user' && $email === 'user@verdana.com' && $password === 'user123') {
            $_SESSION['user_id']    = 1;
            $_SESSION['user_name']  = 'Jane Wellness';
            $_SESSION['user_email'] = $email;
            header('Location: user/dashboard.php');
            exit;
        } else {
            $errorMsg = 'Invalid credentials. Please try again.';
        }
    }
}

$pageTitle = 'Login';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?> | <?= SITE_NAME ?></title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🌿</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<div class="auth-page">
    <!-- Decorative circles -->
    <div style="position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.12),transparent);top:-150px;left:-150px;pointer-events:none;"></div>
    <div style="position:absolute;width:400px;height:400px;border-radius:50%;background:radial-gradient(circle,rgba(74,103,65,.18),transparent);bottom:-100px;right:-100px;pointer-events:none;"></div>

    <div class="auth-card animate-fadeInUp">
        <!-- Logo -->
        <div class="auth-logo">
            <div class="logo-icon">🌿</div>
            <h2>Welcome Back</h2>
            <p>Sign in to your <?= SITE_NAME ?> account</p>
        </div>

        <!-- Demo hint -->
        <div style="background:var(--gold-pale);border-radius:var(--radius-sm);padding:.8rem 1rem;margin-bottom:1.5rem;font-size:.8rem;color:var(--green-deep);border-left:3px solid var(--gold);">
            <strong>Demo Credentials:</strong><br>
            User: user@verdana.com / user123<br>
            Admin: admin@verdana.com / admin123
        </div>

        <?php if ($errorMsg):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $errorMsg ?></div><?php endif; ?>
        <?php if ($successMsg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $successMsg ?></div><?php endif; ?>

        <form method="POST" action="login.php" novalidate>
            <div class="form-group">
                <label class="form-label">Login As</label>
                <div style="display:flex;gap:.8rem;">
                    <label style="flex:1;cursor:pointer;">
                        <input type="radio" name="role" value="user" checked style="display:none;" id="roleUser">
                        <div class="role-btn" id="roleBtnUser" style="border:2px solid var(--gold);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--green-deep);background:var(--gold-pale);transition:all .3s;">
                            👤 Customer
                        </div>
                    </label>
                    <label style="flex:1;cursor:pointer;">
                        <input type="radio" name="role" value="admin" style="display:none;" id="roleAdmin">
                        <div class="role-btn" id="roleBtnAdmin" style="border:2px solid var(--cream-dark);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--text-light);transition:all .3s;">
                            🛡️ Admin
                        </div>
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="your@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-icon-wrap" style="position:relative;">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Enter your password" required style="padding-right:3rem;">
                    <button type="button" onclick="togglePassword('password','toggleIcon')"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                        <i class="fas fa-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:1.5rem;">
                <label style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;cursor:pointer;">
                    <input type="checkbox" name="remember" style="accent-color:var(--gold);width:15px;height:15px;">
                    <span style="color:var(--text-mid);">Remember me</span>
                </label>
                <a href="#" style="font-size:.85rem;color:var(--green-mid);font-weight:600;">Forgot Password?</a>
            </div>

            <button type="submit" class="btn btn-green btn-full">
                <i class="fas fa-sign-in-alt"></i> Sign In
            </button>
        </form>

        <div class="form-divider"><span>or continue with</span></div>
        <div style="display:flex;gap:.8rem;margin-bottom:1.5rem;">
            <button class="btn" style="flex:1;justify-content:center;background:var(--cream);color:var(--text-dark);border:1.5px solid var(--cream-dark);padding:.7rem;">
                <img src="https://www.google.com/favicon.ico" style="width:18px;height:18px;" alt="Google"> Google
            </button>
            <button class="btn" style="flex:1;justify-content:center;background:#1877f2;color:#fff;padding:.7rem;">
                <i class="fab fa-facebook-f"></i> Facebook
            </button>
        </div>

        <div class="form-footer">
            Don't have an account? <a href="signup.php">Create one free</a>
        </div>
        <div style="text-align:center;margin-top:1rem;">
            <a href="index.php" style="font-size:.82rem;color:var(--text-light);">← Back to Website</a>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
// Role toggle UI
document.querySelectorAll('input[name="role"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        var userBtn  = document.getElementById('roleBtnUser');
        var adminBtn = document.getElementById('roleBtnAdmin');
        if (this.value === 'user') {
            userBtn.style.cssText  = 'border:2px solid var(--gold);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--green-deep);background:var(--gold-pale);transition:all .3s;';
            adminBtn.style.cssText = 'border:2px solid var(--cream-dark);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--text-light);transition:all .3s;';
        } else {
            adminBtn.style.cssText = 'border:2px solid var(--gold);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--green-deep);background:var(--gold-pale);transition:all .3s;';
            userBtn.style.cssText  = 'border:2px solid var(--cream-dark);border-radius:var(--radius-sm);padding:.7rem;text-align:center;font-size:.85rem;font-weight:600;color:var(--text-light);transition:all .3s;';
        }
    });
});

// Password toggle
function togglePassword(fieldId, iconId) {
    var field = document.getElementById(fieldId);
    var icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye','fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash','fa-eye');
    }
}
</script>
</body>
</html>
