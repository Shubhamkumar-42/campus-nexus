<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/bootstrap.php';

cn_require_role(['admin']);

$page_title = 'Admin Dashboard';
$active_page = 'admin-dashboard';
$db = cn_db();

$users = [];
if ($db) {
    $result = $db->query('SELECT id, full_name, username, email, role, department, created_at FROM users ORDER BY created_at DESC LIMIT 6');
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Admin Dashboard</h1>
    <p class="subheading">Control users, monitor records, and keep the portal stable from a protected admin view.</p>
    <div class="dashboard-grid">
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value('SELECT COUNT(*) FROM users') ?? 0; ?></p>
            <p class="stat-label">Total users</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value('SELECT COUNT(*) FROM assignments') ?? 0; ?></p>
            <p class="stat-label">Assignment records</p>
        </div>
        <div class="stats-card">
            <p class="stat-value"><?php echo cn_db_query_value('SELECT COUNT(*) FROM issues') ?? 0; ?></p>
            <p class="stat-label">Issue records</p>
        </div>
    </div>
</section>

<section class="grid-two" style="margin-top: 24px;">
    <div class="card">
        <h3>User management</h3>
        <p>Edit roles and departments or remove a user account when required.</p>
        <a class="btn" href="<?php echo cn_e(cn_url('admin/manage_users.php')); ?>">Manage users</a>
    </div>
    <div class="card">
        <h3>Assignment cleanup</h3>
        <p>Review or delete assignments if the faculty needs support with data control.</p>
        <a class="btn btn-secondary" href="<?php echo cn_e(cn_url('admin/manage_assignments.php')); ?>">Manage assignments</a>
    </div>
</section>

<section class="panel" style="margin-top: 24px;">
    <h2 class="section-title">Recent users</h2>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $userRow): ?>
                    <tr>
                        <td><?php echo cn_e($userRow['full_name']); ?></td>
                        <td><?php echo cn_e($userRow['username']); ?></td>
                        <td><?php echo cn_e($userRow['email']); ?></td>
                        <td><span class="status-pill"><?php echo cn_e($userRow['role']); ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</section>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
