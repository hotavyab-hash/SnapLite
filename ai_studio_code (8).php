<?php
// pages/settings.php
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../config/database.php';

$current_user_id = $_SESSION['user_id'];
$alert = '';
$alert_class = '';

// Retrieve current data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$current_user_id]);
$user = $stmt->fetch();

// Profile Updates Execution
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['csrf_token'])) {
        $alert = 'CSRF validation mismatch.';
        $alert_class = 'alert-danger';
    } else {
        $bio = sanitize($_POST['bio']);
        $new_pass = $_POST['new_password'];
        
        $pdo->beginTransaction();
        try {
            // Bio text updates
            $stmt = $pdo->prepare("UPDATE users SET bio = ? WHERE id = ?");
            $stmt->execute([$bio, $current_user_id]);

            // Optional Password updates
            if (!empty($new_pass)) {
                $hash = password_hash($new_pass, PASSWORD_BCRYPT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                $stmt->execute([$hash, $current_user_id]);
            }

            // Optional Picture upload
            if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
                $file = $_FILES['profile_pic'];
                $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
                $max_size = 2 * 1024 * 1024; // 2MB limit

                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);

                $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];

                if (!in_array($ext, $allowed_extensions) || !in_array($mime, $allowed_mimes)) {
                    throw new Exception("Invalid file extension or structure check. Only JPEG, PNG, or WEBP allowed.");
                }

                if ($file['size'] > $max_size) {
                    throw new Exception("The selected image exceeds the allowed file limit (2MB).");
                }

                $new_filename = uniqid('profile_') . '.' . $ext;
                $upload_path = __DIR__ . '/../uploads/profile/' . $new_filename;

                if (move_uploaded_file($file['tmp_name'], $upload_path)) {
                    $stmt = $pdo->prepare("UPDATE users SET profile_pic = ? WHERE id = ?");
                    $stmt->execute([$new_filename, $current_user_id]);
                    $_SESSION['profile_pic'] = $new_filename;
                } else {
                    throw new Exception("Storage destination cannot execute transfer processes.");
                }
            }

            $pdo->commit();
            $alert = 'Your modifications have been updated successfully.';
            $alert_class = 'alert-success';
            
            // Refresh variables
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$current_user_id]);
            $user = $stmt->fetch();

        } catch (Exception $e) {
            $pdo->rollBack();
            $alert = $e->getMessage();
            $alert_class = 'alert-danger';
        }
    }
}

require_once __DIR__ . '/../includes/header.php';
?>
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <h4 class="fw-bold mb-0">System Preferences</h4>
            </div>
            <div class="card-body p-4">
                <?php if ($alert): ?>
                    <div class="alert <?php echo $alert_class; ?> alert-dismissible fade show" role="alert">
                        <?php echo htmlspecialchars($alert); ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <form action="index.php?page=settings" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    
                    <div class="text-center mb-4">
                        <img src="uploads/profile/<?php echo htmlspecialchars($user['profile_pic']); ?>" class="rounded-circle border border-dark mb-3" width="100" height="100" style="object-fit:cover;" alt="profile">
                        <div class="mx-auto" style="max-width:300px;">
                            <input type="file" name="profile_pic" class="form-control form-control-sm">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                        <div class="form-text">Usernames cannot be changed on the platform.</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Biography</label>
                        <textarea name="bio" class="form-control" rows="3"><?php echo htmlspecialchars($user['bio'] ?? ''); ?></textarea>
                    </div>

                    <div class="mb-4 border-top pt-3">
                        <label class="form-label text-danger fw-bold">Update Passcode</label>
                        <input type="password" name="new_password" class="form-control" placeholder="Leave empty to keep current password">
                    </div>

                    <button type="submit" class="btn btn-dark w-100 py-2">Save Profile Changes</button>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>