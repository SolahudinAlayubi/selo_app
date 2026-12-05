<div class="admin-wrapper">
    <!-- Sidebar Admin -->
    <div class="admin-sidebar">
        <div>
            <h2 class="sidebar-brand">SeloApp</h2>
            <ul class="sidebar-menu">
                <li><a href="<?= BASEURL; ?>/admin"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                <li><a href="<?= BASEURL; ?>/admin/mystore"><i class="bi bi-shop"></i> My Store</a></li>
                <li><a href="<?= BASEURL; ?>/admin/report"><i class="bi bi-pie-chart-fill"></i> Report</a></li>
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
        <div class="admin-topbar">
            <div class="fw-bold fs-5 text-dark">Dashboard</div>
            <div class="d-flex align-items-center gap-3">
                <input type="text" class="form-control admin-search" placeholder="Search...">
                
                <!-- Notification Bell -->
                <div class="dropdown">
                    <div class="position-relative" id="notificationBell" data-bs-toggle="dropdown" aria-expanded="false" style="cursor: pointer;">
                        <i class="bi bi-bell fs-5 text-muted"></i>
                        <span id="notificationCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none" style="font-size: 0.6rem;">0</span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end notification-dropdown border-0 shadow rounded-4 p-0" aria-labelledby="notificationBell">
                        <li class="p-3 border-bottom fw-bold">Notifikasi Pesanan</li>
                        <div id="notificationList">
                            <li class="p-3 text-muted small text-center">Belum ada notifikasi</li>
                        </div>
                    </ul>
                </div>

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

        <!-- Stat Cards Area -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-success-subtle text-success">
                        <i class="bi bi-bag-check-fill"></i>
                    </div>
                    <div>
                        <!-- Menampilkan Total New Order  -->
                        <h3 class="fw-bold mb-0" id="stat-total-orders"><?= $data['total_orders']; ?></h3>
                        <p class="text-muted small mb-0" >New Order</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-warning-subtle text-warning">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <!-- Menampilkan Total Customer  -->
                        <h3 class="fw-bold mb-0" id="stat-total-customers"><?= $data['total_customers']; ?></h3>
                        <p class="text-muted small mb-0">Customer</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon bg-info-subtle text-info">
                        <i class="bi bi-wallet2"></i>
                    </div>
                    <div>
                        <!-- Menampilkan Total Sales / Pendapatan  -->
                        <h3 class="fw-bold mb-0" id="stat-total-sales">Rp <?= number_format($data['total_sales'], 0, ',', '.'); ?></h3>
                        <p class="text-muted small mb-0">Total Sales</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Billing Queue Section -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-white">
            <h4 class="fw-bold mb-3 text-dark">Billing Queue</h4>
            
            <!-- Filter Status Tabs -->
            <div class="d-flex gap-2 mb-4 overflow-auto pb-1" id="billingFilterTabs">
                <button class="btn btn-sm btn-primary rounded-pill px-4 fw-bold filter-btn" data-filter="all">All</button>
                <button class="btn btn-sm btn-light rounded-pill px-4 text-muted filter-btn" data-filter="pending">Pending</button>
                <button class="btn btn-sm btn-light rounded-pill px-4 text-muted filter-btn" data-filter="process">Process</button>
                <button class="btn btn-sm btn-light rounded-pill px-4 text-muted filter-btn" data-filter="completed">Completed</button>
                <button class="btn btn-sm btn-light rounded-pill px-4 text-muted filter-btn" data-filter="cancelled">Cancelled</button>
            </div>

            <!-- Daftar Antrean Pesanan -->
            <div class="d-flex flex-column gap-3" id="billingQueueList">
                <?php if (!empty($data['orders'])): ?>
                    <?php foreach ($data['orders'] as $ord): ?>
                        <?php 
                            $statusNum = (int)$ord['status'];
                            $filterStatus = 'pending'; // Default
                            $statusText = 'Pending';
                            $badgeClass = 'bg-warning-subtle text-warning';
                            
                            if ($statusNum === 2) {
                                $filterStatus = 'completed';
                                $statusText = 'Completed';
                                $badgeClass = 'bg-success-subtle text-success';
                            } elseif ($statusNum === 1) {
                                $filterStatus = 'process';
                                $statusText = 'Process';
                                $badgeClass = 'bg-info-subtle text-info';
                            } elseif ($statusNum === 3) {
                                $filterStatus = 'cancelled';
                                $statusText = 'Cancelled';
                                $badgeClass = 'bg-danger-subtle text-danger';
                            }
                        ?>
                        <!-- Tambahkan class 'queue-item' dan atribut 'data-status' -->
                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom queue-item" data-status="<?= $filterStatus; ?>">
                            <div>
                                <h6 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($ord['customer_name']); ?></h6>
                                <div class="text-muted" style="font-size: 0.8rem;">
                                    Order Id : <span class="fw-semibold">#<?= htmlspecialchars(substr($ord['id_order'], 0, 8)); ?></span> | 
                                    Order Type : <span class="fw-semibold"><?= htmlspecialchars($ord['order_type'] ?? '-'); ?></span>
                                </div>
                                <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                    <?= date('D, M d Y H:i', strtotime($ord['created_date'])); ?>
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="fw-bold fs-6 text-dark mb-1">Rp <?= number_format($ord['total_payment'], 0, ',', '.'); ?></div>
                                <div class="d-flex align-items-center gap-2 justify-content-end">
                                    <span class="badge <?= $badgeClass; ?> px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">
                                        <?= $statusText; ?>
                                    </span>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="showDetail('<?= $ord['id_order']; ?>', <?= $statusNum; ?>)" title="Lihat Detail">
                                        Detail
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    
                    <!-- Pesan kosong jika filter tidak menemukan data -->
                    <div id="noQueueMessage" class="text-center text-muted py-4 d-none" style="font-size: 0.85rem;">Tidak ada pesanan dengan status tersebut.</div>
                    
                <?php else: ?>
                    <div class="text-center text-muted py-4" style="font-size: 0.85rem;">Belum ada antrean pesanan masuk.</div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- Modal Detail Pesanan -->
<div class="modal fade" id="orderDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-header border-0 p-4 pb-0">
                <h5 class="fw-bold">Detail Pesanan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="orderInfo" class="mb-4">
                    <!-- Diisi JS -->
                </div>
                <div class="table-responsive">
                    <table class="table table-sm border-0">
                        <thead>
                            <tr class="text-muted small">
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                            </tr>
                        </thead>
                        <tbody id="orderItemsBody">
                            <!-- Diisi JS -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0" id="modalFooter">
                <!-- Diisi JS -->
            </div>
        </div>
    </div>
</div>

<script>
    console.log("BASEURL:", '<?= BASEURL; ?>');
</script>
<script src="<?= BASEURL; ?>/js/admin.js"></script>