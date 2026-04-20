<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/bootstrap.php';

cn_logout_user();
cn_flash_set('success', 'You have been logged out successfully.');
cn_redirect('index.php');
