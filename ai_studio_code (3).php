<?php
// index.php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';

$page = isset($_GET['page']) ? trim($_GET['page']) : 'home';

switch ($page) {
    case 'login':
        require_once __DIR__ . '/pages/login.php';
        break;
    case 'register':
        require_once __DIR__ . '/pages/register.php';
        break;
    case 'profile':
        require_once __DIR__ . '/pages/profile.php';
        break;
    case 'chat':
        require_once __DIR__ . '/pages/chat.php';
        break;
    case 'settings':
        require_once __DIR__ . '/pages/settings.php';
        break;
    case 'home':
    default:
        require_once __DIR__ . '/pages/home.php';
        break;
}