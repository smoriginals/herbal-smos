<?php
// =============================================
// signup.php - Luxury Signup Page
// =============================================
require_once 'includes/config.php';

$errorMsg   = '';
$successMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim(htmlspecialchars($_POST['name']     ?? '', ENT_QUOTES, 'UTF-8'));
    $email    = trim(htmlspecialchars($_POST['email']    ?? '', ENT_QUOTES, 'UTF-8'));
    $phone    = trim(htmlspecialchars($_POST['phone']    ?? '', ENT_QUOTES, 'UTF-8'));
    $password = $_POST['password']  ?? '';
    $confirm  = $_POST['confirm']   ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($confirm)) {
        $errorMsg = 'Please fill in all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errorMsg = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $errorMsg = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $errorMsg = 'Passwords do not match.';
    } else {
        /* TODO: Insert into DB when connected
           $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
           $stmt = $conn->prepare("INSERT INTO users (name,email,password,phone) VALUES (?,?,?,?)");
           $stmt->bind_param('ssss', $name, $email, $hashedPassword, $phone);
           $stmt->execute();
        */
        $successMsg = 'Welcome to Verdana Herbals, ' . $name . '! Your account has been created. <a href="login.php" style="color:var(--green-mid);font-weight:700;">Sign in here →</a>';
    }
}

$pageTitle = 'Create Account';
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
    <style>
        /* Strength indicator */
        .strength-bar { height: 4px; border-radius: 2px; margin-top: .4rem; background: var(--cream-dark); overflow: hidden; }
        .strength-fill { height: 100%; border-radius: 2px; width: 0; transition: width .4s, background .4s; }
        .strength-text { font-size: .75rem; color: var(--text-light); margin-top: .3rem; }
    </style>
</head>
<body>

<div class="auth-page" style="padding:4rem 1.5rem;">
    <!-- Decorative -->
    <div style="position:absolute;width:500px;height:500px;border-radius:50%;background:radial-gradient(circle,rgba(201,168,76,.12),transparent);bottom:-150px;right:-150px;pointer-events:none;"></div>
    <div style="position:absolute;width:350px;height:350px;border-radius:50%;background:radial-gradient(circle,rgba(74,103,65,.15),transparent);top:-100px;left:-100px;pointer-events:none;"></div>

    <div class="auth-card animate-fadeInUp" style="max-width:560px;">
        <!-- Logo -->
        <div class="auth-logo">
            <div class="logo-icon">🌿</div>
            <h2>Join Verdana</h2>
            <p>Create your premium wellness account</p>
        </div>

        <?php if ($errorMsg):   ?><div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $errorMsg ?></div><?php endif; ?>
        <?php if ($successMsg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $successMsg ?></div><?php endif; ?>

        <?php if (!$successMsg): ?>
        <form method="POST" action="signup.php" novalidate>
            <div class="form-grid-2">
                <div class="form-group">
                    <label class="form-label" for="name">Full Name *</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-user input-icon"></i>
                        <input type="text" id="name" name="name" class="form-control"
                               placeholder="Your full name" required
                               value="<?= htmlspecialchars($_POST['name'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label" for="phone">Phone Number</label>
                    <div class="input-icon-wrap">
                        <i class="fas fa-phone input-icon"></i>
                        <input type="tel" id="phone" name="phone" class="form-control"
                               placeholder="+1 (555) 000-0000"
                               value="<?= htmlspecialchars($_POST['phone'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email Address *</label>
                <div class="input-icon-wrap">
                    <i class="fas fa-envelope input-icon"></i>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="your@email.com" required
                           value="<?= htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8') ?>">
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password * <small style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--text-light);">(min. 8 characters)</small></label>
                <div class="input-icon-wrap" style="position:relative;">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Create a strong password" required style="padding-right:3rem;"
                           oninput="checkStrength(this.value)">
                    <button type="button" onclick="togglePassword('password','eyeIcon1')"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                        <i class="fas fa-eye" id="eyeIcon1"></i>
                    </button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                <div class="strength-text" id="strengthText">Enter a password to check strength</div>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm">Confirm Password *</label>
                <div class="input-icon-wrap" style="position:relative;">
                    <i class="fas fa-lock input-icon"></i>
                    <input type="password" id="confirm" name="confirm" class="form-control"
                           placeholder="Repeat your password" required style="padding-right:3rem;">
                    <button type="button" onclick="togglePassword('confirm','eyeIcon2')"
                            style="position:absolute;right:1rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-light);">
                        <i class="fas fa-eye" id="eyeIcon2"></i>
                    </button>
                </div>
            </div>

            <div style="margin-bottom:1.5rem;">
                <label style="display:flex;align-items:flex-start;gap:.7rem;cursor:pointer;">
                    <input type="checkbox" name="terms" required style="accent-color:var(--gold);width:16px;height:16px;margin-top:.15rem;flex-shrink:0;">
                    <span style="font-size:.85rem;color:var(--text-mid);">I agree to the <a href="#" style="color:var(--green-mid);font-weight:600;">Terms of Service</a> and <a href="#" style="color:var(--green-mid);font-weight:600;">Privacy Policy</a>. I consent to receiving wellness communications.</span>
                </label>
            </div>

            <button type="submit" class="btn btn-green btn-full" style="padding:1rem;font-size:.95rem;">
                <i class="fas fa-leaf"></i> Create My Account
            </button>
        </form>

        <div class="form-divider"><span>or sign up with</span></div>
        <div style="display:flex;gap:.8rem;margin-bottom:1.5rem;">
            <button class="btn" style="flex:1;justify-content:center;background:var(--cream);color:var(--text-dark);border:1.5px solid var(--cream-dark);padding:.7rem;">
                <img src="https://www.google.com/favicon.ico" style="width:18px;height:18px;" alt="Google"> Google
            </button>
            <button class="btn" style="flex:1;justify-content:center;background:#1877f2;color:#fff;padding:.7rem;">
                <i class="fab fa-facebook-f"></i> Facebook
            </button>
        </div>
        <?php endif; ?>

        <div class="form-footer">
            Already have an account? <a href="login.php">Sign in</a>
        </div>
        <div style="text-align:center;margin-top:1rem;">
            <a href="index.php" style="font-size:.82rem;color:var(--text-light);">← Back to Website</a>
        </div>
    </div>
</div>

<script src="<?= SITE_URL ?>/assets/js/main.js"></script>
<script>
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

function checkStrength(value) {
    var fill = document.getElementById('strengthFill');
    var text = document.getElementById('strengthText');
    var score = 0;
    if (value.length >= 8)  score++;
    if (/[A-Z]/.test(value)) score++;
    if (/[0-9]/.test(value)) score++;
    if (/[^A-Za-z0-9]/.test(value)) score++;

    var colors  = ['#e74c3c','#e67e22','#f1c40f','#2ecc71'];
    var labels  = ['Weak','Fair','Good','Strong'];
    var widths  = ['25%','50%','75%','100%'];

    if (value.length === 0) {
        fill.style.width = '0';
        text.textContent = 'Enter a password to check strength';
        return;
    }
    var idx = Math.min(score - 1, 3);
    if (idx < 0) idx = 0;
    fill.style.width      = widths[idx];
    fill.style.background = colors[idx];
    text.textContent      = 'Strength: ' + labels[idx];
    text.style.color      = colors[idx];
}
</script>
</body>
</html>
