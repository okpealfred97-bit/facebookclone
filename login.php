<?php
require_once 'auth.php';
if (is_logged_in()) redirect('index.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Facebook Clone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background-color: #f0f2f5; }
        .login-container { margin-top: 100px; }
        .fb-logo { color: #0866ff; font-size: 4rem; font-weight: bold; }
        .card { border: none; box-shadow: 0 2px 4px rgba(0, 0, 0, .1), 0 8px 16px rgba(0, 0, 0, .1); }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h1 class="fb-logo">facebook</h1>
                <h2 class="fw-normal">Connect with friends and the world around you on Facebook.</h2>
            </div>
            <div class="col-md-5 offset-md-1">
                <div class="card p-4">
                    <?php if($error): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <?php if($success): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                    <?php endif; ?>
                    <form action="login.php" method="POST">
                        <div class="mb-3">
                            <input type="text" name="email_username" class="form-control form-control-lg" placeholder="Email or username" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="Password" required>
                        </div>
                        <button type="submit" name="login" class="btn btn-primary btn-lg w-100 fw-bold mb-3">Log In</button>
                        <div class="text-center mb-3">
                            <a href="#" class="text-decoration-none">Forgotten password?</a>
                        </div>
                        <hr>
                        <div class="text-center">
                            <button type="button" class="btn btn-success btn-lg fw-bold" data-bs-toggle="modal" data-bs-target="#registerModal">Create new account</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Register Modal -->
    <div class="modal fade" id="registerModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Sign Up</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="login.php" method="POST">
                        <div class="row mb-3">
                            <div class="col">
                                <input type="text" name="first_name" class="form-control" placeholder="First name" required>
                            </div>
                            <div class="col">
                                <input type="text" name="last_name" class="form-control" placeholder="Last name" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <input type="text" name="username" class="form-control" placeholder="Username" required>
                        </div>
                        <div class="mb-3">
                            <input type="email" name="email" class="form-control" placeholder="Email address" required>
                        </div>
                        <div class="mb-3">
                            <input type="password" name="password" class="form-control" placeholder="New password" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Birthday</label>
                            <input type="date" name="birthday" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small text-muted">Gender</label>
                            <div class="d-flex gap-3">
                                <div class="form-check border p-2 rounded flex-fill">
                                    <input class="form-check-input ms-1" type="radio" name="gender" value="female" id="female" required>
                                    <label class="form-check-label ms-4" for="female">Female</label>
                                </div>
                                <div class="form-check border p-2 rounded flex-fill">
                                    <input class="form-check-input ms-1" type="radio" name="gender" value="male" id="male">
                                    <label class="form-check-label ms-4" for="male">Male</label>
                                </div>
                                <div class="form-check border p-2 rounded flex-fill">
                                    <input class="form-check-input ms-1" type="radio" name="gender" value="other" id="other">
                                    <label class="form-check-label ms-4" for="other">Other</label>
                                </div>
                            </div>
                        </div>
                        <div class="text-center">
                            <button type="submit" name="register" class="btn btn-success btn-lg fw-bold px-5">Sign Up</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
