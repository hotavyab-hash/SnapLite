<?php
// includes/header.php
require_once __DIR__ . '/auth.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SnapLite</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-gradient" href="index.php"><i class="bi bi-camera2 me-2"></i>SnapLite</a>
        <button class="navbar-expand btn btn-dark d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <li class="nav-item"><a class="nav-link" href="index.php"><i class="bi bi-house-door-fill fs-5"></i></a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=chat"><i class="bi bi-chat-dots-fill fs-5"></i></a></li>
                    <li class="nav-item position-relative">
                        <a class="nav-link" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-bell-fill fs-5"></i>
                            <span class="position-absolute top-1 start-75 translate-middle badge rounded-pill bg-danger d-none" id="noti-badge">0</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end p-2" id="noti-list" style="width: 280px; max-height: 350px; overflow-y: auto;">
                            <li><span class="dropdown-item text-muted text-center small">No new notifications</span></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=profile&id=<?php echo $_SESSION['user_id']; ?>"><i class="bi bi-person-circle fs-5"></i></a></li>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <li class="nav-item"><a class="nav-link text-warning" href="admin/index.php"><i class="bi bi-shield-lock-fill fs-5"></i></a></li>
                    <?php endif; ?>
                    <li class="nav-item"><a class="nav-link btn btn-sm btn-outline-danger ms-2 px-3 text-white" href="index.php?page=login&logout=1">Logout</a></li>
                <?php else: ?>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=login">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php?page=register">Register</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>
<div class="container my-4">