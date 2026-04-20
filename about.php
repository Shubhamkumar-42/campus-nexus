<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'About';
$active_page = 'about';

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">About CampusNexus</h1>
    <p class="subheading">
        CampusNexus is an institutional portal designed to match the course rubric with a practical,
        easy-to-demonstrate campus workflow.
    </p>
    <div class="grid-two">
        <article class="card">
            <h3>Project purpose</h3>
            <p>
                The goal is to unify assignment sharing, issue reporting, and role-based campus management
                into a single system that can be explained clearly during viva.
            </p>
        </article>
        <article class="card">
            <h3>Information architecture</h3>
            <p>
                The site includes public pages for home, about, features, and contact, plus secure dashboards
                for students, faculty, and admin users.
            </p>
        </article>
        <article class="card">
            <h3>Technology stack</h3>
            <p>
                The implementation uses core HTML, CSS, JavaScript, PHP, and MySQL without heavy frameworks,
                which keeps every required concept visible in the code.
            </p>
        </article>
        <article class="card">
            <h3>Assessment fit</h3>
            <p>
                The application demonstrates responsiveness, dynamic UI behavior, PHP sessions, cookies,
                server-side validation, file upload, and CRUD operations.
            </p>
        </article>
    </div>
</section>

<section class="page-shell" style="margin-top: 24px;">
    <h2 class="section-title">How the three roles interact</h2>
    <div class="grid-three">
        <article class="card">
            <h3>Student</h3>
            <p>Views assignments, submits issues, and tracks status updates from faculty and admin.</p>
        </article>
        <article class="card">
            <h3>Faculty</h3>
            <p>Posts assignments, reviews issues, and updates response notes to show server-side processing.</p>
        </article>
        <article class="card">
            <h3>Admin</h3>
            <p>Manages user records and oversees the portal to demonstrate higher-level CRUD control.</p>
        </article>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
