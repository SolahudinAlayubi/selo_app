<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['judul'] ?? 'Payment - Our UMKM'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <!-- Custom CSS Pembayaran Terpisah -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/payment.css">
</head>
<body class="payment-body">

<form action="<?= BASEURL; ?>/pesanan/processPayment" method="POST" class="row m-0" style="min-height: 100vh;">
    <!-- Bagian Kiri: Metode Pembayaran -->
    <div class="col-md-7 col-lg-8 p-5 overflow-auto">
        <h2 class="text-primary fw-bold mb-4">Our UMKM</h2>
        <h4 class="mb-4 fw-semibold text-dark">Payment Methods</h4>
        
        <!-- ID Order Tersembunyi untuk dikirim saat menekan tombol Pay -->
        <input type="hidden" name="id_order" value="<?= htmlspecialchars($data['order']['id_order'] ?? ''); ?>">
        
        <h6 class="text-muted fw-bold mb-3 mt-4"><i class="bi bi-bank me-2"></i>Bank Transfer</h6>
        
        <!-- Opsi 1: BCA -->
        <label class="payment-card d-flex align-items-center p-3 mb-3 bg-white rounded-3 shadow-sm border-0 w-100">
            <input type="radio" name="payment_method" value="bca" class="form-check-input ms-2 me-4" style="transform: scale(1.3);" required checked>
            <div class="rounded p-2 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #005baa; width: 44px; height: 44px;">
                <i class="bi bi-bank fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">BCA Virtual Account</div>
                    <span class="badge bg-primary-subtle text-primary rounded-pill px-2 py-1 small">BCA</span>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    No. VA: <span class="fw-bold text-dark">8077 7081 2345 6789</span> &bull; a.n OUR UMKM - BCA
                </div>
            </div>
        </label>

        <!-- Opsi 2: Mandiri -->
        <label class="payment-card d-flex align-items-center p-3 mb-3 bg-white rounded-3 shadow-sm border-0 w-100">
            <input type="radio" name="payment_method" value="mandiri" class="form-check-input ms-2 me-4" style="transform: scale(1.3);">
            <div class="rounded p-2 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #003d79; width: 44px; height: 44px;">
                <i class="bi bi-bank2 fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">Mandiri Virtual Account</div>
                    <span class="badge bg-warning-subtle text-warning-emphasis rounded-pill px-2 py-1 small">MANDIRI</span>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    No. VA: <span class="fw-bold text-dark">8950 8081 2987 6543</span> &bull; a.n OUR UMKM - MANDIRI
                </div>
            </div>
        </label>

        <!-- Opsi 3: BRI -->
        <label class="payment-card d-flex align-items-center p-3 mb-3 bg-white rounded-3 shadow-sm border-0 w-100">
            <input type="radio" name="payment_method" value="bri" class="form-check-input ms-2 me-4" style="transform: scale(1.3);">
            <div class="rounded p-2 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #00529b; width: 44px; height: 44px;">
                <i class="bi bi-building-fill fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">BRI Virtual Account (BRIVA)</div>
                    <span class="badge bg-info-subtle text-info rounded-pill px-2 py-1 small">BRI</span>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    No. BRIVA: <span class="fw-bold text-dark">0940 0100 7783 502</span> &bull; a.n OUR UMKM - BRIVA
                </div>
            </div>
        </label>

        <h6 class="text-muted fw-bold mb-3 mt-4"><i class="bi bi-wallet2 me-2"></i>E - Wallet</h6>
        
        <!-- Opsi 4: ShopeePay -->
        <label class="payment-card d-flex align-items-center p-3 mb-3 bg-white rounded-3 shadow-sm border-0 w-100">
            <input type="radio" name="payment_method" value="shopeepay" class="form-check-input ms-2 me-4" style="transform: scale(1.3);">
            <div class="rounded p-2 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #ee4d2d; width: 44px; height: 44px;">
                <i class="bi bi-wallet2 fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">ShopeePay</div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small">SHOPEE</span>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    No. Telepon / Akun: <span class="fw-bold text-dark">0812-8071-7857</span> &bull; a.n OUR UMKM OFFICIAL
                </div>
            </div>
        </label>

        <h6 class="text-muted fw-bold mb-3 mt-4"><i class="bi bi-qr-code-scan me-2"></i>Others</h6>
        
        <!-- Opsi 5: QRIS -->
        <label class="payment-card d-flex align-items-center p-3 mb-3 bg-white rounded-3 shadow-sm border-0 w-100">
            <input type="radio" name="payment_method" value="qris" class="form-check-input ms-2 me-4" style="transform: scale(1.3);">
            <div class="rounded p-2 me-3 text-white d-flex align-items-center justify-content-center" style="background-color: #e11d48; width: 44px; height: 44px;">
                <i class="bi bi-qr-code-scan fs-5"></i>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="fw-bold text-dark">QRIS Digital Pay</div>
                    <span class="badge bg-danger-subtle text-danger rounded-pill px-2 py-1 small">SEMUA BANK & EWALLET</span>
                </div>
                <div class="text-muted" style="font-size: 0.8rem;">
                    NMID: <span class="fw-bold text-dark">ID102030405060</span> &bull; Instan Verifikasi
                </div>
            </div>
        </label>

        <div class="mt-5">
            <a href="<?= BASEURL; ?>/home" class="btn btn-danger rounded-3 px-4 py-2 fw-bold shadow-sm d-inline-flex align-items-center gap-2 text-white" style="color: #ffffff !important; text-decoration: none;">
                <i class="bi bi-arrow-left"></i> Back
            </a>
        </div>
    </div>

    <!-- Bagian Kanan: Order Summary -->
    <div class="col-md-5 col-lg-4 p-5 order-summary-pane">
        <h3 class="text-center fw-bold mb-5 mt-3">Order Summary</h3>
        
        <div class="mb-4" style="font-size: 0.9rem; line-height: 1.8;">
            <div>Customer Name : <strong><?= htmlspecialchars($data['order']['customer_name'] ?? ''); ?></strong></div>
            <div>Order Id : <strong>#<?= htmlspecialchars(substr($data['order']['id_order'] ?? '', 0, 8)); ?></strong></div>
            <div>Order Date : <?= !empty($data['order']['created_date']) ? date('D, M d Y, H:i A', strtotime($data['order']['created_date'])) : date('D, M d Y, H:i A'); ?></div>
        </div>
        
        <hr class="border-white opacity-50 my-4">

        <!-- Area Total Kalkulasi -->
        <div class="mt-auto">
            <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                <span>Subtotal</span>
                <span>Rp <?= number_format($data['order']['subtotal'] ?? 0, 0, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size: 0.9rem;">
                <span>Tax (PPN 11%)</span>
                <span>Rp <?= number_format($data['order']['tax'] ?? 0, 0, ',', '.'); ?></span>
            </div>
            <div class="d-flex justify-content-between mb-4" style="font-size: 0.9rem;">
                <span>Discount</span>
                <span>Rp <?= number_format($data['order']['discount'] ?? 0, 0, ',', '.'); ?></span>
            </div>
            
            <div class="d-flex justify-content-between fw-bold fs-5 mb-5 border-top border-white opacity-75 pt-3">
                <span>TOTAL</span>
                <span>Rp <?= number_format($data['order']['total_payment'] ?? 0, 0, ',', '.'); ?></span>
            </div>
            
            <button type="submit" class="btn bg-white text-primary w-100 py-3 fw-bold fs-5 rounded-3 shadow-sm">
                Pay
            </button>
        </div>
    </div>
</form>

</body>
</html>
