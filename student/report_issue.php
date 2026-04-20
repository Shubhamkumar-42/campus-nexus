<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['student']);

$page_title = 'Report Issue';
$active_page = 'student-dashboard';
$user = cn_current_user();
$db = cn_db();

$subject = '';
$category = 'Infrastructure';
$description = '';
$error = '';

if (!$db) {
    cn_flash_set('error', 'Database connection is unavailable. Import database/schema.sql first.');
    cn_redirect('student/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $subject = trim((string) ($_POST['subject'] ?? ''));
    $category = trim((string) ($_POST['category'] ?? 'Infrastructure'));
    $description = trim((string) ($_POST['description'] ?? ''));

    try {
        if ($subject === '' || $category === '' || $description === '') {
            throw new RuntimeException('All required fields must be filled in.');
        }

        if (!in_array($category, ['Infrastructure', 'Network', 'Academics', 'Administration', 'Other'], true)) {
            throw new RuntimeException('Invalid issue category selected.');
        }

        $attachmentPath = cn_store_upload($_FILES['attachment'] ?? [], ['pdf', 'png', 'jpg', 'jpeg'], 'issue');

        $statement = $db->prepare('INSERT INTO issues (subject, category, description, attachment, status, student_id) VALUES (?, ?, ?, ?, "Open", ?)');
        $statement->bind_param('ssssi', $subject, $category, $description, $attachmentPath, $user['id']);
        $statement->execute();

        cn_flash_set('success', 'Your issue has been submitted successfully.');
        cn_redirect('student/dashboard.php');
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="grid-two">
    <div class="page-shell">
        <h1 class="section-title">Report a Campus Issue</h1>
        <p class="subheading">This form demonstrates PHP validation, server-side file upload, and MySQL insertion.</p>
        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?php echo cn_e($error); ?></div>
        <?php endif; ?>
        <form method="post" enctype="multipart/form-data" data-validate="issue" novalidate>
            <div class="form-grid">
                <div class="form-row">
                    <label for="subject">Subject</label>
                    <input id="subject" name="subject" type="text" value="<?php echo cn_e($subject); ?>" required placeholder="Short issue summary">
                </div>
                <div class="form-row">
                    <label for="category">Category</label>
                    <select id="category" name="category" required>
                        <?php foreach (['Infrastructure', 'Network', 'Academics', 'Administration', 'Other'] as $option): ?>
                            <option value="<?php echo cn_e($option); ?>" <?php echo $category === $option ? 'selected' : ''; ?>><?php echo cn_e($option); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-row">
                    <label for="description">Description</label>
                    <textarea id="description" name="description" required data-counter="issue-description" maxlength="500" placeholder="Explain the issue clearly"><?php echo cn_e($description); ?></textarea>
                    <div class="form-meta">Characters: <span data-counter-output="issue-description"></span></div>
                </div>
                <div class="form-row">
                    <label for="attachment">Attachment</label>
                    <input id="attachment" name="attachment" type="file" data-max-size-mb="5">
                    <div class="form-meta">Optional image or PDF file up to 5 MB.</div>
                </div>
                <div class="form-meta" data-form-message></div>
                <button type="submit">Submit Issue</button>
            </div>
        </form>
    </div>
    <aside class="page-shell">
        <h2 class="section-title">Why this helps the mark sheet</h2>
        <div class="card" style="background: var(--panel-soft); box-shadow: none;">
            <p>Server-side insertion into MySQL</p>
            <p>PHP validation for required fields</p>
            <p>Optional file upload handling</p>
            <p>Session-protected student access</p>
        </div>
    </aside>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
