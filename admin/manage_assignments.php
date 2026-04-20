<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['admin']);

$page_title = 'Manage Assignments';
$active_page = 'admin-dashboard';
$db = cn_db();
$error = '';

if (!$db) {
    cn_flash_set('error', 'Database connection is unavailable. Import database/schema.sql first.');
    cn_redirect('admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $assignmentId = (int) ($_POST['assignment_id'] ?? 0);

    try {
        if ($assignmentId <= 0) {
            throw new RuntimeException('Invalid assignment reference.');
        }

        $statement = $db->prepare('DELETE FROM assignments WHERE id = ?');
        $statement->bind_param('i', $assignmentId);
        $statement->execute();

        cn_flash_set('success', 'Assignment deleted successfully.');
        cn_redirect('admin/manage_assignments.php');
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$assignments = [];
if ($db) {
    $result = $db->query('SELECT a.id, a.title, a.course_code, a.due_date, a.created_at, u.full_name AS faculty_name FROM assignments a LEFT JOIN users u ON u.id = a.faculty_id ORDER BY a.created_at DESC');
    while ($row = $result->fetch_assoc()) {
        $assignments[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Manage Assignments</h1>
    <p class="subheading">Delete assignment records when you want to demonstrate the delete part of CRUD.</p>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo cn_e($error); ?></div>
    <?php endif; ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Faculty</th>
                    <th>Due date</th>
                    <th>Action</th>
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
                            <form method="post" onsubmit="return confirm('Delete this assignment?');">
                                <input type="hidden" name="assignment_id" value="<?php echo (int) $assignment['id']; ?>">
                                <button class="btn btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
