<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($data['judul'] ?? 'Barcode & QRIS Payment - Our UMKM'); ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Custom CSS Barcode Terpisah -->
    <link rel="stylesheet" href="<?= BASEURL; ?>/css/barcode.css">
</head>
<body class="barcode-body py-4">

<div class="container py-2" style="max-width: 900px;">

    <!-- Top Navigation Bar -->
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <div class="d-flex align-items-center gap-3">
            <a href="<?= BASEURL; ?>/pesanan/payment/<?= $data['order']['id_order']; ?>" class="btn btn-outline-secondary rounded-pill btn-sm px-3">
                <i class="bi bi-arrow-left me-1"></i> Ganti Metode
            </a>
            <h3 class="header-brand mb-0">Our UMKM</h3>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="text-muted small">Batas Waktu Bayar:</span>
            <div class="badge bg-dark rounded-pill px-3 py-2 fw-semibold fs-6" id="countdownTimer">10:00</div>
        </div>
    </div>

    <?php 
        $method = strtolower($data['payment_method'] ?? 'qris');
        $channel = getPaymentChannel($method);
        $orderIdShort = substr($data['order']['id_order'], 0, 8);
        $totalFormatted = number_format($data['order']['total_payment'] ?? 0, 0, ',', '.');
        
        $accountNumber = $channel['account_number'];
        $accountFormatted = $channel['account_formatted'];
        $accountName = $channel['account_name'];
        $channelType = $channel['type']; // 'va', 'ewallet', 'qris'
        $themeColor = $channel['theme_color'] ?? '#005baa';
        
        // URL QR Code (Bisa di-scan langsung lewat HP untuk simulasi / pembayaran otomatis)
        $qrDataUrl = BASEURL . '/pesanan/simulatePay/' . $data['order']['id_order'];
    ?>

    <div class="row g-4 no-print">

        <!-- Kolom Kiri: Barcode / QR Code Display -->
        <div class="col-lg-6">
            <div class="payment-card h-100 p-0 text-center d-flex flex-column">

                <?php if ($channelType === 'qris') : ?>
                    <!-- Tampilan Banner QRIS -->
                    <div class="qris-header-box">
                        <div class="text-start">
                            <span class="qris-logo">QRIS</span>
                            <div style="font-size: 0.72rem; opacity: 0.9;">PEMBAYARAN DIGITAL NASIONAL</div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold small">Our UMKM</div>
                            <div style="font-size: 0.7rem; opacity: 0.85;">NMID: <?= htmlspecialchars($accountNumber); ?></div>
                        </div>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column align-items-center justify-content-center">
                        <div class="qr-frame my-2 position-relative" title="Scan QR Code ini untuk membayar">
                            <!-- QR Code dinamis -->
                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&margin=8&data=<?= urlencode($qrDataUrl); ?>" 
                                 alt="QRIS Code" 
                                 width="240" 
                                 height="240"
                                 id="qrCodeImage"
                                 style="cursor: pointer;">
                        </div>

                        <div class="mt-3 text-muted small px-3">
                            <i class="bi bi-qr-code-scan text-primary me-1"></i>
                            Pindai QR ini menggunakan <strong>BCA, BRI, Mandiri, GoPay, OVO, Dana, ShopeePay,</strong> atau m-Banking apapun.
                        </div>
                    </div>

                <?php elseif ($channelType === 'ewallet') : ?>
                    <!-- Tampilan Khusus E-Wallet ShopeePay -->
                    <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background: linear-gradient(135deg, #ee4d2d 0%, #ff6b4a 100%);">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-wallet2 fs-4"></i>
                            <span class="fw-bold fs-5">ShopeePay</span>
                        </div>
                        <span class="badge bg-white text-danger fw-bold rounded-pill px-3 py-1">E-WALLET</span>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-center">
                        <div class="va-box my-3 text-center border-danger-subtle bg-light">
                            <div class="text-muted small mb-1">Nomor Telepon / Akun ShopeePay :</div>
                            <div class="va-number text-danger" id="vaNumberText"><?= htmlspecialchars($accountFormatted); ?></div>
                            <div class="small fw-semibold text-secondary mt-1">a.n <?= htmlspecialchars($accountName); ?></div>
                            <button class="btn btn-sm btn-outline-danger rounded-pill mt-3 px-4" onclick="copyVA()">
                                <i class="bi bi-clipboard me-1"></i> Salin Nomor ShopeePay
                            </button>
                        </div>

                        <div class="my-2 p-3 bg-white border rounded-3 text-center">
                            <img src="https://barcodeapi.org/api/128/<?= urlencode($accountNumber); ?>" 
                                 alt="Barcode ShopeePay" 
                                 style="max-width: 100%; height: 60px; object-fit: contain;"
                                 onerror="this.style.display='none'">
                            <div class="text-muted small mt-1" style="font-family: monospace;">*<?= htmlspecialchars($accountNumber); ?>*</div>
                        </div>

                        <div class="text-muted small px-2">
                            <?= htmlspecialchars($channel['instruction']); ?>
                        </div>
                    </div>

                <?php else : ?>
                    <!-- Tampilan Virtual Account (BCA / Mandiri / BRI) -->
                    <div class="p-3 text-white d-flex justify-content-between align-items-center" style="background: <?= htmlspecialchars($themeColor); ?>;">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi <?= htmlspecialchars($channel['icon']); ?> fs-4"></i>
                            <span class="fw-bold fs-5"><?= htmlspecialchars($channel['title']); ?></span>
                        </div>
                        <span class="badge bg-white text-dark fw-bold rounded-pill px-3 py-1"><?= htmlspecialchars($channel['bank']); ?></span>
                    </div>

                    <div class="p-4 flex-grow-1 d-flex flex-column justify-content-center">
                        <div class="va-box my-3 text-center">
                            <div class="text-muted small mb-1">Nomor Virtual Account :</div>
                            <div class="va-number" id="vaNumberText"><?= htmlspecialchars($accountFormatted); ?></div>
                            <div class="small fw-semibold text-secondary mt-1">a.n <?= htmlspecialchars($accountName); ?></div>
                            <button class="btn btn-sm btn-outline-primary rounded-pill mt-3 px-4" onclick="copyVA()">
                                <i class="bi bi-clipboard me-1"></i> Salin Nomor VA
                            </button>
                        </div>

                        <!-- Barcode 1D Code128 Visualization sesuai nomor VA Bank masing-masing -->
                        <div class="my-2 p-3 bg-white border rounded-3 text-center">
                            <img src="https://barcodeapi.org/api/128/<?= urlencode($accountNumber); ?>" 
                                 alt="Barcode 1D" 
                                 style="max-width: 100%; height: 60px; object-fit: contain;"
                                 onerror="this.style.display='none'">
                            <div class="text-muted small mt-1" style="font-family: monospace;">*<?= htmlspecialchars($accountNumber); ?>*</div>
                        </div>

                        <div class="text-muted small px-2">
                            <?= htmlspecialchars($channel['instruction']); ?>
                        </div>
                    </div>
                <?php endif; ?>

                <div class="p-3 bg-light border-top text-muted small">
                    <i class="bi bi-shield-check text-success me-1"></i> Terhubung langsung ke Database POS
                </div>
            </div>
        </div>

        <!-- Kolom Kanan: Status Realtime & Rincian Tagihan -->
        <div class="col-lg-6">
            <div class="payment-card h-100 p-4 d-flex flex-column justify-content-between">

                <div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="badge badge-pending px-3 py-2 rounded-pill fw-bold">
                            <span class="pulse-dot"></span> Menunggu Uang Masuk
                        </span>
                        <span class="text-muted small">Metode: <strong><?= htmlspecialchars($channel['title']); ?></strong></span>
                    </div>

                    <div class="mb-4">
                        <div class="text-muted small">Total Tagihan :</div>
                        <h2 class="fw-bold text-primary mb-0">Rp <?= $totalFormatted; ?></h2>
                    </div>

                    <!-- Informasi Pesanan Ringkas -->
                    <div class="bg-light rounded-4 p-3 mb-4">
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted small">Order ID</span>
                            <span class="fw-bold small">#<?= $orderIdShort; ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted small">Customer</span>
                            <span class="fw-bold small"><?= htmlspecialchars($data['order']['customer_name'] ?? '-'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted small">Tipe Pesanan</span>
                            <span class="fw-bold small"><?= htmlspecialchars($data['order']['order_type'] ?? 'Dine In'); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted small">No. Rek / Akun</span>
                            <span class="fw-bold small text-primary"><?= htmlspecialchars($channel['account_formatted']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1 border-bottom">
                            <span class="text-muted small">Atas Nama</span>
                            <span class="fw-bold small"><?= htmlspecialchars($channel['account_name']); ?></span>
                        </div>
                        <div class="d-flex justify-content-between py-1">
                            <span class="text-muted small">Subtotal + PPN 11%</span>
                            <span class="fw-bold small">Rp <?= $totalFormatted; ?></span>
                        </div>
                    </div>
                </div>

                <!-- Indikator Deteksi Otomatis  -->
                <div class="bg-primary-subtle border border-primary-subtle rounded-4 p-4 text-center my-3">
                    <div class="spinner-grow text-primary mb-3" style="width: 2.5rem; height: 2.5rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1">Menunggu Pembayaran </h6>
                </div>

                <div class="text-center text-muted" style="font-size: 0.75rem;">
                    <i class="bi bi-clock-history me-1"></i> Pesanan otomatis dibatalkan jika tidak dibayar dalam 10 menit.
                </div>

            </div>
        </div>

    </div>

</div>

<!-- POPUP: PEMBAYARAN BERHASIL -->
<div class="modal fade" id="paymentSuccessModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg p-4 text-center">
            <div class="modal-body p-0">
                <div class="success-checkmark my-3">
                    <i class="bi bi-check-lg"></i>
                </div>

                <h3 class="fw-bold text-success mb-1" id="successModalLabel">Pembayaran Berhasil!</h3>
                <p class="text-muted small mb-4">Terima Kas</p>

                <div class="bg-light rounded-4 p-3 text-start mb-4">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">Status</span>
                        <span class="badge badge-success-custom px-2 py-1 rounded-pill fw-bold">LUNAS (Process)</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">No. Referensi</span>
                        <span class="fw-bold small">#<?= $orderIdShort; ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">Customer</span>
                        <span class="fw-bold small"><?= htmlspecialchars($data['order']['customer_name'] ?? '-'); ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted small">Total Pembayaran</span>
                        <span class="fw-bold text-primary small">Rp <?= $totalFormatted; ?></span>
                    </div>
                </div>

                <a href="<?= BASEURL; ?>/home" class="btn btn-primary w-100 py-3 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-house-door-fill me-1"></i> Selesai & Kembali ke Kasir
                </a>
            </div>
        </div>
    </div>
</div>

<!-- PESANAN KADALUARSA / CANCELLED -->
<div class="modal fade" id="paymentExpiredModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg p-4 text-center">
            <div class="modal-body p-0">
                <div class="text-danger my-3" style="font-size: 70px;">
                    <i class="bi bi-x-circle-fill"></i>
                </div>

                <h3 class="fw-bold text-danger mb-1">Pesanan Dibatalkan</h3>
                <p class="text-muted small mb-4">
                    Batas waktu pembayaran 10 menit telah berakhir dan uang belum masuk. Pesanan otomatis dibatalkan oleh sistem.
                </p>

                <div class="bg-light rounded-4 p-3 text-start mb-4">
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">Status Database</span>
                        <span class="badge bg-danger-subtle text-danger px-2 py-1 rounded-pill fw-bold">Cancelled (Auto 10 Menit)</span>
                    </div>
                    <div class="d-flex justify-content-between py-1 border-bottom">
                        <span class="text-muted small">No. Order</span>
                        <span class="fw-bold small">#<?= $orderIdShort; ?></span>
                    </div>
                    <div class="d-flex justify-content-between py-1">
                        <span class="text-muted small">Total Tagihan</span>
                        <span class="text-muted small text-decoration-line-through">Rp <?= $totalFormatted; ?></span>
                    </div>
                </div>

                <a href="<?= BASEURL; ?>/home" class="btn btn-danger w-100 py-2 rounded-pill fw-bold text-white" style="color: #ffffff !important;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Kasir
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- Variabel Konfigurasi untuk JS Terpisah -->
<script>
    const BASEURL = '<?= BASEURL; ?>';
    const orderId = '<?= $data['order']['id_order']; ?>';
    const remainingSeconds = <?= (int)($data['remaining_seconds'] ?? 600); ?>;
    const isPaidInitial = <?= !empty($data['is_paid']) ? 'true' : 'false'; ?>;
    const isCancelledInitial = <?= !empty($data['is_cancelled']) ? 'true' : 'false'; ?>;
</script>

<!-- Custom JS Barcode Terpisah -->
<script src="<?= BASEURL; ?>/js/barcode.js"></script>

</body>
</html>
