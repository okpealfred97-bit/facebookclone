<?php
require_once 'templates/header.php';

$username = isset($_GET['username']) ? sanitize($_GET['username']) : $current_user['username'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
$stmt->execute([$username]);
$profile_user = $stmt->fetch();

if (!$profile_user) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>User not found.</div></div>";
    require_once 'templates/footer.php';
    exit();
}

$is_own_profile = ($profile_user['id'] == $current_user['id']);
?>

<div class="col-12">
    <!-- Profile Header -->
    <div class="card shadow-sm border-0 mb-4 overflow-hidden">
        <div class="cover-photo position-relative" style="height: 350px; background: #ddd;">
            <img src="uploads/covers/<?php echo $profile_user['cover_pic']; ?>" class="w-100 h-100 object-fit-cover">
            <?php if($is_own_profile): ?>
                <button class="btn btn-light position-absolute bottom-0 end-0 m-3 fw-bold"><i class="fas fa-camera me-2"></i> Edit Cover Photo</button>
            <?php endif; ?>
        </div>
        <div class="profile-info-container px-4 pb-3">
            <div class="d-flex align-items-end" style="margin-top: -100px;">
                <div class="position-relative">
                    <img src="uploads/profiles/<?php echo $profile_user['profile_pic']; ?>" class="rounded-circle border border-4 border-white" width="170" height="170">
                    <?php if($is_own_profile): ?>
                        <button class="btn btn-light rounded-circle position-absolute bottom-0 end-0 mb-2 me-2 shadow-sm"><i class="fas fa-camera"></i></button>
                    <?php endif; ?>
                </div>
                <div class="ms-3 mb-3 flex-grow-1">
                    <h1 class="fw-bold mb-0"><?php echo $profile_user['first_name'] . ' ' . $profile_user['last_name']; ?></h1>
                    <p class="text-muted fw-bold">500 friends</p>
                </div>
                <div class="mb-3 d-flex gap-2">
                    <?php if($is_own_profile): ?>
                        <button class="btn btn-primary fw-bold"><i class="fas fa-plus me-2"></i> Add to Story</button>
                        <button class="btn btn-light fw-bold"><i class="fas fa-pen me-2"></i> Edit Profile</button>
                    <?php else: ?>
                        <button class="btn btn-primary fw-bold"><i class="fas fa-user-plus me-2"></i> Add Friend</button>
                        <button class="btn btn-light fw-bold"><i class="fab fa-facebook-messenger me-2"></i> Message</button>
                    <?php endif; ?>
                </div>
            </div>
            <hr>
            <ul class="nav nav-pills profile-nav">
                <li class="nav-item"><a href="#" class="nav-link active fw-bold">Posts</a></li>
                <li class="nav-item"><a href="#" class="nav-link fw-bold text-muted">About</a></li>
                <li class="nav-item"><a href="#" class="nav-link fw-bold text-muted">Friends</a></li>
                <li class="nav-item"><a href="#" class="nav-link fw-bold text-muted">Photos</a></li>
                <li class="nav-item"><a href="#" class="nav-link fw-bold text-muted">Videos</a></li>
                <li class="nav-item"><a href="#" class="nav-link fw-bold text-muted">More</a></li>
            </ul>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Intro -->
        <div class="col-md-5">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Intro</h5>
                    <?php if($profile_user['bio']): ?>
                        <p class="text-center"><?php echo $profile_user['bio']; ?></p>
                    <?php endif; ?>
                    <div class="list-group list-group-flush">
                        <?php if($profile_user['work']): ?>
                            <div class="py-2"><i class="fas fa-briefcase text-muted me-2"></i> Works at <strong><?php echo $profile_user['work']; ?></strong></div>
                        <?php endif; ?>
                        <?php if($profile_user['education']): ?>
                            <div class="py-2"><i class="fas fa-graduation-cap text-muted me-2"></i> Studied at <strong><?php echo $profile_user['education']; ?></strong></div>
                        <?php endif; ?>
                        <?php if($profile_user['current_city']): ?>
                            <div class="py-2"><i class="fas fa-home text-muted me-2"></i> Lives in <strong><?php echo $profile_user['current_city']; ?></strong></div>
                        <?php endif; ?>
                        <div class="py-2"><i class="fas fa-clock text-muted me-2"></i> Joined <?php echo date('F Y', strtotime($profile_user['created_at'])); ?></div>
                    </div>
                    <?php if($is_own_profile): ?>
                        <button class="btn btn-light w-100 fw-bold mt-3">Edit Details</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right Column: Posts -->
        <div class="col-md-7">
            <?php if($is_own_profile): ?>
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <div class="d-flex mb-3">
                            <img src="uploads/profiles/<?php echo $current_user['profile_pic']; ?>" class="rounded-circle me-2" width="40" height="40">
                            <button class="btn btn-light rounded-pill flex-grow-1 text-start text-muted px-3" data-bs-toggle="modal" data-bs-target="#createPostModal">
                                What's on your mind?
                            </button>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Profile Posts -->
            <div id="profile-posts">
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <p class="text-center text-muted py-4">No posts to show</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>
