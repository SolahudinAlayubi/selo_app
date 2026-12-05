<?php
$login_error = isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '';
unset($_SESSION['login_error']);

$register_error = isset($_SESSION['reg_error']) ? $_SESSION['reg_error'] : '';
unset($_SESSION['reg_error']);

$register_success = isset($_SESSION['reg_success']) ? $_SESSION['reg_success'] : '';
unset($_SESSION['reg_success']);

$keep_register_active = isset($_SESSION['keep_register_active']) ? $_SESSION['keep_register_active'] : false;
unset($_SESSION['keep_register_active']);

$is_register_active = !empty($register_error) || !empty($register_success) || $keep_register_active;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our UMKM - Login & Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/auth.css">
</head>
<body class="auth-body">

    <div class="auth-container <?= $is_register_active ? 'active' : ''; ?>" id="authContainer">

        <!-- FORM REGISTER -->
        <div class="form-box register">
            <form action="<?= BASEURL; ?>/auth/registerProcess" method="POST" class="w-100">
                <h1 class="mb-3">Register</h1>
                
                <?php if (!empty($register_success)): ?>
                    <div class="alert alert-success py-1 mb-2" style="font-size: 11px;" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i> <?= $register_success; ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($register_error)): ?>
                    <div class="alert alert-danger py-1 mb-2" style="font-size: 11px;" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $register_error; ?>
                    </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="text" name="name" placeholder="Name" required>
                    <i class="bi bi-person-fill" style="left: 15px;"></i>
                </div>

                <div class="input-box">
                    <input type="tel" name="telephone" placeholder="Telephone" autocomplete="off" oninput="this.value = this.value.replace(/[^0-9]/g, '')" minlength="11" maxlength="13" required>
                    <i class="bi bi-telephone-fill" style="left: 15px;"></i>
                </div>

                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" required>
                    <i class="bi bi-envelope-at-fill" style="left: 15px;"></i>
                </div>

                <div class="input-box">
                    <input type="password" name="password" id="register-password" placeholder="Password" required>
                    <i class="bi bi-key-fill" style="left: 15px;"></i>
                    <i class="bi bi-eye-slash" id="toggle-register-password" onclick="togglePassword('register-password', this)" style="right: 15px; left: auto; cursor: pointer;"></i>
                </div>

                <button type="submit" class="btn-register-action mt-2">Register</button>
            </form>
        </div>

        <!-- FORM LOGIN (Di Kanan) -->
        <div class="form-box login">
            <form action="<?= BASEURL; ?>/auth/processLogin" method="POST" class="w-100">
                <h1 class="mb-3">Login</h1>
                
                <?php if (!empty($login_error)): ?>
                    <div class="alert alert-danger py-1 mb-2" style="font-size: 11px;" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i> <?= $login_error; ?>
                    </div>
                <?php endif; ?>

                <div class="input-box">
                    <input type="email" name="email" placeholder="Email" autocomplete="off" required>
                    <i class="bi bi-envelope-at-fill" style="left: 15px;"></i>
                </div>

                <div class="input-box">
                    <input type="password" name="password" id="login-password" placeholder="Password" required>
                    <i class="bi bi-key-fill" style="left: 15px;"></i>
                    <i class="bi bi-eye-slash" id="toggle-login-password" onclick="togglePassword('login-password', this)" style="right: 15px; left: auto; cursor: pointer;"></i>
                </div>

                <div class="text-end mb-2">
                    <a href="#" class="text-decoration-none text-muted" style="font-size: 12px;" data-bs-toggle="modal" data-bs-target="#forgotPasswordModal">Forgot Password</a>
                </div>

                <button type="submit" class="btn-primary-custom mb-2">Login</button>

                <div class="text-center mb-2 text-muted" style="font-size: 12px;">Atau</div>

                <button type="button" id="google-login-btn" class="btn w-100 rounded-3 border bg-white text-dark d-flex align-items-center justify-content-center gap-2 shadow-sm py-2" style="border-radius: 10px !important;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 48 48">
                        <path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/>
                        <path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/>
                        <path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/>
                        <path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.46-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/>
                    </svg>
                    <span style="font-size: 13px; font-weight: 500;">Login dengan Google</span>
                </button>
            </form>
        </div>

        <!-- PANEL GESER (TOGGLE BOX) -->
        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <div class="logo-brand">SELO</div>
                <h1>Hello, Welcome!</h1>
                <p>Don't have an account?</p>
                <button id="showRegister" type="button">Register</button>
            </div>
            <div class="toggle-panel toggle-right">
                <div class="logo-brand">SELO</div>
                <h1>Welcome Back!</h1>
                <p>Already have an account?</p>
                <button id="showLogin" type="button">Login</button>
            </div>
        </div>
    </div>

    <!-- Modal Forgot Password -->
    <div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="forgotPasswordLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4 p-4">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="forgotPasswordLabel">Reset Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="<?= BASEURL; ?>/auth/forgotPassword" method="POST">
                    <div class="modal-body py-3">
                        <p class="text-muted" style="font-size: 14px;">Masukkan alamat email akun Anda. Kami akan mengirimkan instruksi untuk mengatur ulang password Anda.</p>
                        <div class="input-box">
                            <input type="email" class="form-control bg-light" name="email" placeholder="Masukkan Email Anda" autocomplete="off" required style="padding-left: 15px !important;">
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0">
                        <button type="submit" class="btn btn-primary w-100 rounded-3 py-2">Kirim Instruksi Reset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const BASEURL = '<?= BASEURL; ?>';
    </script>
    <script type="module" src="<?= BASEURL; ?>/js/firebase-auth.js"></script>
    <!-- Custom JS Auth Terpisah -->
    <script src="<?= BASEURL; ?>/js/auth.js"></script>
</body>
</html>