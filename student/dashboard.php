<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['student']);

$page_title = 'Student Dashboard';
$active_page = 'student-dashboard';
$user = cn_current_user();
$db = cn_db();

$assignments = [];
$issues = [];

if ($db) {
    $assignmentResult = $db->query("SELECT a.id, a.title, a.course_code, a.description, a.due_date, a.file_path, a.created_at, u.full_name AS faculty_name FROM assignments a LEFT JOIN users u ON u.id = a.faculty_id ORDER BY a.created_at DESC");
    while ($row = $assignmentResult->fetch_assoc()) {
        $assignments[] = $row;
    }

    $issueStatement = $db->prepare('SELECT i.id, i.subject, i.category, i.status, i.resolution_note, i.created_at, i.updated_at, i.attachment FROM issues i WHERE i.student_id = ? ORDER BY i.created_at DESC');
    $issueStatement->bind_param('i', $user['id']);
    $issueStatement->execute();
    $issueResult = $issueStatement->get_result();
    while ($row = $issueResult->fetch_assoc()) {
        $issues[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <div class="dashboard-grid">
        <div class="stats-card">
            <p class="stat-value"><?php echo count($assignments); ?></p>
            <p class="stat-label">Assignments available</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo count($issues); ?></p>
            <p class="stat-label">My reported issues</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value("SELECT COUNT(*) FROM issues WHERE student_id = " . (int) $user['id'] . " AND status = 'Resolved'") ?? 0; ?></p>
            <p class="stat-label">Resolved issues</p>
        </div>
    </div>
</section>

<section class="panel" style="margin-top: 24px;" data-tab-group>
    <div class="tabs">
        <button type="button" class="tab-button is-active" data-tab-target="assignments">Assignments</button>
        <button type="button" class="tab-button" data-tab-target="issues">My Issues</button>
    </div>

    <div class="tab-panel is-active" data-tab-panel="assignments">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Course</th>
                        <th>Faculty</th>
                        <th>Due date</th>
                        <th>File</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($assignments as $assignment): ?>
                        <tr>
                            <td><?php echo cn_e($assignment['title']); ?></td>
                            <td><?php echo cn_e($assignment['course_code']); ?></td>
                            <td><?php echo cn_e($assignment['faculty_name'] ?? 'CampusNexus'); ?></td>
                            <td><?php echo cn_e($assignment['due_date']); ?></td>
                            <td>
                                <?php if (!empty($assignment['file_path'])): ?>
                                    <a class="btn btn-secondary" href="<?php echo cn_e(cn_url($assignment['file_path'])); ?>" target="_blank" rel="noopener">Open</a>
                                <?php else: ?>
                                    <span class="muted">No file uploaded</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="tab-panel" data-tab-panel="issues">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($issues as $issue): ?>
                        <tr>
                            <td><?php echo cn_e($issue['subject']); ?></td>
                            <td><?php echo cn_e($issue['category']); ?></td>
                            <td><span class="status-pill <?php echo cn_e(cn_status_class($issue['status'])); ?>"><?php echo cn_e($issue['status']); ?></span></td>
                            <td><?php echo cn_e(cn_format_datetime($issue['updated_at'])); ?></td>
                            <td><?php echo cn_e($issue['resolution_note'] ?: 'Waiting for response'); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="grid-two" style="margin-top: 24px;">
    <div class="card">
        <h3>Report a new issue</h3>
        <p>Use the issue form to show PHP validation and file upload handling.</p>
        <a class="btn" href="<?php echo cn_e(cn_url('student/report_issue.php')); ?>">Open issue form</a>
    </div>
    <div class="card">
        <h3>View full assignments list</h3>
        <p>Open the dedicated assignment page to demonstrate read-only database output.</p>
        <a class="btn btn-secondary" href="<?php echo cn_e(cn_url('student/assignments.php')); ?>">View assignments</a>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
