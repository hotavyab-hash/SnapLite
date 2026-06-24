<?php
// pages/profile.php
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$profile_id = isset($_GET['id']) ? intval($_GET['id']) : $_SESSION['user_id'];
$current_user_id = $_SESSION['user_id'];

// Get User Profile Data
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$profile_id]);
$profile = $stmt->fetch();

if (!$profile) {
    echo "<div class='alert alert-danger'>User profile not found.</div>";
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}

// Friendship Logic Checks
$stmt = $pdo->prepare("
    SELECT * FROM friends 
    WHERE (user_id = ? AND friend_id = ?) 
       OR (user_id = ? AND friend_id = ?)
");
$stmt->execute([$current_user_id, $profile_id, $profile_id, $current_user_id]);
$friendship = $stmt->fetch();

$friend_status = 'none';
$initiator_id = null;
if ($friendship) {
    $friend_status = $friendship['status'];
    $initiator_id = $friendship['user_id'];
}

// Post Retrieval
$post_stmt = $pdo->prepare("SELECT * FROM posts WHERE user_id = ? ORDER BY created_at DESC");
$post_stmt->execute([$profile_id]);
$user_posts = $post_stmt->fetchAll();
?>

<div class="card border-0 shadow-sm p-4 mb-4">
    <div class="row align-items-center">
        <div class="col-md-3 text-center mb-3 mb-md-0">
            <img src="uploads/profile/<?php echo htmlspecialchars($profile['profile_pic']); ?>" class="rounded-circle border border-2 border-dark" width="130" height="130" style="object-fit: cover;" alt="profile">
        </div>
        <div class="col-md-9 text-center text-md-start">
            <div class="d-md-flex align-items-center mb-2">
                <h3 class="fw-bold mb-0 me-3"><?php echo htmlspecialchars($profile['username']); ?></h3>
                
                <div class="mt-2 mt-md-0">
                    <?php if ($profile_id === $current_user_id): ?>
                        <a href="index.php?page=settings" class="btn btn-sm btn-outline-dark px-3"><i class="bi bi-gear-fill me-1"></i> Edit Settings</a>
                    <?php else: ?>
                        <!-- Friend Button Handling -->
                        <div class="d-inline-block">
                            <?php if ($friend_status === 'none'): ?>
                                <button class="btn btn-sm btn-dark friend-btn px-3" data-id="<?php echo $profile_id; ?>" data-action="request"><i class="bi bi-person-plus-fill me-1"></i> Add Friend</button>
                            <?php elseif ($friend_status === 'pending' && $initiator_id === $current_user_id): ?>
                                <button class="btn btn-sm btn-secondary disabled px-3">Pending Request</button>
                            <?php elseif ($friend_status === 'pending' && $initiator_id !== $current_user_id): ?>
                                <button class="btn btn-sm btn-success friend-btn px-3 me-2" data-id="<?php echo $profile_id; ?>" data-action="accept">Accept</button>
                                <button class="btn btn-sm btn-danger friend-btn px-3" data-id="<?php echo $profile_id; ?>" data-action="reject">Ignore</button>
                            <?php elseif ($friend_status === 'accepted'): ?>
                                <button class="btn btn-sm btn-outline-danger friend-btn px-3" data-id="<?php echo $profile_id; ?>" data-action="remove"><i class="bi bi-person-x-fill me-1"></i> Remove Friend</button>
                                <a href="index.php?page=chat&friend_id=<?php echo $profile_id; ?>" class="btn btn-sm btn-dark px-3 ms-2"><i class="bi bi-chat-fill me-1"></i> Chat</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <p class="text-muted mb-3"><?php echo htmlspecialchars($profile['email']); ?></p>
            <p class="mb-0"><?php echo nl2br(htmlspecialchars($profile['bio'] ?? 'This user has no biography updated yet.')); ?></p>
        </div>
    </div>
</div>

<h4 class="fw-bold text-dark mb-3">Posts (<?php echo count($user_posts); ?>)</h4>
<div class="row row-cols-1 row-cols-md-3 g-4">
    <?php foreach ($user_posts as $post): ?>
        <div class="col">
            <div class="card border-0 shadow-sm h-100">
                <img src="uploads/posts/<?php echo htmlspecialchars($post['image']); ?>" class="card-img-top" style="object-fit: cover; height: 220px;" alt="Post Media">
                <div class="card-body">
                    <p class="card-text text-truncate mb-2"><?php echo htmlspecialchars($post['caption']); ?></p>
                    <small class="text-muted d-block"><?php echo date('Y-m-d', strtotime($post['created_at'])); ?></small>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>