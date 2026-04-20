<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['faculty', 'admin']);

$page_title = 'Faculty Dashboard';
$active_page = 'faculty-dashboard';
$user = cn_current_user();
$db = cn_db();

$assignments = [];
$issues = [];

if ($db) {
    $assignmentResult = $db->query('SELECT a.id, a.title, a.course_code, a.due_date, a.created_at FROM assignments a ORDER BY a.created_at DESC LIMIT 5');
    while ($row = $assignmentResult->fetch_assoc()) {
        $assignments[] = $row;
    }

    $issueResult = $db->query('SELECT i.id, i.subject, i.category, i.status, i.created_at, u.full_name AS student_name FROM issues i LEFT JOIN users u ON u.id = i.student_id ORDER BY i.created_at DESC LIMIT 5');
    while ($row = $issueResult->fetch_assoc()) {
        $issues[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Faculty Dashboard</h1>
    <p class="subheading">Post assignments, review issues, and update responses from a protected faculty view.</p>
    <div class="dashboard-grid">
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value('SELECT COUNT(*) FROM assignments') ?? 0; ?></p>
            <p class="stat-label">Assignments posted</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value("SELECT COUNT(*) FROM issues WHERE status = 'Open'") ?? 0; ?></p>
            <p class="stat-label">Open issues</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value("SELECT COUNT(*) FROM issues WHERE status = 'Resolved'") ?? 0; ?></p>
            <p class="stat-label">Resolved issues</p>
        </div>
    </div>
</section>

<section class="grid-two" style="margin-top: 24px;">
    <div class="card">
        <h3>Assignment management</h3>
        <p>Create a new assignment record with optional upload support.</p>
        <a class="btn" href="<?php echo cn_e(cn_url('faculty/create_assignment.php')); ?>">Create assignment</a>
    </div>
    <div class="card">
        <h3>Issue management</h3>
        <p>Update issue status and response notes after reviewing student reports.</p>
        <a class="btn btn-secondary" href="<?php echo cn_e(cn_url('faculty/manage_issues.php')); ?>">Manage issues</a>
    </div>
</section>

<section class="panel" style="margin-top: 24px;">
    <h2 class="section-title">Recent assignments</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Due date</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($assignments as $assignment): ?>
                    <tr>
                        <td><?php echo cn_e($assignment['title']); ?></td>
                        <td><?php echo cn_e($assignment['course_code']); ?></td>
                        <td><?php echo cn_e($assignment['due_date']); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>

<section class="panel" style="margin-top: 24px;">
    <h2 class="section-title">Recent issues</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Student</th>
                    <th>Status</th>
                    <th>Created</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                    <tr>
                        <td><?php echo cn_e($issue['subject']); ?></td>
                        <td><?php echo cn_e($issue['student_name'] ?? 'Unknown'); ?></td>
                        <td><span class="status-pill <?php echo cn_e(cn_status_class($issue['status'])); ?>"><?php echo cn_e($issue['status']); ?></span></td>
                        <td><?php echo cn_e(cn_format_datetime($issue['created_at'])); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
