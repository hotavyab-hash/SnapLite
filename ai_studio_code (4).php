<?php
// pages/login.php
require_once __DIR__ . '/../includes/auth.php';

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header("Location: index.php?page=login");
    exit;
}

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0 mt-5">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Welcome Back</h2>
                    <p class="text-muted">Log in to continue sharing moments</p>
                </div>
                <div id="login-alert" class="alert alert-danger d-none" role="alert"></div>
                <form id="login-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Username or Email</label>
                        <input type="text" name="identity" class="form-control" placeholder="Enter username or email" required autocomplete="username">
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Password" required autocomplete="current-password">
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">Sign In</button>
                </form>
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted">Don't have an account? <a href="index.php?page=register" class="text-dark fw-bold text-decoration-none">Sign Up</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>