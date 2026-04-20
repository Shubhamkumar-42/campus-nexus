<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

if (cn_is_logged_in()) {
    cn_redirect_dashboard();
}

$page_title = 'Login';
$active_page = 'login';
$error = '';
$identifier = $_COOKIE['campus_nexus_last_user'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim((string) ($_POST['identifier'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    if ($identifier === '' || $password === '') {
        $error = 'Both username/email and password are required.';
    } else {
        $user = cn_user_by_login($identifier);
        if ($user && password_verify($password, $user['password'])) {
            cn_login_user($user, $remember);

            setcookie('campus_nexus_last_user', $user['username'], [
                'expires' => time() + 60 * 60 * 24 * 30,
                'path' => APP_BASE,
                'samesite' => 'Lax',
            ]);

            cn_flash_set('success', 'Welcome back, ' . $user['full_name'] . '.');
            cn_redirect_dashboard();
        }

        $error = 'Invalid username/email or password.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="grid-two">
    <div class="page-shell">
        <h1 class="section-title">Login</h1>
        <p class="subheading">Use the seeded role accounts to demonstrate Student, Faculty, and Admin access.</p>
        <div class="card" style="background: var(--panel-soft); box-shadow: none; margin-bottom: 18px;">
            <p><strong>Student:</strong> student / student123</p>
            <p><strong>Faculty:</strong> faculty / faculty123</p>
            <p><strong>Admin:</strong> admin / admin123</p>
        </div>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?php echo cn_e($error); ?></div>
        <?php endif; ?>
        <form method="post" data-validate="login" novalidate>
            <div class="form-grid">
                <div class="form-row">
                    <label for="identifier">Username or email</label>
                    <input id="identifier" name="identifier" type="text" value="<?php echo cn_e($identifier); ?>" required placeholder="student, faculty, or admin">
                </div>
                <div class="form-row">
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" required placeholder="Enter your password">
                </div>
                <label class="form-row" style="display: flex; align-items: center; gap: 10px;">
                    <input type="checkbox" name="remember" value="1" style="width: auto;">
                    <span>Remember me on this device</span>
                </label>
                <div class="form-meta" data-form-message></div>
                <button type="submit">Sign In</button>
            </div>
        </form>
    </div>
    <aside class="page-shell">
        <h2 class="section-title">What this page demonstrates</h2>
        <ul class="small-note">
            <li>PHP login processing</li>
            <li>Password verification</li>
            <li>Session creation</li>
            <li>Optional signed cookie persistence</li>
            <li>Role-based redirection</li>
        </ul>
    </aside>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
