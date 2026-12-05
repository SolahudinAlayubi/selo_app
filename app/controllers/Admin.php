<?php
class Admin extends Controller {
    
    public function __construct() {
        if (!isset($_SESSION['staff_id'])) {
            header('Location: ' . BASEURL . '/auth');
            exit;
        }

        // Sinkronisasi data staff terkini dari database ke session
        $staffModel = $this->model('Staff_model');
        $staff = $staffModel->getStaffById($_SESSION['staff_id']);
        if (!$staff && !empty($_SESSION['user_email'])) {
            $staff = $staffModel->getStaffByEmail($_SESSION['user_email']);
        }
        if ($staff) {
            $_SESSION['staff_id'] = $staff['id_staff'];
            $_SESSION['staff_name'] = $staff['staff_name'];
            $_SESSION['staff_phone'] = $staff['phone_number'] ?? '';
            $_SESSION['staff_nik'] = $staff['nik'] ?? '';
            $_SESSION['staff_gender'] = $staff['jenis_kelamin'] ?? '';
            $_SESSION['staff_address'] = $staff['alamat'] ?? '';
            $_SESSION['user_email'] = $staff['email'];
            $_SESSION['staff_role'] = $staff['role'] ?? 'Staff';
        }
    }

    public function index() {
        $data['judul'] = 'Dashboard Admin - Our UMKM';
        
        $orderModel = $this->model('Order_model');
        
        $data['orders'] = $orderModel->getAllOrders();
        $data['total_orders'] = $orderModel->countTotalOrders();
        $data['total_customers'] = $orderModel->countTotalCustomers();
        $data['total_sales'] = $orderModel->sumTotalSales();
        
        $this->view('templates/header', $data);
        $this->view('admin/index', $data);
        $this->view('templates/footer');
    }

    public function mystore() {
        $data['judul'] = 'My Store - Our UMKM';
        $data['menu'] = $this->model('Menu_model')->getAllMenu();
        $data['csrf_token'] = $this->getCsrfToken();
        $data['current_user'] = $this->model('Staff_model')->getStaffByEmail($_SESSION['user_email']);
        
        $this->view('templates/header', $data);
        $this->view('admin/mystore', $data);
        $this->view('templates/footer');
    }

    public function team() {
        $staffModel = $this->model('Staff_model');
        $currentUser = $staffModel->getStaffByEmail($_SESSION['user_email']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_role') {
            if ($currentUser['role'] !== 'Admin') {
                die('Akses ditolak.');
            }
            $staffModel->updateRole($_POST['id_staff'], $_POST['role']);
            header('Location: ' . BASEURL . '/admin/team');
            exit;
        }

        $data['judul'] = 'Team - Our UMKM';
        $data['staff'] = $staffModel->getAllStaff();
        $data['current_user'] = $currentUser;
        $data['csrf_token'] = $this->getCsrfToken();
        
        $this->view('templates/header', $data);
        $this->view('admin/team', $data);
        $this->view('templates/footer');
    }

    public function report() {
        $data['judul'] = 'Sales Report - Our UMKM';
        $orderModel = $this->model('Order_model');
        
        // Default rentang waktu: 7 hari terakhir (1 minggu)
        $startDate = $_GET['start_date'] ?? date('Y-m-d', strtotime('-6 days'));
        $endDate   = $_GET['end_date'] ?? date('Y-m-d');

        // Validasi format tanggal Y-m-d
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $startDate)) {
            $startDate = date('Y-m-d', strtotime('-6 days'));
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $endDate)) {
            $endDate = date('Y-m-d');
        }
        if ($startDate > $endDate) {
            $temp = $startDate;
            $startDate = $endDate;
            $endDate = $temp;
        }

        // Ambil metrik ringkasan
        $summary = $orderModel->getReportSummary($startDate, $endDate);
        $totalItemsSold = $orderModel->getTotalItemsSold($startDate, $endDate);
        $totalPaidOrders = (int)($summary['total_paid_orders'] ?? 0);
        $totalRevenue = (float)($summary['total_revenue'] ?? 0);
        $aov = ($totalPaidOrders > 0) ? round($totalRevenue / $totalPaidOrders) : 0;

        // Ambil data harian dan bangun array kontinyu untuk grafik
        $rawDaily = $orderModel->getDailySales($startDate, $endDate);
        $dailyMap = [];
        foreach ($rawDaily as $d) {
            $dailyMap[$d['order_day']] = [
                'revenue' => (float)$d['daily_revenue'],
                'orders'  => (int)$d['daily_orders']
            ];
        }

        $chartLabels = [];
        $chartRevenues = [];
        $chartOrders = [];

        $period = new DatePeriod(
            new DateTime($startDate),
            new DateInterval('P1D'),
            (new DateTime($endDate))->modify('+1 day')
        );

        foreach ($period as $date) {
            $dayStr = $date->format('Y-m-d');
            $chartLabels[] = $date->format('d M');
            $chartRevenues[] = $dailyMap[$dayStr]['revenue'] ?? 0;
            $chartOrders[] = $dailyMap[$dayStr]['orders'] ?? 0;
        }

        // Top menu terlaris & breakdown kategori
        $topProducts = $orderModel->getTopSellingMenu($startDate, $endDate, 5);
        $categorySales = $orderModel->getCategorySales($startDate, $endDate);
        $transactions = $orderModel->getOrdersReportList($startDate, $endDate);

        $data['start_date'] = $startDate;
        $data['end_date'] = $endDate;
        $data['summary'] = $summary;
        $data['total_items_sold'] = $totalItemsSold;
        $data['aov'] = $aov;
        $data['chart_labels'] = $chartLabels;
        $data['chart_revenues'] = $chartRevenues;
        $data['chart_orders'] = $chartOrders;
        $data['top_products'] = $topProducts;
        $data['category_sales'] = $categorySales;
        $data['transactions'] = $transactions;

        $this->view('templates/header', $data);
        $this->view('admin/report', $data);
        $this->view('templates/footer');
    }

    // Helper aman untuk menangani upload gambar menu
    private function handleImageUpload($file) {
        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return null;
        }

        // 1. Batasi ukuran file (maksimal 3MB)
        if ($file['size'] > 3 * 1024 * 1024) {
            return null;
        }

        // 2. Periksa ekstensi file yang diizinkan
        $fileName = $file['name'];
        $fileTmp  = $file['tmp_name'];
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($ext, $allowedExt)) {
            return null;
        }

        // 3. Validasi MIME Type menggunakan Fileinfo
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $fileTmp);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];
        if (!in_array($mime, $allowedMimes)) {
            return null;
        }

        // 4. Validasi keabsahan data gambar
        if (getimagesize($fileTmp) === false) {
            return null;
        }

        // 5. Generate nama file acak yang aman dari overwrite dan path traversal
        $newFileName = bin2hex(random_bytes(16)) . '.' . $ext;
        $destination = __DIR__ . '/../../public/img/' . $newFileName;
        
        if (move_uploaded_file($fileTmp, $destination)) {
            return $newFileName;
        }

        return null;
    }

    public function tambah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                die('CSRF token validation failed.');
            }

            $imageName = 'default.jpg';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploaded = $this->handleImageUpload($_FILES['image']);
                if ($uploaded) {
                    $imageName = $uploaded;
                }
            }

            $this->model('Menu_model')->tambahDataMenu($_POST, $imageName);
            header('Location: ' . BASEURL . '/admin/mystore');
            exit;
        }
    }

    public function getubah() {
        $id = $_POST['id'] ?? null;
        if ($id) {
            echo json_encode($this->model('Menu_model')->getMenuById($id));
        } else {
            echo json_encode(null);
        }
        exit;
    }

    public function ubah() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            if (!$this->validateCsrfToken()) {
                die('CSRF token validation failed.');
            }

            $imageName = null;
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $imageName = $this->handleImageUpload($_FILES['image']);
            }

            $this->model('Menu_model')->ubahDataMenu($_POST, $imageName);
            header('Location: ' . BASEURL . '/admin/mystore');
            exit;
        }
    }

    // Fungsi untuk memproses penghapusan menu
    public function hapus($id) {
        $token = $_POST['csrf_token'] ?? $_GET['csrf_token'] ?? null;
        if ($token && !$this->validateCsrfToken($token)) {
            die('CSRF token validation failed.');
        }

        $this->model('Menu_model')->hapusDataMenu($id);
        header('Location: ' . BASEURL . '/admin/mystore');
        exit;
    }

    public function updateOrderStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $json = file_get_contents('php://input');
            $data = json_decode($json, true);
            if (isset($data['id_order']) && isset($data['status'])) {
                $result = $this->model('Order_model')->updateStatus($data['id_order'], $data['status']);
                header('Content-Type: application/json');
                echo json_encode(['status' => ($result > 0 ? 'success' : 'error')]);
                exit;
            }
        }
    }

    public function getOrderDetail($id = null) {
        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID tidak ditemukan']);
            exit;
        }

        $orderModel = $this->model('Order_model');
        $order = $orderModel->getOrderById($id);
        $items = $orderModel->getOrderItems($id);
        
        header('Content-Type: application/json');
        echo json_encode([
            'order' => $order,
            'items' => $items
        ]);
        exit;
    }

    public function removeStaff($id) {
        $staffModel = $this->model('Staff_model');
        $currentUser = $staffModel->getStaffByEmail($_SESSION['user_email']);

        if ($currentUser['role'] !== 'Admin') {
            die('Akses ditolak.');
        }

        $staffModel->deleteStaff($id);
        header('Location: ' . BASEURL . '/admin/team');
        exit;
    }

    public function getOrdersData() {
        $orderModel = $this->model('Order_model');
        $data = [
            'orders' => $orderModel->getAllOrders(),
            'total_orders' => $orderModel->countTotalOrders(),
            'total_customers' => $orderModel->countTotalCustomers(),
            'total_sales' => $orderModel->sumTotalSales()
        ];
        header('Content-Type: application/json');
        echo json_encode($data);
        exit;
    }

    // Halaman Pengaturan / Lengkapi Data Diri Staf (Tampilan Baru)
    public function setting() {
        $staffModel = $this->model('Staff_model');
        $staff = $staffModel->getStaffById($_SESSION['staff_id']);
        if (!$staff && !empty($_SESSION['user_email'])) {
            $staff = $staffModel->getStaffByEmail($_SESSION['user_email']);
        }

        $data['judul'] = 'Lengkapi Data Diri - Our UMKM';
        $data['staff'] = $staff;
        $data['csrf_token'] = $this->getCsrfToken();

        $this->view('templates/header', $data);
        $this->view('admin/setting', $data);
        $this->view('templates/footer');
    }

    public function profile() {
        $this->setting();
    }

    // Update data profil diri staf
    public function updateProfile() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $staffModel = $this->model('Staff_model');
            $id_staff = $_SESSION['staff_id'] ?? null;

            if ($id_staff) {
                $name = trim($_POST['staff_name'] ?? '');
                $phone = trim($_POST['phone_number'] ?? '');
                $nik = trim($_POST['nik'] ?? '');
                $jenis_kelamin = trim($_POST['jenis_kelamin'] ?? '');
                $alamat = trim($_POST['alamat'] ?? '');
                $password = $_POST['password'] ?? '';

                if (!empty($name)) {
                    $staffModel->updateStaffProfile([
                        'id_staff' => $id_staff,
                        'staff_name' => $name,
                        'phone_number' => $phone,
                        'nik' => $nik,
                        'jenis_kelamin' => $jenis_kelamin,
                        'alamat' => $alamat,
                        'password' => $password
                    ]);

                    $_SESSION['staff_name'] = $name;
                    $_SESSION['staff_phone'] = $phone;
                    $_SESSION['staff_nik'] = $nik;
                    $_SESSION['staff_gender'] = $jenis_kelamin;
                    $_SESSION['staff_address'] = $alamat;
                    $_SESSION['profile_success'] = 'Data diri staf berhasil disimpan ke database!';
                } else {
                    $_SESSION['profile_error'] = 'Nama lengkap tidak boleh kosong.';
                }
            }
        }

        header('Location: ' . BASEURL . '/admin/setting');
        exit;
    }

    // API untuk melihat detail data diri staf
    public function getStaffDetail($id = null) {
        $staffModel = $this->model('Staff_model');
        $currentUser = $staffModel->getStaffByEmail($_SESSION['user_email']);

        if (!$currentUser || $currentUser['role'] !== 'Admin') {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Akses ditolak.']);
            exit;
        }

        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'ID staf tidak valid.']);
            exit;
        }

        $staff = $staffModel->getStaffById($id);
        if (!$staff) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Data staf tidak ditemukan.']);
            exit;
        }

        unset($staff['password']);

        header('Content-Type: application/json');
        echo json_encode($staff);
        exit;
    }
}
