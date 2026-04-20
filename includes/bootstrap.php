<?php

declare(strict_types=1);

if (!defined('CAMPUS_NEXUS_BOOTSTRAPPED')) {
    define('CAMPUS_NEXUS_BOOTSTRAPPED', true);

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    date_default_timezone_set('Asia/Kolkata');

    define('APP_NAME', 'CampusNexus');
    define('APP_BASE', '');
    define('APP_SECRET', 'change-this-campusnexus-secret');
    define('APP_UPLOAD_DIR', __DIR__ . '/../uploads');
    define('APP_ALLOWED_EXTENSIONS', ['pdf', 'png', 'jpg', 'jpeg', 'doc', 'docx']);

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    require_once __DIR__ . '/../config/db.php';

    $GLOBALS['cn_db'] = null;
    try {
        $GLOBALS['cn_db'] = cn_create_connection();
    } catch (Throwable $exception) {
        $GLOBALS['cn_db'] = null;
    }

    function cn_db(): ?mysqli
    {
        return $GLOBALS['cn_db'] ?? null;
    }

    function cn_e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    function cn_format_datetime(?string $value): string
    {
        if (!$value) {
            return 'N/A';
        }

        return date('d M Y, h:i A', strtotime($value));
    }

    function cn_status_class(string $status): string
    {
        return match ($status) {
            'Resolved' => 'status-resolved',
            'In Progress' => 'status-progress',
            default => 'status-open',
        };
    }

    function cn_url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        $base = APP_BASE === '' ? '' : APP_BASE . '/';
        
        return '/' . ltrim($base . $path, '/');
    }

    function cn_asset(string $path): string
    {
        return cn_url($path);
    }

    function cn_dashboard_path(string $role): string
    {
        return match ($role) {
            'faculty' => 'faculty/dashboard.php',
            'admin' => 'admin/dashboard.php',
            default => 'student/dashboard.php',
        };
    }

    function cn_flash_set(string $type, string $message): void
    {
        $_SESSION['flash'] = ['type' => $type, 'message' => $message];
    }

    function cn_flash_get(): ?array
    {
        if (empty($_SESSION['flash'])) {
            return null;
        }

        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);

        return $flash;
    }

    function cn_render_flash(): string
    {
        $flash = cn_flash_get();
        if (!$flash) {
            return '';
        }

        return '<div class="alert alert-' . cn_e($flash['type']) . '">' . cn_e($flash['message']) . '</div>';
    }

    function cn_redirect(string $path): never
    {
        header('Location: ' . cn_url($path));
        exit;
    }

    function cn_db_query_value(string $sql): ?int
    {
        $db = cn_db();
        if (!$db) {
            return null;
        }

        try {
            $result = $db->query($sql);
            if (!$result) {
                return null;
            }

            $row = $result->fetch_row();

            return $row ? (int) $row[0] : 0;
        } catch (Throwable $exception) {
            return null;
        }
    }

    function cn_user_by_id(int $userId): ?array
    {
        $db = cn_db();
        if (!$db) {
            return null;
        }

        $statement = $db->prepare('SELECT id, full_name, username, email, role, department, created_at FROM users WHERE id = ? LIMIT 1');
        $statement->bind_param('i', $userId);
        $statement->execute();
        $result = $statement->get_result();

        return $result->fetch_assoc() ?: null;
    }

    function cn_user_by_login(string $identifier): ?array
    {
        $db = cn_db();
        if (!$db) {
            return null;
        }

        $statement = $db->prepare('SELECT id, full_name, username, email, password, role, department, created_at FROM users WHERE username = ? OR email = ? LIMIT 1');
        $statement->bind_param('ss', $identifier, $identifier);
        $statement->execute();
        $result = $statement->get_result();

        return $result->fetch_assoc() ?: null;
    }

    function cn_sign_payload(string $payload): string
    {
        return hash_hmac('sha256', $payload, APP_SECRET);
    }

    function cn_store_auth_cookie(array $user): void
    {
        $payload = json_encode([
            'id' => (int) $user['id'],
            'username' => $user['username'],
            'role' => $user['role'],
            'full_name' => $user['full_name'],
        ], JSON_UNESCAPED_SLASHES);

        $cookieValue = base64_encode($payload) . '.' . cn_sign_payload($payload);

        setcookie('campus_nexus_auth', $cookieValue, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => APP_BASE,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        $_COOKIE['campus_nexus_auth'] = $cookieValue;
    }

    function cn_clear_auth_cookie(): void
    {
        setcookie('campus_nexus_auth', '', [
            'expires' => time() - 3600,
            'path' => APP_BASE,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        unset($_COOKIE['campus_nexus_auth']);
    }

    function cn_restore_session_from_cookie(): void
    {
        if (!empty($_SESSION['user_id']) || empty($_COOKIE['campus_nexus_auth'])) {
            return;
        }

        $cookie = (string) $_COOKIE['campus_nexus_auth'];
        $parts = explode('.', $cookie, 2);
        if (count($parts) !== 2) {
            return;
        }

        $payload = base64_decode($parts[0], true);
        if ($payload === false || !hash_equals(cn_sign_payload($payload), $parts[1])) {
            return;
        }

        $data = json_decode($payload, true);
        if (!is_array($data) || empty($data['id'])) {
            return;
        }

        $user = cn_user_by_id((int) $data['id']);
        if (!$user) {
            return;
        }

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_department'] = $user['department'];
    }

    function cn_current_user(): ?array
    {
        cn_restore_session_from_cookie();

        if (empty($_SESSION['user_id'])) {
            return null;
        }

        return [
            'id' => (int) $_SESSION['user_id'],
            'full_name' => (string) ($_SESSION['user_name'] ?? ''),
            'username' => (string) ($_SESSION['username'] ?? ''),
            'role' => (string) ($_SESSION['user_role'] ?? 'student'),
            'department' => (string) ($_SESSION['user_department'] ?? ''),
        ];
    }

    function cn_is_logged_in(): bool
    {
        return cn_current_user() !== null;
    }

    function cn_login_user(array $user, bool $remember = false): void
    {
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int) $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_department'] = $user['department'] ?? '';

        if ($remember) {
            cn_store_auth_cookie($user);
        } else {
            cn_clear_auth_cookie();
        }
    }

    function cn_logout_user(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
        }

        session_destroy();
        cn_clear_auth_cookie();

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    function cn_require_login(): void
    {
        if (!cn_is_logged_in()) {
            cn_flash_set('error', 'Please log in to continue.');
            cn_redirect('login.php');
        }
    }

    function cn_require_role(array $roles): void
    {
        cn_require_login();
        $user = cn_current_user();

        if (!$user || !in_array($user['role'], $roles, true)) {
            cn_flash_set('error', 'You do not have permission to open that page.');
            cn_redirect(cn_dashboard_path($user['role'] ?? 'student'));
        }
    }

    function cn_store_upload(array $file, array $allowedExtensions = APP_ALLOWED_EXTENSIONS, string $prefix = 'file'): ?string
    {
        if (empty($file['name']) || (int) $file['error'] === UPLOAD_ERR_NO_FILE) {
            return null;
        }

        if ((int) $file['error'] !== UPLOAD_ERR_OK) {
            throw new RuntimeException('File upload failed.');
        }

        $extension = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if (!in_array($extension, $allowedExtensions, true)) {
            throw new RuntimeException('Only ' . implode(', ', $allowedExtensions) . ' files are allowed.');
        }

        if (!is_dir(APP_UPLOAD_DIR) && !mkdir(APP_UPLOAD_DIR, 0775, true) && !is_dir(APP_UPLOAD_DIR)) {
            throw new RuntimeException('Unable to prepare the upload directory.');
        }

        $safePrefix = preg_replace('/[^a-z0-9]+/i', '_', $prefix) ?: 'file';
        $fileName = $safePrefix . '_' . date('Ymd_His') . '_' . bin2hex(random_bytes(4)) . '.' . $extension;
        $targetPath = APP_UPLOAD_DIR . '/' . $fileName;

        if (!move_uploaded_file((string) $file['tmp_name'], $targetPath)) {
            throw new RuntimeException('Failed to save the uploaded file.');
        }

        return 'uploads/' . $fileName;
    }

    function cn_dashboard_url(?string $role = null): string
    {
        $role ??= (string) ($_SESSION['user_role'] ?? 'student');

        return cn_url(cn_dashboard_path($role));
    }

    function cn_redirect_dashboard(): void
    {
        cn_redirect(cn_dashboard_path((string) ($_SESSION['user_role'] ?? 'student')));
    }
}
