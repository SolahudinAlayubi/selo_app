<?php
class Pesanan extends Controller {

    public function index() {
        header('Location: ' . BASEURL . '/home');
        exit;
    }

    // Menerima data dari AJAX JavaScript saat "Place Order" diklik di kasir
    public function placeOrder() {
        header('Content-Type: application/json');
        $json = file_get_contents('php://input');
        $data = json_decode($json, true);
        
        $customerName = trim(strip_tags($data['customer_name'] ?? ''));
        $orderType = in_array($data['order_type'] ?? '', ['Dine In', 'Take Away']) ? $data['order_type'] : 'Dine In';

        if (!empty($customerName) && !empty($data['cart']) && is_array($data['cart'])) {
            $menuModel = $this->model('Menu_model');
            $orderModel = $this->model('Order_model');
            
            // Validasi & Hitung Ulang Total di Sisi Server (Mencegah Manipulasi Harga dari Client)
            $calculatedSubtotal = 0;
            $validatedCart = [];

            foreach ($data['cart'] as $item) {
                $nama = trim($item['nama'] ?? '');
                $qty = max(1, min(100, (int)($item['qty'] ?? 1))); // Batas wajar qty 1 - 100

                $menu = $menuModel->getMenuByName($nama);
                if ($menu) {
                    $realPrice = (float)$menu['price'];
                    $calculatedSubtotal += $realPrice * $qty;
                    $validatedCart[] = [
                        'id_menu' => $menu['id_menu'] ?? 1,
                        'qty'     => $qty,
                        'price'   => $realPrice
                    ];
                }
            }

            if (empty($validatedCart)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Tidak ada item menu yang valid dalam keranjang.'
                ]);
                exit;
            }

            // Hitung Pajak (PPN 11%) & Total Resmi dari Server
            $calculatedTax = round($calculatedSubtotal * 0.11);
            $discount = 0;
            $calculatedTotal = $calculatedSubtotal + $calculatedTax - $discount;

            // Generate UUID v4 yang aman secara kriptografi
            $dataBytes = random_bytes(16);
            $dataBytes[6] = chr(ord($dataBytes[6]) & 0x0f | 0x40); // set version to 0100
            $dataBytes[8] = chr(ord($dataBytes[8]) & 0x3f | 0x80); // set bits 6-7 to 10
            $id_order = vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($dataBytes), 4));
            
            $orderData = [
                'id_order'      => $id_order,
                'customer_name' => htmlspecialchars($customerName, ENT_QUOTES, 'UTF-8'),
                'order_type'    => $orderType,
                'subtotal'      => $calculatedSubtotal,
                'tax'           => $calculatedTax,
                'discount'      => $discount,
                'total_payment' => $calculatedTotal
            ];
            
            // Simpan pesanan awal ke database
            try {
                if ($orderModel->createOrder($orderData) > 0) {
                    foreach ($validatedCart as $item) {
                        $orderModel->addOrderItem([
                            'id_order'  => $id_order,
                            'id_menu'   => $item['id_menu'], 
                            'qty'       => $item['qty'],
                            'price'     => $item['price']
                        ]);
                    }
                    
                    echo json_encode([
                        'status' => 'success',
                        'message' => 'Pesanan berhasil dibuat',
                        'id_order' => $id_order
                    ]);
                    exit;
                } else {
                    throw new Exception("Gagal menyimpan ke tabel orders.");
                }
            } catch (Exception $e) {
                error_log("Order creation error: " . $e->getMessage());
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Terjadi kesalahan saat memproses pesanan.'
                ]);
                exit;
            }
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'Data pesanan tidak lengkap atau kosong'
            ]);
            exit;
        }
    }

    // halaman Pembayaran 
    public function payment($id_order = null) {
        if (!$id_order) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $order = $this->model('Order_model')->getOrderById($id_order);
        if (!$order) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $data['judul'] = 'Payment - Our UMKM';
        $data['order'] = $order;
        
        $this->view('pesanan/payment', $data);
    }

    // Mengarahkan ke halaman Barcode / QRIS sesuai metode yang dipilih
    public function processPayment() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id_order'])) {
            $id_order = $_POST['id_order'];
            $method = $_POST['payment_method'] ?? 'qris';
            
            $order = $this->model('Order_model')->getOrderById($id_order);
            $this->model('Order_model')->createPayment([
                'id_order' => $id_order,
                'payment_method' => $method,
                'amount_paid' => $order['total_payment'],
                'payment_status' => 'PENDING'
            ]);
            
            header('Location: ' . BASEURL . '/pesanan/barcode/' . $id_order . '?method=' . urlencode($method));
            exit;
        } else {
            header('Location: ' . BASEURL . '/home');
            exit;
        }
    }

    // Halaman Barcode & Deteksi Otomatis Pembayaran
    public function barcode($id_order = null) {
        if (!$id_order) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        $order = $this->model('Order_model')->getOrderById($id_order);
        if (!$order) {
            header('Location: ' . BASEURL . '/home');
            exit;
        }

        // Hitung sisa waktu pembayaran
        $elapsed = isset($order['elapsed_seconds']) ? (int)$order['elapsed_seconds'] : (time() - strtotime($order['created_date'] ?? 'now'));
        $remaining = min(600, max(0, 600 - $elapsed));

        // otomatis batalkan
        if ($remaining <= 0 && (int)$order['status'] === 0) {
            $this->model('Order_model')->cancelOrder($id_order);
            $order['status'] = 3;
        }

        $data['judul'] = 'Barcode & QRIS Payment - Our UMKM';
        $data['order'] = $order;
        $data['payment_method'] = $_GET['method'] ?? 'qris';
        $data['remaining_seconds'] = $remaining;
        $data['is_paid'] = in_array((int)$order['status'], [1, 2]);
        $data['is_cancelled'] = ((int)$order['status'] === 3);

        $this->view('pesanan/barcode', $data);
    }

    // Pengecekan status uang masuk secara otomatis
    public function checkStatus($id_order = null) {
        header('Content-Type: application/json');

        if (!$id_order) {
            echo json_encode(['status' => 'error', 'message' => 'Order ID tidak valid']);
            exit;
        }

        $order = $this->model('Order_model')->getOrderById($id_order);
        if (!$order) {
            echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
            exit;
        }

        // Cek apakah waktu 10 menit sudah terlewati
        $elapsed = isset($order['elapsed_seconds']) ? (int)$order['elapsed_seconds'] : (time() - strtotime($order['created_date'] ?? 'now'));
        $remaining = min(600, max(0, 600 - $elapsed));

        // Jika waktu 10 menit habis dan belum dibayar, batalkan otomatis di database
        if ($remaining <= 0 && (int)$order['status'] === 0) {
            $this->model('Order_model')->cancelOrder($id_order);
            echo json_encode([
                'status' => 'cancelled',
                'is_cancelled' => true,
                'is_paid' => false,
                'message' => 'Batas waktu 10 menit habis. Pesanan otomatis dibatalkan.'
            ]);
            exit;
        }

        // Jika pesanan sudah dibatalkan
        if ((int)$order['status'] === 3) {
            echo json_encode([
                'status' => 'cancelled',
                'is_cancelled' => true,
                'is_paid' => false,
                'message' => 'Pesanan telah dibatalkan.'
            ]);
            exit;
        }

        // uang sudah masuk 
        if (in_array((int)$order['status'], [1, 2])) {
            echo json_encode([
                'status' => 'success',
                'is_paid' => true,
                'is_cancelled' => false,
                'order' => $order
            ]);
            exit;
        }

        // Status masih menunggu pembayaran
        echo json_encode([
            'status' => 'pending',
            'is_paid' => false,
            'is_cancelled' => false,
            'remaining_seconds' => $remaining
        ]);
        exit;
    }

    // Endpoint Pembatalan Pesanan Otomatis saat Timer Habis
    public function cancelOrderAuto($id_order = null) {
        header('Content-Type: application/json');
        if (!$id_order && isset($_POST['id_order'])) {
            $id_order = $_POST['id_order'];
        }

        if ($id_order) {
            $this->model('Order_model')->cancelOrder($id_order);
            echo json_encode(['status' => 'success', 'message' => 'Pesanan berhasil dibatalkan']);
            exit;
        }

        echo json_encode(['status' => 'error', 'message' => 'Gagal membatalkan pesanan']);
        exit;
    }

    // Endpoint Simulasi Uang Masuk
    public function simulatePay($id_order = null) {
        // Cek apakah fitur simulasi aktif di konfigurasi
        if (env('ENABLE_PAYMENT_SIMULATION', 'true') !== 'true') {
            http_response_code(403);
            echo json_encode(['status' => 'error', 'message' => 'Simulasi pembayaran dinonaktifkan di mode produksi.']);
            exit;
        }

        if ($id_order) {
            $order = $this->model('Order_model')->getOrderById($id_order);
            
            // Validasi: hanya pesanan yang berstatus PENDING (0) yang bisa diproses
            if (!$order) {
                echo json_encode(['status' => 'error', 'message' => 'Pesanan tidak ditemukan']);
                exit;
            }

            if ((int)$order['status'] !== 0) {
                echo json_encode(['status' => 'error', 'message' => 'Pesanan sudah tidak dalam status menunggu pembayaran']);
                exit;
            }

            // Update status ke 1 (Process / Lunas)
            $this->model('Order_model')->updateStatusProcess($id_order);
            $this->model('Order_model')->updatePaymentStatus($id_order, 'SUCCESS');
            
            if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
                header('Content-Type: application/json');
                echo json_encode(['status' => 'success']);
                exit;
            }

            // Jika di-scan dari HP browser
            echo '<!DOCTYPE html><html><head><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Pembayaran Berhasil</title>';
            echo '<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>';
            echo '<body class="d-flex align-items-center justify-content-center vh-100 bg-light text-center p-4">';
            echo '<div class="card p-4 shadow-sm rounded-4 border-0" style="max-width: 400px;">';
            echo '<div class="text-success mb-3" style="font-size: 50px;">✓</div>';
            echo '<h4 class="fw-bold text-dark">Pembayaran Berhasil!</h4>';
            echo '<p class="text-muted small">Uang sebesar tagihan telah diterima. Layar kasir akan otomatis memunculkan popup lunas.</p>';
            echo '<div class="badge bg-success-subtle text-success p-2 rounded-pill fw-bold">TERCATAT DI DATABASE</div>';
            echo '</div></body></html>';
            exit;
        }
    }

    // Alias untuk kompatibilitas
    public function tambah() {
        $this->placeOrder();
    }
}
