<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['faculty', 'admin']);

$page_title = 'Manage Issues';
$active_page = 'faculty-dashboard';
$db = cn_db();
$user = cn_current_user();
$error = '';

if (!$db) {
    cn_flash_set('error', 'Database connection is unavailable. Import database/schema.sql first.');
    cn_redirect('faculty/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $issueId = (int) ($_POST['issue_id'] ?? 0);
    $status = trim((string) ($_POST['status'] ?? 'Open'));
    $resolutionNote = trim((string) ($_POST['resolution_note'] ?? ''));

    if ($issueId <= 0) {
        $error = 'Invalid issue reference.';
    } elseif (!in_array($status, ['Open', 'In Progress', 'Resolved'], true)) {
        $error = 'Invalid issue status selected.';
    } else {
        try {
            $statement = $db->prepare('UPDATE issues SET status = ?, resolution_note = ?, handled_by = ? WHERE id = ?');
            $statement->bind_param('ssii', $status, $resolutionNote, $user['id'], $issueId);
            $statement->execute();

            cn_flash_set('success', 'Issue updated successfully.');
            cn_redirect('faculty/manage_issues.php');
        } catch (Throwable $exception) {
            $error = $exception->getMessage();
        }
    }
}

$issues = [];
if ($db) {
    $result = $db->query('SELECT i.id, i.subject, i.category, i.status, i.resolution_note, i.created_at, u.full_name AS student_name FROM issues i LEFT JOIN users u ON u.id = i.student_id ORDER BY i.created_at DESC');
    while ($row = $result->fetch_assoc()) {
        $issues[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Manage Student Issues</h1>
    <p class="subheading">Update issue status and add a resolution note to demonstrate server-side record updates.</p>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo cn_e($error); ?></div>
    <?php endif; ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Student</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($issues as $issue): ?>
                    <tr>
                        <td>
                            <strong><?php echo cn_e($issue['subject']); ?></strong><br>
                            <span class="muted"><?php echo cn_e(cn_format_datetime($issue['created_at'])); ?></span>
                        </td>
                        <td><?php echo cn_e($issue['student_name'] ?? 'Unknown'); ?></td>
                        <td><?php echo cn_e($issue['category']); ?></td>
                        <td><span class="status-pill <?php echo cn_e(cn_status_class($issue['status'])); ?>"><?php echo cn_e($issue['status']); ?></span></td>
                        <td>
                            <form method="post" class="form-grid" style="gap: 10px; min-width: 260px;">
                                <input type="hidden" name="issue_id" value="<?php echo (int) $issue['id']; ?>">
                                <select name="status">
                                    <?php foreach (['Open', 'In Progress', 'Resolved'] as $option): ?>
                                        <option value="<?php echo cn_e($option); ?>" <?php echo $issue['status'] === $option ? 'selected' : ''; ?>><?php echo cn_e($option); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <textarea name="resolution_note" placeholder="Resolution note"><?php echo cn_e($issue['resolution_note'] ?? ''); ?></textarea>
                                <button type="submit">Update</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
