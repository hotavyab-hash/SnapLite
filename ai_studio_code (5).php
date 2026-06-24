<?php
// pages/register.php
require_once __DIR__ . '/../includes/auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow border-0 mt-4">
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <h2 class="fw-bold text-dark">Create Account</h2>
                    <p class="text-muted">Join our minimalist network</p>
                </div>
                <div id="register-alert" class="alert d-none" role="alert"></div>
                <form id="register-form">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Choose a username" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-control" placeholder="name@example.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Create robust password" required>
                    </div>
                    <button type="submit" class="btn btn-dark w-100 py-2">Sign Up</button>
                </form>
                <div class="text-center mt-4">
                    <p class="mb-0 text-muted">Already have an account? <a href="index.php?page=login" class="text-dark fw-bold text-decoration-none">Log In</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>