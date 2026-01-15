<?php
$page_title = "Home";
require_once 'templates/header.php';
?>

<!-- Left Sidebar -->
<div class="col-md-3 d-none d-md-block">
    <div class="list-group list-group-flush shadow-sm rounded">
        <a href="profile.php?username=<?php echo $current_user['username']; ?>" class="list-group-item list-group-item-action border-0 py-3">
            <img src="uploads/profiles/<?php echo $current_user['profile_pic']; ?>" class="rounded-circle me-2" width="30" height="30">
            <span class="fw-bold"><?php echo $current_user['first_name'] . ' ' . $current_user['last_name']; ?></span>
        </a>
        <a href="friends.php" class="list-group-item list-group-item-action border-0 py-3">
            <i class="fas fa-user-friends text-primary me-2"></i> Friends
        </a>
        <a href="groups.php" class="list-group-item list-group-item-action border-0 py-3">
            <i class="fas fa-users text-primary me-2"></i> Groups
        </a>
        <a href="pages.php" class="list-group-item list-group-item-action border-0 py-3">
            <i class="fas fa-flag text-warning me-2"></i> Pages
        </a>
        <a href="saved.php" class="list-group-item list-group-item-action border-0 py-3">
            <i class="fas fa-bookmark text-purple me-2"></i> Saved
        </a>
        <a href="ads.php" class="list-group-item list-group-item-action border-0 py-3">
            <i class="fas fa-ad text-success me-2"></i> Ads Manager
        </a>
    </div>
</div>

<!-- Main Feed -->
<div class="col-md-6">
    <!-- Create Post -->
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="d-flex mb-3">
                <img src="uploads/profiles/<?php echo $current_user['profile_pic']; ?>" class="rounded-circle me-2" width="40" height="40">
                <button class="btn btn-light rounded-pill flex-grow-1 text-start text-muted px-3" data-bs-toggle="modal" data-bs-target="#createPostModal">
                    What's on your mind, <?php echo $current_user['first_name']; ?>?
                </button>
            </div>
            <hr>
            <div class="d-flex justify-content-around">
                <button class="btn btn-light flex-grow-1 text-muted"><i class="fas fa-video text-danger me-2"></i> Live Video</button>
                <button class="btn btn-light flex-grow-1 text-muted"><i class="fas fa-images text-success me-2"></i> Photo/video</button>
                <button class="btn btn-light flex-grow-1 text-muted"><i class="fas fa-smile text-warning me-2"></i> Feeling/activity</button>
            </div>
        </div>
    </div>

    <!-- Posts List -->
    <div id="news-feed">
        <!-- Posts will be loaded here via AJAX or PHP loop -->
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <div class="d-flex">
                        <img src="uploads/profiles/default_profile.png" class="rounded-circle me-2" width="40" height="40">
                        <div>
                            <h6 class="mb-0 fw-bold">John Doe</h6>
                            <small class="text-muted">2 hours ago · <i class="fas fa-globe-americas"></i></small>
                        </div>
                    </div>
                    <button class="btn btn-light rounded-circle"><i class="fas fa-ellipsis-h"></i></button>
                </div>
                <p>Welcome to the new Facebook Clone! This is a sample post to show how the feed looks.</p>
                <img src="https://via.placeholder.com/600x400" class="img-fluid rounded mb-3" alt="Post image">
                <div class="d-flex justify-content-between text-muted mb-2">
                    <span><i class="fas fa-thumbs-up text-primary"></i> 15</span>
                    <span>8 comments · 2 shares</span>
                </div>
                <hr>
                <div class="d-flex justify-content-around mb-2">
                    <button class="btn btn-light flex-grow-1"><i class="far fa-thumbs-up me-2"></i> Like</button>
                    <button class="btn btn-light flex-grow-1"><i class="far fa-comment me-2"></i> Comment</button>
                    <button class="btn btn-light flex-grow-1"><i class="far fa-share-square me-2"></i> Share</button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Right Sidebar -->
<div class="col-md-3 d-none d-md-block">
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="mb-0 fw-bold text-muted">Sponsored</h6>
        </div>
        <div class="card-body pt-0">
            <div class="d-flex align-items-center mb-3">
                <img src="https://via.placeholder.com/100" class="rounded me-3" width="80">
                <div>
                    <h6 class="mb-1 small fw-bold">Learn PHP Development</h6>
                    <small class="text-muted">example.com</small>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card shadow-sm">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold text-muted">Contacts</h6>
            <div>
                <i class="fas fa-video me-3 text-muted"></i>
                <i class="fas fa-search me-3 text-muted"></i>
                <i class="fas fa-ellipsis-h text-muted"></i>
            </div>
        </div>
        <div class="card-body pt-0">
            <div class="list-group list-group-flush">
                <!-- Sample Contact -->
                <a href="#" class="list-group-item list-group-item-action border-0 px-0 py-2 d-flex align-items-center">
                    <div class="position-relative me-2">
                        <img src="uploads/profiles/default_profile.png" class="rounded-circle" width="35" height="35">
                        <span class="position-absolute bottom-0 end-0 p-1 bg-success border border-light rounded-circle"></span>
                    </div>
                    <span class="fw-bold small">Jane Smith</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Create Post Modal -->
<div class="modal fade" id="createPostModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold mx-auto">Create post</h5>
                <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex align-items-center mb-3">
                    <img src="uploads/profiles/<?php echo $current_user['profile_pic']; ?>" class="rounded-circle me-2" width="45" height="45">
                    <div>
                        <h6 class="mb-0 fw-bold"><?php echo $current_user['first_name'] . ' ' . $current_user['last_name']; ?></h6>
                        <select class="form-select form-select-sm bg-light border-0 py-0" style="width: auto;">
                            <option value="public">Public</option>
                            <option value="friends">Friends</option>
                            <option value="private">Only me</option>
                        </select>
                    </div>
                </div>
                <form action="ajax/create_post.php" method="POST" enctype="multipart/form-data">
                    <textarea name="content" class="form-control border-0 fs-4 mb-3" rows="3" placeholder="What's on your mind, <?php echo $current_user['first_name']; ?>?" style="resize: none;"></textarea>
                    <div class="border rounded p-3 mb-3 d-flex justify-content-between align-items-center">
                        <span class="fw-bold">Add to your post</span>
                        <div class="d-flex gap-3">
                            <label for="post-image" class="mb-0 cursor-pointer"><i class="fas fa-images text-success fs-4"></i></label>
                            <input type="file" id="post-image" name="image" class="d-none">
                            <i class="fas fa-user-tag text-primary fs-4"></i>
                            <i class="fas fa-smile text-warning fs-4"></i>
                            <i class="fas fa-map-marker-alt text-danger fs-4"></i>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-bold">Post</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>
