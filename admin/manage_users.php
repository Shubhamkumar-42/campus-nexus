<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['admin']);

$page_title = 'Manage Users';
$active_page = 'admin-dashboard';
$db = cn_db();
$currentUser = cn_current_user();
$error = '';

if (!$db) {
    cn_flash_set('error', 'Database connection is unavailable. Import database/schema.sql first.');
    cn_redirect('admin/dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? '');
    $userId = (int) ($_POST['user_id'] ?? 0);

    try {
        if ($userId <= 0) {
            throw new RuntimeException('Invalid user selection.');
        }

        if ($action === 'delete') {
            if ($userId === (int) $currentUser['id']) {
                throw new RuntimeException('You cannot delete your own admin account.');
            }

            $statement = $db->prepare('DELETE FROM users WHERE id = ?');
            $statement->bind_param('i', $userId);
            $statement->execute();

            cn_flash_set('success', 'User deleted successfully.');
            cn_redirect('admin/manage_users.php');
        }

        $fullName = trim((string) ($_POST['full_name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $role = trim((string) ($_POST['role'] ?? 'student'));
        $department = trim((string) ($_POST['department'] ?? ''));

        if ($userId === (int) $currentUser['id']) {
            $role = 'admin';
        }

        if (!in_array($role, ['student', 'faculty', 'admin'], true)) {
            throw new RuntimeException('Invalid role selected.');
        }

        if ($fullName === '' || $email === '' || $role === '') {
            throw new RuntimeException('All user fields are required.');
        }

        $statement = $db->prepare('UPDATE users SET full_name = ?, email = ?, role = ?, department = ? WHERE id = ?');
        $statement->bind_param('ssssi', $fullName, $email, $role, $department, $userId);
        $statement->execute();

        cn_flash_set('success', 'User updated successfully.');
        cn_redirect('admin/manage_users.php');
    } catch (Throwable $exception) {
        $error = $exception->getMessage();
    }
}

$users = [];
if ($db) {
    $result = $db->query('SELECT id, full_name, username, email, role, department, created_at FROM users ORDER BY created_at DESC');
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Manage Users</h1>
    <p class="subheading">Update roles, departments, and remove accounts when necessary.</p>
    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?php echo cn_e($error); ?></div>
    <?php endif; ?>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $userRow): ?>
                    <tr>
                        <td colspan="5">
                            <form method="post" class="grid-three" style="align-items: end;">
                                <input type="hidden" name="user_id" value="<?php echo (int) $userRow['id']; ?>">
                                <div class="form-row">
                                    <label>Name</label>
                                    <input type="text" name="full_name" value="<?php echo cn_e($userRow['full_name']); ?>" required>
                                </div>
                                <div class="form-row">
                                    <label>Email</label>
                                    <input type="email" name="email" value="<?php echo cn_e($userRow['email']); ?>" required>
                                </div>
                                <div class="form-row">
                                    <label>Department</label>
                                    <input type="text" name="department" value="<?php echo cn_e($userRow['department']); ?>">
                                </div>
                                <div class="form-row">
                                    <label>Role</label>
                                    <select name="role" required>
                                        <?php foreach (['student', 'faculty', 'admin'] as $option): ?>
                                            <option value="<?php echo cn_e($option); ?>" <?php echo $userRow['role'] === $option ? 'selected' : ''; ?>><?php echo cn_e($option); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="form-row">
                                    <label>Username</label>
                                    <input type="text" value="<?php echo cn_e($userRow['username']); ?>" disabled>
                                </div>
                                <div class="form-row" style="display: flex; gap: 10px; flex-wrap: wrap;">
                                    <button type="submit" name="action" value="update">Update</button>
                                    <?php if ((int) $userRow['id'] !== (int) $currentUser['id']): ?>
                                        <button class="btn btn-danger" type="submit" name="action" value="delete" onclick="return confirm('Delete this user?');">Delete</button>
                                    <?php else: ?>
                                        <span class="small-note">Current admin account</span>
                                    <?php endif; ?>
                                </div>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
