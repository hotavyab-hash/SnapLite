<?php
// pages/home.php
require_once __DIR__ . '/../includes/auth.php';
check_auth();
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/header.php';

$current_user_id = $_SESSION['user_id'];

// Fetch Friends to show feed and stories
$stmt = $pdo->prepare("SELECT friend_id FROM friends WHERE user_id = ? AND status = 'accepted' UNION SELECT user_id FROM friends WHERE friend_id = ? AND status = 'accepted'");
$stmt->execute([$current_user_id, $current_user_id]);
$friend_ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
$friend_ids[] = $current_user_id; // Include self

$placeholders = implode(',', array_fill(0, count($friend_ids), '?'));

// Fetch Stories (Under 24 Hours)
$stories_stmt = $pdo->prepare("
    SELECT s.*, u.username, u.profile_pic 
    FROM stories s 
    JOIN users u ON s.user_id = u.id 
    WHERE s.user_id IN ($placeholders) AND s.created_at >= NOW() - INTERVAL 1 DAY 
    ORDER BY s.created_at DESC
");
$stories_stmt->execute($friend_ids);
$stories = $stories_stmt->fetchAll();

// Fetch Feed Posts
$feed_stmt = $pdo->prepare("
    SELECT p.*, u.username, u.profile_pic, 
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id) as likes_count,
    (SELECT COUNT(*) FROM likes WHERE post_id = p.id AND user_id = ?) as has_liked
    FROM posts p 
    JOIN users u ON p.user_id = u.id 
    WHERE p.user_id IN ($placeholders) 
    ORDER BY p.created_at DESC
");
// prepend $current_user_id for has_liked parameter
$feed_stmt->execute(array_merge([$current_user_id], $friend_ids));
$posts = $feed_stmt->fetchAll();
?>

<div class="row">
    <!-- Left Column: Story Carousel and Main Feed -->
    <div class="col-lg-8">
        <!-- Stories Section -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body d-flex gap-3 overflow-auto align-items-center py-3">
                <div class="text-center flex-shrink-0" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#storyModal">
                    <div class="position-relative d-inline-block">
                        <img src="uploads/profile/<?php echo htmlspecialchars($_SESSION['profile_pic']); ?>" class="rounded-circle border border-primary p-1" width="60" height="60" alt="profile">
                        <span class="position-absolute bottom-0 end-0 bg-primary text-white rounded-circle p-1 d-flex align-items-center justify-content-center" style="width: 20px; height: 20px; font-size: 12px;">+</span>
                    </div>
                    <div class="small text-muted mt-1">My Story</div>
                </div>

                <?php foreach ($stories as $story): ?>
                    <div class="text-center flex-shrink-0" data-bs-toggle="modal" data-bs-target="#viewStoryModal-<?php echo $story['id']; ?>" style="cursor: pointer;">
                        <img src="uploads/profile/<?php echo htmlspecialchars($story['profile_pic']); ?>" class="rounded-circle border border-warning p-1" width="60" height="60" alt="profile">
                        <div class="small text-truncate" style="max-width: 65px;"><?php echo htmlspecialchars($story['username']); ?></div>
                    </div>

                    <!-- Story Viewing Modal -->
                    <div class="modal fade" id="viewStoryModal-<?php echo $story['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content bg-dark border-0 text-white">
                                <div class="modal-header border-0">
                                    <h6 class="modal-title d-flex align-items-center">
                                        <img src="uploads/profile/<?php echo htmlspecialchars($story['profile_pic']); ?>" class="rounded-circle me-2" width="30" height="30" alt="">
                                        <?php echo htmlspecialchars($story['username']); ?>
                                    </h6>
                                    <button type="button" class="btn-close btn-close-white" data-bs-toggle="modal"></button>
                                </div>
                                <div class="modal-body p-0 text-center bg-black">
                                    <img src="uploads/stories/<?php echo htmlspecialchars($story['image']); ?>" class="img-fluid w-100" style="max-height: 500px; object-fit: contain;" alt="story">
                                </div>
                                <div class="modal-footer border-0 justify-content-center">
                                    <small class="text-muted"><?php echo date('h:i A', strtotime($story['created_at'])); ?></small>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Post Creation Form -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <form id="post-form" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <div class="mb-3">
                        <textarea class="form-control border-0 bg-light" name="caption" rows="2" placeholder="Share something new..."></textarea>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <label class="btn btn-sm btn-light border m-0" style="cursor:pointer">
                            <i class="bi bi-image text-success me-1"></i> Add Photo
                            <input type="file" name="post_img" accept="image/*" class="d-none" required id="post-img-input">
                        </label>
                        <span id="file-chosen" class="small text-muted text-truncate me-2" style="max-width:150px;">No file chosen</span>
                        <button type="submit" class="btn btn-sm btn-dark px-4">Publish</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Feed List -->
        <div id="posts-container">
            <?php if (empty($posts)): ?>
                <div class="card border-0 shadow-sm text-center py-5">
                    <i class="bi bi-camera2 display-1 text-muted"></i>
                    <h5 class="mt-3 text-secondary">Your feed is blank. Follow users to begin.</h5>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <div class="card border-0 shadow-sm mb-4 post-card" data-post-id="<?php echo $post['id']; ?>">
                        <div class="card-header bg-white border-0 d-flex align-items-center justify-content-between py-3">
                            <div class="d-flex align-items-center">
                                <img src="uploads/profile/<?php echo htmlspecialchars($post['profile_pic']); ?>" class="rounded-circle me-2" width="40" height="40" alt="profile">
                                <div>
                                    <a class="text-decoration-none text-dark fw-bold" href="index.php?page=profile&id=<?php echo $post['user_id']; ?>">
                                        <?php echo htmlspecialchars($post['username']); ?>
                                    </a>
                                    <div class="text-muted small"><?php echo date('M d, Y h:i A', strtotime($post['created_at'])); ?></div>
                                </div>
                            </div>
                            <div class="dropdown">
                                <button class="btn btn-link text-muted p-0" type="button" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li><button class="dropdown-item report-post-btn" data-id="<?php echo $post['id']; ?>"><i class="bi bi-flag me-2"></i>Report</button></li>
                                </ul>
                            </div>
                        </div>
                        <img src="uploads/posts/<?php echo htmlspecialchars($post['image']); ?>" class="img-fluid w-100" style="object-fit: cover; max-height: 500px;" alt="Post Media">
                        <div class="card-body">
                            <div class="d-flex gap-3 mb-3">
                                <button class="btn btn-link text-decoration-none text-dark p-0 like-btn" data-id="<?php echo $post['id']; ?>">
                                    <i class="bi <?php echo $post['has_liked'] ? 'bi-heart-fill text-danger' : 'bi-heart'; ?> fs-4"></i>
                                    <span class="likes-count ms-1"><?php echo $post['likes_count']; ?></span>
                                </button>
                                <span class="text-muted"><i class="bi bi-chat fs-4 me-1"></i> <span class="comments-count"></span></span>
                            </div>
                            <p class="card-text">
                                <span class="fw-bold me-2"><?php echo htmlspecialchars($post['username']); ?></span>
                                <?php echo htmlspecialchars($post['caption']); ?>
                            </p>
                            
                            <!-- Comments Area -->
                            <div class="comments-wrapper mt-3 border-top pt-3">
                                <div class="comments-list" style="max-height: 200px; overflow-y: auto;"></div>
                                <form class="comment-form mt-2 d-flex">
                                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                    <input type="text" name="comment" class="form-control form-control-sm me-2" placeholder="Add comment..." required autocomplete="off">
                                    <button type="submit" class="btn btn-sm btn-dark">Send</button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Right Column: User Search & Recommendations -->
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h5 class="fw-bold text-dark mb-3">Find People</h5>
                <div class="input-group mb-3">
                    <input type="text" id="user-search-input" class="form-control" placeholder="Search by username..." aria-label="Search user">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                </div>
                <div id="search-results" class="list-group list-group-flush"></div>
            </div>
        </div>
    </div>
</div>

<!-- Upload Story Modal -->
<div class="modal fade" id="storyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="story-form" enctype="multipart/form-data">
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                <div class="modal-header">
                    <h5 class="modal-title">Publish a Story</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="text-muted small">Choose an image. Your story stays active for exactly 24 hours.</p>
                    <input type="file" name="story_img" class="form-control" accept="image/*" required>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Post Story</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>