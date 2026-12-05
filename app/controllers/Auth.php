<?php
class Auth extends Controller {
    
    //  login & register
    public function index() {
        if (isset($_SESSION['staff_id'])) {
            header('Location: ' . BASEURL . '/admin');
            exit;
        }

        $data['judul'] = 'Our UMKM - Login & Register';
        $this->view('auth/login', $data);
    }

    // Login Manual
    public function processLogin() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['login_error'] = "Email dan Password wajib diisi!";
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            $staff = $this->model('Staff_model')->getStaffByEmail($email);

            // Cek batasan login
            $maxAttempts = 3;
            $lockoutTime = 300; // 5 menit
            $_SESSION['login_attempts'] = $_SESSION['login_attempts'] ?? [];
            
            if (isset($_SESSION['login_attempts'][$email]) && 
                $_SESSION['login_attempts'][$email]['count'] >= $maxAttempts && 
                (time() - $_SESSION['login_attempts'][$email]['time']) < $lockoutTime) {
                $_SESSION['login_error'] = "Terlalu banyak percobaan. Tunggu 5 menit.";
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            if ($staff) {
                $passwordVerified = false;

                // 1. Cek menggunakan standard password_verify (Bcrypt / Argon2)
                if (password_verify($password, $staff['password'])) {
                    $passwordVerified = true;
                    // Rehash jika algoritma diperbarui
                    if (password_needs_rehash($staff['password'], PASSWORD_DEFAULT)) {
                        $newHash = password_hash($password, PASSWORD_DEFAULT);
                        $this->model('Staff_model')->updatePassword($staff['id_staff'], $newHash);
                    }
                } 
                // 2. Dukungan migrasi otomatis dari MD5 lama ke Bcrypt
                elseif (md5($password) === $staff['password']) {
                    $passwordVerified = true;
                    $newHash = password_hash($password, PASSWORD_DEFAULT);
                    $this->model('Staff_model')->updatePassword($staff['id_staff'], $newHash);
                }

                if ($passwordVerified) {
                    // Mencegah Session Fixation
                    session_regenerate_id(true);

                    // Reset attempt
                    unset($_SESSION['login_attempts'][$email]);

                    $_SESSION['staff_id'] = $staff['id_staff'];
                    $_SESSION['staff_name'] = $staff['staff_name'];
                    $_SESSION['user_email'] = $staff['email'];
                    $_SESSION['staff_role'] = $staff['role'];

                    header('Location: ' . BASEURL . '/admin');
                    exit;
                }
            }

            // Increment attempts
            if (!isset($_SESSION['login_attempts'][$email])) {
                $_SESSION['login_attempts'][$email] = ['count' => 0, 'time' => time()];
            }
            $_SESSION['login_attempts'][$email]['count']++;
            $_SESSION['login_attempts'][$email]['time'] = time();

            $_SESSION['login_error'] = "Email atau Password salah! (Percobaan " . $_SESSION['login_attempts'][$email]['count'] . "/3)";
            header('Location: ' . BASEURL . '/auth');
            exit;
        }
    }

    // Registrasi Akun Baru
    public function registerProcess() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = trim($_POST['name'] ?? '');
            $telephone = trim($_POST['telephone'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (strlen($telephone) < 11 || strlen($telephone) > 13) {
                $_SESSION['reg_error'] = "Nomor telepon harus antara 11-13 digit.";
                $_SESSION['keep_register_active'] = true;
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['reg_error'] = "Format email tidak valid.";
                $_SESSION['keep_register_active'] = true;
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            if (strlen($password) < 6) {
                $_SESSION['reg_error'] = "Password minimal harus 6 karakter.";
                $_SESSION['keep_register_active'] = true;
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            // Cek apakah email sudah terdaftar
            $existingStaff = $this->model('Staff_model')->getStaffByEmail($email);

            if ($existingStaff) {
                $_SESSION['reg_error'] = "Email sudah terdaftar! Gunakan email lain.";
                $_SESSION['keep_register_active'] = true;
                header('Location: ' . BASEURL . '/auth');
                exit;
            }

            $dataReg = [
                'name' => $name,
                'telephone' => $telephone,
                'email' => $email,
                'password' => $password
            ];

            $createdBy = !empty($_SESSION['staff_name']) ? $_SESSION['staff_name'] : 'Self-Register';
            $result = $this->model('Staff_model')->registerStaff($dataReg, $createdBy);

            if ($result > 0) {
                $_SESSION['reg_success'] = "Registrasi berhasil! Silakan login.";
                header('Location: ' . BASEURL . '/auth');
                exit;
            } else {
                $_SESSION['reg_error'] = "Gagal melakukan registrasi. Coba lagi.";
                $_SESSION['keep_register_active'] = true;
                header('Location: ' . BASEURL . '/auth');
                exit;
            }
        }
    }

    // Google Login
    public function googleLoginAjax() {
        ini_set('display_errors', 0);
        header('Content-Type: application/json');
        
        $json = file_get_contents("php://input");
        $data = json_decode($json, true);

        if (isset($data['email']) && isset($data['name'])) {
            $email = filter_var(trim($data['email']), FILTER_VALIDATE_EMAIL);
            $name = htmlspecialchars(trim($data['name']));

            if ($email) {
                $staff = $this->model('Staff_model')->loginOrRegisterGoogle($email, $name);

                if ($staff) {
                    session_regenerate_id(true);
                    $_SESSION['staff_id'] = $staff['id_staff'];
                    $_SESSION['staff_name'] = $staff['staff_name'];
                    $_SESSION['user_email'] = $staff['email'];
                    $_SESSION['staff_role'] = $staff['role'];

                    echo json_encode(['status' => 'success']);
                    exit;
                }
            }
        }
        
        echo json_encode(['status' => 'error', 'message' => 'Autentikasi Google gagal.']);
        exit;
    }

    public function logout() {
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        header('Location: ' . BASEURL . '/auth');
        exit;
    }
}