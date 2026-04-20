<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['faculty', 'admin']);

$page_title = 'Create Assignment';
$active_page = 'faculty-dashboard';
$user = cn_current_user();
$db = cn_db();

$title = '';
$courseCode = 'WT404';
$description = '';
$dueDate = '';
$error = '';

if (!$db) {
    cn_flash_set('error', 'Database connection is unavailable. Import database/schema.sql first.');
    cn_redirect('faculty/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim((string) ($_POST['title'] ?? ''));
    $courseCode = trim((string) ($_POST['course_code'] ?? 'WT404'));
    $description = trim((string) ($_POST['description'] ?? ''));
    $dueDate = trim((string) ($_POST['due_date'] ?? ''));

    try {
        if ($title === '' || $courseCode === '' || $description === '' || $dueDate === '') {
            throw new RuntimeException('Please complete all required fields.');
        }

        $attachmentPath = cn_store_upload($_FILES['attachment'] ?? [], ['pdf', 'png', 'jpg', 'jpeg', 'doc', 'docx'], 'assignment');

        $statement = $db->prepare('INSERT INTO assignments (title, course_code, description, file_path, due_date, faculty_id) VALUES (?, ?, ?, ?, ?, ?)');
        $statement->bind_param('sssssi', $title, $courseCode, $description, $attachmentPath, $dueDate, $user['id']);
        $statement->execute();

        cn_flash_set('success', 'Assignment created successfully.');
        cn_redirect('faculty/dashboard.php');
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="grid-two">
    <div class="page-shell">
        <h1 class="section-title">Create Assignment</h1>
        <p class="subheading">Faculty can save assignment records to MySQL and upload supporting files.</p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?php echo cn_e($error); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" data-validate="assignment" novalidate>
            <div class="form-grid">
                <div class="form-row">
                    <label for="title">Assignment title</label>
                    <input id="title" name="title" type="text" value="<?php echo cn_e($title); ?>" required placeholder="Enter assignment title">
                </div>
                <div class="form-row">
                    <label for="course_code">Course code</label>
                    <input id="course_code" name="course_code" type="text" value="<?php echo cn_e($courseCode); ?>" required placeholder="WT404">
                </div>
                <div class="form-row">
                    <label for="due_date">Due date</label>
                    <input id="due_date" name="due_date" type="date" value="<?php echo cn_e($dueDate); ?>" required>
                </div>
                <div class="form-row">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required data-counter="assignment-description" maxlength="700" placeholder="Describe what students should do"><?php echo cn_e($description); ?></textarea>
                    <div class="form-meta">Characters: <span data-counter-output="assignment-description"></span></div>
                </div>
                <div class="form-row">
                    <label for="attachment">Attachment</label>
                    <input id="attachment" name="attachment" type="file" data-max-size-mb="5">
                    <div class="form-meta">Optional PDF, image, or document file up to 5 MB.</div>
                </div>
                <div class="form-meta" data-form-message></div>
                <button type="submit">Save Assignment</button>
            </div>
        </form>
    </div>
    <aside class="page-shell">
        <h2 class="section-title">Why this matters</h2>
        <div class="card" style="background: var(--panel-soft); box-shadow: none;">
            <p>This page shows Create in CRUD.</p>
            <p>The assignment list on student pages shows Read.</p>
            <p>Admin pages can delete records to complete the CRUD cycle.</p>
        </div>
    </aside>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
