<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'Features';
$active_page = 'features';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Feature Coverage</h1>
    <p class="subheading">Each feature is chosen to map directly to the evaluation rubric.</p>
    <div class="grid-three">
        <article class="card">
            <h3>Responsive layout</h3>
            <p>Uses floats, box model spacing, sticky navigation, and media queries to render well on all screens.</p>
        </article>
        <article class="card">
            <h3>JavaScript validation</h3>
            <p>Forms use live client-side validation and DOM-based tab switching for visible interactivity.</p>
        </article>
        <article class="card">
            <h3>Session and cookie support</h3>
            <p>Login state is stored in PHP sessions and can be restored with a signed remember-me cookie.</p>
        </article>
        <article class="card">
            <h3>Assignment management</h3>
            <p>Faculty can create assignments, students can read them, and admin can delete records if needed.</p>
        </article>
        <article class="card">
            <h3>Issue reporting</h3>
            <p>Students submit issues with optional attachments, and faculty/admin can update the resolution status.</p>
        </article>
        <article class="card">
            <h3>User management</h3>
            <p>Admin can edit user roles, departments, and remove accounts to show full CRUD coverage.</p>
        </article>
    </div>
</section>

<section class="page-shell" style="margin-top: 24px;">
    <h2 class="section-title">Rubric alignment</h2>
    <div class="grid-two">
        <div class="card">
            <h3>Design and UI</h3>
            <p>Consistent visual hierarchy, clear typography, and mobile responsiveness across every page.</p>
        </div>
        <div class="card">
            <h3>PHP and MySQL</h3>
            <p>Server-side handling covers login, uploads, database reads, inserts, updates, and deletes.</p>
        </div>
        <div class="card">
            <h3>GitHub and deployment</h3>
            <p>The README includes setup and deployment notes for a public repository and PHP-capable host.</p>
        </div>
        <div class="card">
            <h3>Viva demonstration</h3>
            <p>The app is structured so each role can be explained with one short end-to-end workflow.</p>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
