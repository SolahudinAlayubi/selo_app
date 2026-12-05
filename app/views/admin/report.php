<div class="admin-wrapper">
    <!-- Sidebar Admin -->
    <div class="admin-sidebar no-print">
        <div>
            <h2 class="sidebar-brand">SeloApp</h2>
            <ul class="sidebar-menu">
                <li><a href="<?= BASEURL; ?>/admin"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                <li><a href="<?= BASEURL; ?>/admin/mystore"><i class="bi bi-shop"></i> My Store</a></li>
                <li><a href="<?= BASEURL; ?>/admin/report" class="active"><i class="bi bi-pie-chart-fill"></i> Report</a></li>
                <li><a href="<?= BASEURL; ?>/admin/team"><i class="bi bi-people-fill"></i> Team</a></li>
            </ul>
        </div>
        <div class="mt-auto">
            <ul class="sidebar-menu mb-0">
                <li><a href="<?= BASEURL; ?>/admin/setting"><i class="bi bi-gear-fill"></i> Setting</a></li>
                <li><a href="<?= BASEURL; ?>/auth/logout" class="text-danger" onclick="return confirm('Yakin ingin logout?');"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="admin-content">
        <!-- Top Navbar Admin -->
        <div class="admin-topbar no-print mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-0">Sales Report</h4>
                <div class="text-muted small">Laporan Penjualan Periode 1 Minggu (<?= date('d M Y', strtotime($data['start_date'])); ?> &ndash; <?= date('d M Y', strtotime($data['end_date'])); ?>)</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-outline-secondary rounded-pill btn-sm px-3 shadow-sm d-flex align-items-center gap-2" onclick="window.print()">
                    <i class="bi bi-printer-fill"></i> Cetak / Export PDF
                </button>
                <div class="dropdown">
                    <button class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center border-0 shadow-sm" 
                            style="width: 38px; height: 38px; font-weight: 600;" 
                            type="button" data-bs-toggle="dropdown" aria-expanded="false" title="<?= htmlspecialchars($_SESSION['staff_name'] ?? 'Staff'); ?>">
                        <?= htmlspecialchars(substr($_SESSION['staff_name'] ?? 'S', 0, 1)); ?>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow rounded-4 p-3" style="width: 250px;">
                        <li class="px-2 mb-2">
                            <div class="fw-bold"><?= htmlspecialchars($_SESSION['staff_name'] ?? 'Staff'); ?></div>
                            <div class="text-muted small"><?= htmlspecialchars($_SESSION['user_email'] ?? '-'); ?></div>
                            <div class="text-primary small fw-bold"><?= htmlspecialchars($_SESSION['staff_role'] ?? 'Staff'); ?></div>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item py-2" href="<?= BASEURL; ?>/admin/setting">
                                <i class="bi bi-person-gear me-2"></i> Lengkapi Profil
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2 text-danger" href="<?= BASEURL; ?>/auth/logout" onclick="return confirm('Yakin ingin logout?');">
                                <i class="bi bi-box-arrow-right me-2"></i> Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Filter Bar Periode Tanggal -->
        <div class="card border-0 shadow-sm rounded-4 p-3 mb-4 bg-white no-print">
            <form action="<?= BASEURL; ?>/admin/report" method="GET" class="row g-3 align-items-end">
                <div class="col-md-3 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control form-control-sm rounded-3" value="<?= htmlspecialchars($data['start_date']); ?>" required>
                </div>
                <div class="col-md-3 col-sm-6">
                    <label class="form-label small fw-bold text-muted mb-1">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control form-control-sm rounded-3" value="<?= htmlspecialchars($data['end_date']); ?>" required>
                </div>
                <div class="col-md-6 col-sm-12 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn btn-sm btn-primary rounded-pill px-4 fw-semibold shadow-sm">
                        <i class="bi bi-funnel-fill me-1"></i> Tampilkan
                    </button>
                    <!-- Shortcut Presets -->
                    <a href="<?= BASEURL; ?>/admin/report?start_date=<?= date('Y-m-d', strtotime('-6 days')); ?>&end_date=<?= date('Y-m-d'); ?>" class="btn btn-sm btn-light border rounded-pill px-3 text-muted">
                        1 Minggu Terakhir
                    </a>
                    <a href="<?= BASEURL; ?>/admin/report?start_date=<?= date('Y-m-01'); ?>&end_date=<?= date('Y-m-d'); ?>" class="btn btn-sm btn-light border rounded-pill px-3 text-muted">
                        Bulan Ini
                    </a>
                </div>
            </form>
        </div>

        <!-- Print-only Title -->
        <div class="d-none d-print-block text-center mb-4">
            <h2 class="fw-bold mb-1">Our UMKM - Laporan Penjualan</h2>
            <div class="text-muted">Periode: <?= date('d M Y', strtotime($data['start_date'])); ?> s/d <?= date('d M Y', strtotime($data['end_date'])); ?></div>
            <hr>
        </div>

        <!-- 4 Summary Metric Cards -->
        <div class="row g-4 mb-4">
            <!-- 1. Total Pendapatan -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Rp <?= number_format($data['summary']['total_revenue'] ?? 0, 0, ',', '.'); ?></h4>
                        <p class="text-muted small mb-0">Total Pendapatan (1 Minggu)</p>
                    </div>
                </div>
            </div>

            <!-- 2. Total Pesanan Berhasil -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0"><?= number_format($data['summary']['total_paid_orders'] ?? 0); ?></h4>
                        <p class="text-muted small mb-0">Pesanan Berhasil / Lunas</p>
                    </div>
                </div>
            </div>

            <!-- 3. Rata-rata Transaksi (AOV) -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-bar-chart-line-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0">Rp <?= number_format($data['aov'] ?? 0, 0, ',', '.'); ?></h4>
                        <p class="text-muted small mb-0">Rata-rata Nilai Order</p>
                    </div>
                </div>
            </div>

            <!-- 4. Total Porsi Terjual -->
            <div class="col-md-6 col-xl-3">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-box-seam-fill"></i>
                    </div>
                    <div>
                        <h4 class="fw-bold mb-0"><?= number_format($data['total_items_sold'] ?? 0); ?></h4>
                        <p class="text-muted small mb-0">Porsi / Item Terjual</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row Grafik & Kategori -->
        <div class="row g-4 mb-4">
            <!-- Grafik Tren Penjualan Harian -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h5 class="fw-bold text-dark mb-1">Tren Penjualan Harian</h5>
                            <div class="text-muted small">Grafik omzet harian selama 1 minggu</div>
                        </div>
                        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill fw-semibold">
                            <i class="bi bi-calendar-event me-1"></i> 7 Hari Terakhir
                        </span>
                    </div>
                    <div style="position: relative; height: 260px;">
                        <canvas id="dailySalesChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Breakdown Penjualan per Kategori -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white h-100">
                    <h5 class="fw-bold text-dark mb-1">Kategori Menu</h5>
                    <div class="text-muted small mb-4">Distribusi penjualan per kategori</div>

                    <?php if (!empty($data['category_sales'])) : ?>
                        <div class="d-flex flex-column gap-3">
                            <?php 
                                $catIcons = [
                                    'dish' => ['icon' => 'bi-egg-fried', 'color' => '#1d90ff', 'bg' => 'bg-primary-subtle'],
                                    'snaks' => ['icon' => 'bi-basket', 'color' => '#f59e0b', 'bg' => 'bg-warning-subtle'],
                                    'snack' => ['icon' => 'bi-basket', 'color' => '#f59e0b', 'bg' => 'bg-warning-subtle'],
                                    'drinks' => ['icon' => 'bi-cup-hot', 'color' => '#10c46e', 'bg' => 'bg-success-subtle'],
                                    'drink' => ['icon' => 'bi-cup-hot', 'color' => '#10c46e', 'bg' => 'bg-success-subtle'],
                                ];
                                $totalCatSales = array_sum(array_column($data['category_sales'], 'total_sales'));
                                foreach ($data['category_sales'] as $cat) : 
                                    $catKey = strtolower($cat['category_name']);
                                    $style = $catIcons[$catKey] ?? ['icon' => 'bi-grid', 'color' => '#64748b', 'bg' => 'bg-secondary-subtle'];
                                    $pct = ($totalCatSales > 0) ? round(($cat['total_sales'] / $totalCatSales) * 100) : 0;
                            ?>
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="p-2 rounded-circle <?= $style['bg']; ?>" style="color: <?= $style['color']; ?>; width: 32px; height: 32px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="bi <?= $style['icon']; ?>"></i>
                                            </span>
                                            <span class="fw-semibold text-capitalize small"><?= htmlspecialchars($cat['category_name']); ?></span>
                                        </div>
                                        <div class="text-end">
                                            <span class="fw-bold small">Rp <?= number_format($cat['total_sales'], 0, ',', '.'); ?></span>
                                            <span class="text-muted" style="font-size: 0.75rem;">(<?= $cat['total_qty']; ?> item &bull; <?= $pct; ?>%)</span>
                                        </div>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar rounded-pill" role="progressbar" style="width: <?= $pct; ?>%; background-color: <?= $style['color']; ?>;" aria-valuenow="<?= $pct; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else : ?>
                        <div class="text-center text-muted py-5 small">Belum ada penjualan kategori pada periode ini.</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Row Menu Terlaris -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">5 Menu Terlaris (Top Selling)</h5>
                    <div class="text-muted small">Menu dengan jumlah pembelian terbanyak selama 1 minggu</div>
                </div>
                <i class="bi bi-trophy-fill text-warning fs-4"></i>
            </div>

            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr class="text-muted small border-bottom">
                            <th width="60">Peringkat</th>
                            <th>Menu</th>
                            <th>Kategori</th>
                            <th>Harga Satuan</th>
                            <th class="text-center">Jumlah Terjual</th>
                            <th class="text-end">Total Omzet</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['top_products'])) : ?>
                            <?php $rank = 1; foreach ($data['top_products'] as $prod) : ?>
                                <tr>
                                    <td>
                                        <?php if ($rank === 1) : ?>
                                            <span class="badge bg-warning text-dark rounded-circle p-2" style="width: 28px; height: 28px;">1</span>
                                        <?php elseif ($rank === 2) : ?>
                                            <span class="badge bg-secondary text-white rounded-circle p-2" style="width: 28px; height: 28px;">2</span>
                                        <?php elseif ($rank === 3) : ?>
                                            <span class="badge rounded-circle p-2" style="width: 28px; height: 28px; background-color: #cd7f32; color: #fff;">3</span>
                                        <?php else : ?>
                                            <span class="badge bg-light text-muted border rounded-circle p-2" style="width: 28px; height: 28px;"><?= $rank; ?></span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <img src="<?= BASEURL; ?>/img/<?= htmlspecialchars($prod['image'] ?? 'default.jpg'); ?>" 
                                                 alt="<?= htmlspecialchars($prod['menu_name']); ?>" 
                                                 width="44" height="44" 
                                                 style="object-fit: cover; border-radius: 8px;">
                                            <div>
                                                <div class="fw-bold text-dark"><?= htmlspecialchars($prod['menu_name']); ?></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-1 text-capitalize">
                                            <?= htmlspecialchars($prod['category'] ?? '-'); ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">Rp <?= number_format($prod['price'] ?? 0, 0, ',', '.'); ?></td>
                                    <td class="text-center fw-bold text-primary">
                                        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 fs-6">
                                            <?= number_format($prod['total_qty']); ?> Porsi
                                        </span>
                                    </td>
                                    <td class="text-end fw-bold text-dark fs-6">
                                        Rp <?= number_format($prod['total_sales'], 0, ',', '.'); ?>
                                    </td>
                                </tr>
                            <?php $rank++; endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4 small">Belum ada data penjualan pada periode ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Tabel Riwayat Transaksi Lengkap -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1">Rincian Transaksi 1 Minggu</h5>
                    <div class="text-muted small">Daftar transaksi pesanan yang masuk pada rentang tanggal terpilih</div>
                </div>
                <span class="badge bg-light text-dark border rounded-pill px-3 py-2 fw-semibold">
                    Total: <?= count($data['transactions'] ?? []); ?> Transaksi
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" style="font-size: 0.85rem;">
                    <thead>
                        <tr class="text-muted small border-bottom">
                            <th width="50">No</th>
                            <th>Order ID</th>
                            <th>Waktu & Tanggal</th>
                            <th>Customer</th>
                            <th>Tipe</th>
                            <th>Metode Bayar</th>
                            <th class="text-end">Total Pembayaran</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['transactions'])) : ?>
                            <?php $no = 1; foreach ($data['transactions'] as $tx) : 
                                $statusNum = (int)$tx['status'];
                                if ($statusNum === 2) {
                                    $badge = '<span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Completed</span>';
                                } elseif ($statusNum === 1) {
                                    $badge = '<span class="badge bg-info-subtle text-info rounded-pill px-3 py-1">Process</span>';
                                } elseif ($statusNum === 3) {
                                    $badge = '<span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">Cancelled</span>';
                                } else {
                                    $badge = '<span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1">Pending</span>';
                                }
                            ?>
                                <tr>
                                    <td class="text-muted"><?= $no++; ?></td>
                                    <td>
                                        <span class="fw-bold text-primary">#<?= htmlspecialchars(substr($tx['id_order'], 0, 8)); ?></span>
                                    </td>
                                    <td class="text-muted">
                                        <?= date('d M Y, H:i', strtotime($tx['created_date'])); ?>
                                    </td>
                                    <td class="fw-bold text-dark"><?= htmlspecialchars($tx['customer_name']); ?></td>
                                    <td>
                                        <span class="badge bg-light text-secondary border rounded-pill px-2 py-1">
                                            <?= htmlspecialchars($tx['order_type'] ?? 'Dine In'); ?>
                                        </span>
                                    </td>
                                    <td class="text-uppercase small fw-semibold text-secondary">
                                        <?= htmlspecialchars($tx['payment_method'] ?? 'QRIS'); ?>
                                    </td>
                                    <td class="text-end fw-bold text-dark">
                                        Rp <?= number_format($tx['total_payment'] ?? 0, 0, ',', '.'); ?>
                                    </td>
                                    <td class="text-center"><?= $badge; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="8" class="text-center text-muted py-5">Tidak ada riwayat transaksi pada rentang tanggal ini.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</div>

<!-- Chart.js CDN untuk Grafik -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const ctx = document.getElementById('dailySalesChart');
    if (!ctx) return;

    const labels = <?= json_encode($data['chart_labels']); ?>;
    const revenues = <?= json_encode($data['chart_revenues']); ?>;
    const orders = <?= json_encode($data['chart_orders']); ?>;

    const gradient = ctx.getContext('2d').createLinearGradient(0, 0, 0, 260);
    gradient.addColorStop(0, 'rgba(29, 144, 255, 0.35)');
    gradient.addColorStop(1, 'rgba(29, 144, 255, 0.0)');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Omzet Penjualan (Rp)',
                    data: revenues,
                    borderColor: '#1d90ff',
                    borderWidth: 3,
                    backgroundColor: gradient,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#1d90ff',
                    pointRadius: 5,
                    pointHoverRadius: 7,
                    yAxisID: 'y'
                },
                {
                    label: 'Jumlah Order',
                    data: orders,
                    borderColor: '#10c46e',
                    backgroundColor: '#10c46e',
                    borderWidth: 2,
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.35,
                    pointBackgroundColor: '#10c46e',
                    pointRadius: 4,
                    yAxisID: 'y1'
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        boxWidth: 14,
                        font: { family: 'Poppins', size: 12 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            if (context.dataset.yAxisID === 'y') {
                                return 'Omzet: Rp ' + parseInt(context.raw).toLocaleString('id-ID');
                            }
                            return 'Pesanan: ' + context.raw + ' Order';
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { family: 'Poppins', size: 11 } }
                },
                y: {
                    type: 'linear',
                    display: true,
                    position: 'left',
                    grid: { color: '#f1f5f9' },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return (value / 1000000) + ' Jt';
                            if (value >= 1000) return (value / 1000) + ' Rb';
                            return value;
                        },
                        font: { family: 'Poppins', size: 11 }
                    }
                },
                y1: {
                    type: 'linear',
                    display: true,
                    position: 'right',
                    grid: { drawOnChartArea: false },
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        font: { family: 'Poppins', size: 11 }
                    }
                }
            }
        }
    });
});
</script>
