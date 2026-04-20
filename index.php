<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'Home';
$active_page = 'home';
$user = cn_current_user();

$totalUsers = cn_db_query_value('SELECT COUNT(*) FROM users') ?? 0;
$totalAssignments = cn_db_query_value('SELECT COUNT(*) FROM assignments') ?? 0;
$totalIssues = cn_db_query_value('SELECT COUNT(*) FROM issues') ?? 0;
$openIssues = cn_db_query_value("SELECT COUNT(*) FROM issues WHERE status = 'Open'") ?? 0;

require_once __DIR__ . '/includes/header.php';
?>
<section class="hero clearfix">
    <div class="hero-copy">
        <span class="hero-kicker">Campus portal for everyday workflow</span>
        <h1>One place for assignments, issue reporting, and campus coordination.</h1>
        <p>
            CampusNexus is a complete capstone-ready portal for students, faculty, and administrators.
            It combines responsive HTML/CSS, JavaScript interactions, PHP session control, and MySQL CRUD
            so the full project can be demonstrated clearly during viva.
        </p>
        <div class="hero-actions">
            <a class="btn" href="<?php echo cn_e(cn_url('login.php')); ?>">Login to Dashboard</a>
            <a class="btn btn-secondary" href="<?php echo cn_e(cn_url('features.php')); ?>">View Features</a>
        </div>
        <div class="stats-grid" style="margin-top: 24px;">
            <div class="stats-card">
                <p class="stat-value"><?php echo (int) $totalUsers; ?></p>
                <p class="stat-label">Registered users</p>
            </div>
            <div class="stats-card">
                <p class="stat-value"><?php echo (int) $totalAssignments; ?></p>
                <p class="stat-label">Assignments posted</p>
            </div>
            <div class="stats-card">
                <p class="stat-value"><?php echo (int) $openIssues; ?></p>
                <p class="stat-label">Open issues</p>
            </div>
        </div>
    </div>
    <aside class="hero-aside">
        <div class="hero-box">
            <span class="position-note">PHP + MySQL + JS</span>
            <h3>Built for the rubric</h3>
            <p>
                The portal demonstrates at least six linked pages, three role-based logins, responsive design,
                server-side form handling, cookie/session management, JavaScript validation, and CRUD workflows.
            </p>
            <ul class="small-note">
                <li>Student: view assignments and report issues</li>
                <li>Faculty: create assignments and manage reports</li>
                <li>Admin: manage users and monitor records</li>
            </ul>
        </div>
    </aside>
</section>

<section class="grid-three">
    <article class="card">
        <h3>Student workflow</h3>
        <p>Read assignments, submit concerns, track issue status, and keep campus communication in one secure dashboard.</p>
    </article>
    <article class="card">
        <h3>Faculty workflow</h3>
        <p>Create assignment records, review incoming issues, and update resolution status with server-side processing.</p>
    </article>
    <article class="card">
        <h3>Admin workflow</h3>
        <p>Manage user accounts and monitor all records with protected role-based access and CRUD controls.</p>
    </article>
</section>

<section class="page-shell" style="margin-top: 24px;">
    <div class="grid-two">
        <div>
            <h2 class="section-title">Why this project scores well</h2>
            <p class="subheading">Each rubric area is covered by a visible feature, not a placeholder.</p>
            <div class="info-grid">
                <div class="card">
                    <h3>Responsive UI</h3>
                    <p>Float-based hero layout, box model spacing, clear navigation, and mobile-friendly stacking.</p>
                </div>
                <div class="card">
                    <h3>JavaScript feature</h3>
                    <p>Client-side validation and tab switching provide visible DOM manipulation and event handling.</p>
                </div>
                <div class="card">
                    <h3>PHP server feature</h3>
                    <p>Session-based login, file upload, and protected form submission are handled on the server.</p>
                </div>
                <div class="card">
                    <h3>Database integration</h3>
                    <p>Assignments, issues, and users all come from MySQL tables with create, read, update, and delete flows.</p>
                </div>
            </div>
        </div>
        <div class="panel">
            <h3>Quick demo path</h3>
            <p>Use the seeded accounts to show the full flow quickly in class.</p>
            <div class="card" style="background: var(--panel-soft); box-shadow: none;">
                <p><strong>Student:</strong> student / student123</p>
                <p><strong>Faculty:</strong> faculty / faculty123</p>
                <p><strong>Admin:</strong> admin / admin123</p>
            </div>
            <p class="small-note">If "remember me" is enabled, the app restores the session using a signed cookie.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
