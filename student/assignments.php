<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['student']);

$page_title = 'Assignments';
$active_page = 'student-dashboard';
$db = cn_db();
$assignments = [];

if ($db) {
    $result = $db->query('SELECT a.id, a.title, a.course_code, a.description, a.file_path, a.due_date, a.created_at, u.full_name AS faculty_name FROM assignments a LEFT JOIN users u ON u.id = a.faculty_id ORDER BY a.created_at DESC');
    while ($row = $result->fetch_assoc()) {
        $assignments[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Assignment List</h1>
    <p class="subheading">Students can read this list to review what faculty posted in the database.</p>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Course</th>
                    <th>Faculty</th>
                    <th>Due date</th>
                    <th>Attachment</th>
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
                                <a class="btn btn-secondary" href="<?php echo cn_e(cn_url($assignment['file_path'])); ?>" target="_blank" rel="noopener">Download</a>
                            <?php else: ?>
                                <span class="muted">Not uploaded</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
