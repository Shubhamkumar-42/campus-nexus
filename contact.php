<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

$page_title = 'Contact';
$active_page = 'contact';

$fullName = $_COOKIE['campus_nexus_contact_name'] ?? '';
$email = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $message = trim((string) ($_POST['message'] ?? ''));

    if ($fullName === '' || $email === '' || $message === '') {
        cn_flash_set('error', 'All contact fields are required.');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        cn_flash_set('error', 'Please enter a valid email address.');
    } else {
        setcookie('campus_nexus_contact_name', $fullName, [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => APP_BASE,
            'samesite' => 'Lax',
        ]);

        cn_flash_set('success', 'Thanks for reaching out. Your message was received for the demo build.');
        cn_redirect('contact.php');
    }
}

require_once __DIR__ . '/includes/header.php';
?>
<section class="page-shell">
    <h1 class="section-title">Contact CampusNexus</h1>
    <div class="grid-two">
        <div class="card">
            <h3>Project contact</h3>
            <p>Email: support@campusnexus.test</p>
            <p>Use this page to demonstrate server-side form handling and validation.</p>
            <p class="small-note">The form stores your name in a cookie so the field can be prefilled on the next visit.</p>
        </div>
        <div class="card">
            <form method="post" data-validate="contact" novalidate>
                <div class="form-grid">
                    <div class="form-row">
                        <label for="full_name">Full name</label>
                        <input id="full_name" name="full_name" type="text" value="<?php echo cn_e($fullName); ?>" required placeholder="Your name">
                    </div>
                    <div class="form-row">
                        <label for="email">Email address</label>
                        <input id="email" name="email" type="email" value="<?php echo cn_e($email); ?>" required placeholder="name@example.com">
                    </div>
                    <div class="form-row">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" required placeholder="Write your message here"><?php echo cn_e($message); ?></textarea>
                    </div>
                    <div class="form-meta" data-form-message></div>
                    <button type="submit">Send Message</button>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
