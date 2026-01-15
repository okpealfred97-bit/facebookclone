<?php
$page_title = "Settings";
require_once 'templates/header.php';

$success_msg = '';
if (isset($_POST['update_profile'])) {
    $first_name = sanitize($_POST['first_name']);
    $last_name = sanitize($_POST['last_name']);
    $bio = sanitize($_POST['bio']);
    
    $stmt = $pdo->prepare("UPDATE users SET first_name = ?, last_name = ?, bio = ? WHERE id = ?");
    if ($stmt->execute([$first_name, $last_name, $bio, $current_user['id']])) {
        $success_msg = "Profile updated successfully!";
        $current_user = get_user_data($current_user['id'], $pdo);
    }
}
?>

<div class="col-md-8 mx-auto">
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold">Account Settings</h5>
        </div>
        <div class="card-body">
            <?php if($success_msg): ?>
                <div class="alert alert-success"><?php echo $success_msg; ?></div>
            <?php endif; ?>
            
            <form action="settings.php" method="POST">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">First Name</label>
                        <input type="text" name="first_name" class="form-control" value="<?php echo $current_user['first_name']; ?>">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Last Name</label>
                        <input type="text" name="last_name" class="form-control" value="<?php echo $current_user['last_name']; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Bio</label>
                    <textarea name="bio" class="form-control" rows="3"><?php echo $current_user['bio']; ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input type="email" class="form-control" value="<?php echo $current_user['email']; ?>" disabled>
                    <small class="text-muted">Email cannot be changed for security reasons.</small>
                </div>
                <hr>
                <div class="d-flex justify-content-end">
                    <button type="submit" name="update_profile" class="btn btn-primary fw-bold px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm mt-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-bold text-danger">Danger Zone</h5>
        </div>
        <div class="card-body">
            <p>Once you delete your account, there is no going back. Please be certain.</p>
            <button class="btn btn-outline-danger fw-bold">Delete Account</button>
        </div>
    </div>
</div>

<?php require_once 'templates/footer.php'; ?>
