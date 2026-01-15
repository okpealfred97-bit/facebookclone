<?php
require_once __DIR__ . '/../includes/functions.php';
if (!is_logged_in()) redirect('login.php');
$current_user = get_user_data($_SESSION['user_id'], $pdo);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' | ' : ''; ?>Facebook Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top py-1">
        <div class="container-fluid px-4">
            <a class="navbar-brand" href="index.php">
                <i class="fab fa-facebook text-primary fs-1"></i>
            </a>
            
            <div class="d-flex flex-grow-1 justify-content-center d-none d-md-flex">
                <div class="search-box position-relative w-50">
                    <i class="fas fa-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                    <input type="text" class="form-control rounded-pill bg-light border-0 ps-5" placeholder="Search Facebook">
                </div>
            </div>

            <div class="navbar-nav ms-auto align-items-center">
                <a href="profile.php?username=<?php echo $current_user['username']; ?>" class="nav-link d-flex align-items-center me-3">
                    <img src="uploads/profiles/<?php echo $current_user['profile_pic']; ?>" class="rounded-circle me-2" width="35" height="35" alt="Profile">
                    <span class="fw-bold d-none d-lg-inline"><?php echo $current_user['first_name']; ?></span>
                </a>
                <div class="nav-item dropdown">
                    <a class="nav-link bg-light rounded-circle p-2 me-2" href="#" id="notifDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3" style="width: 300px;">
                        <h6 class="dropdown-header fw-bold text-dark fs-5">Notifications</h6>
                        <div id="notifications-list">
                            <p class="text-center text-muted py-3">No new notifications</p>
                        </div>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a class="nav-link bg-light rounded-circle p-2 me-2" href="#" id="msgDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fab fa-facebook-messenger"></i>
                    </a>
                    <div class="dropdown-menu dropdown-menu-end shadow border-0 p-3" style="width: 300px;">
                        <h6 class="dropdown-header fw-bold text-dark fs-5">Messages</h6>
                        <div id="messages-list">
                            <p class="text-center text-muted py-3">No new messages</p>
                        </div>
                    </div>
                </div>
                <div class="nav-item dropdown">
                    <a class="nav-link bg-light rounded-circle p-2" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown">
                        <i class="fas fa-caret-down"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                        <li><a class="dropdown-item py-2" href="settings.php"><i class="fas fa-cog me-2"></i> Settings & Privacy</a></li>
                        <li><a class="dropdown-item py-2" href="admin/index.php"><i class="fas fa-user-shield me-2"></i> Admin Panel</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item py-2" href="auth.php?logout=1"><i class="fas fa-sign-out-alt me-2"></i> Log Out</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>
    <div class="container-fluid py-3">
        <div class="row">
