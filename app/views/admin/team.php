<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <h2 class="sidebar-brand">SeloApp</h2>
        <ul class="sidebar-menu">
            <li><a href="<?= BASEURL; ?>/admin"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
            <li><a href="<?= BASEURL; ?>/admin/mystore"><i class="bi bi-shop"></i> My Store</a></li>
            <li><a href="<?= BASEURL; ?>/admin/report"><i class="bi bi-pie-chart-fill"></i> Report</a></li>
            <li><a href="<?= BASEURL; ?>/admin/team" class="active"><i class="bi bi-people-fill"></i> Team</a></li>
        </ul>
        <div class="mt-auto">
            <ul class="sidebar-menu mb-0">
                <li><a href="<?= BASEURL; ?>/admin/setting"><i class="bi bi-gear-fill"></i> Setting</a></li>
                <li><a href="<?= BASEURL; ?>/auth/logout" class="text-danger" onclick="return confirm('Yakin ingin logout?');"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <!-- Top Bar -->
        <div class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <i class="bi bi-list fs-4"></i>
                <span class="fw-bold text-secondary">Team</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <input type="text" class="form-control admin-search" placeholder="Search...">
                <i class="bi bi-bell fs-5 text-muted"></i>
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


        <!-- Tabel Team -->
        <div class="store-table table-responsive mt-4 p-4 bg-white rounded-4 shadow-sm">
            <table class="table align-middle mb-0">
                <thead>
                    <tr class="text-center">
                        <th width="80"><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">No</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Staff Id</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Name</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Email</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Telephone</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Role</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Status</span></th>
                        <th><span class="badge bg-light text-secondary rounded-pill px-3 py-2 w-100">Action</span></th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    <?php $no = 1; foreach($data['staff'] as $st) : ?>
                    <tr class="staff-row" 
                        data-id="<?= $st['id_staff']; ?>"
                        data-name="<?= htmlspecialchars($st['staff_name'] ?? ''); ?>"
                        data-email="<?= htmlspecialchars($st['email'] ?? ''); ?>"
                        data-phone="<?= htmlspecialchars($st['phone_number'] ?? ''); ?>"
                        data-nik="<?= htmlspecialchars($st['nik'] ?? ''); ?>"
                        data-gender="<?= htmlspecialchars($st['jenis_kelamin'] ?? ''); ?>"
                        data-address="<?= htmlspecialchars($st['alamat'] ?? ''); ?>"
                        data-role="<?= htmlspecialchars($st['role'] ?? 'Staff'); ?>"
                        data-is-me="<?= $st['id_staff'] == $data['current_user']['id_staff'] ? '1' : '0'; ?>"
                        <?= $data['current_user']['role'] === 'Admin' ? 'style="cursor: pointer;"' : ''; ?>>
                        <td><?= str_pad($no++, 3, '0', STR_PAD_LEFT); ?></td>
                        <td class="fw-bold">
                            <span class="text-primary text-decoration-underline staff-click-target">
                                <?= !empty($st['nik']) ? htmlspecialchars($st['nik']) : 'SF' . str_pad($st['id_staff'], 3, '0', STR_PAD_LEFT); ?>
                            </span>
                        </td>
                        <td>
                            <span class="fw-semibold text-dark staff-click-target">
                                <?= htmlspecialchars($st['staff_name']); ?>
                            </span>
                            <?= $st['id_staff'] == $data['current_user']['id_staff'] ? '<span class="badge bg-primary-subtle text-primary ms-1">you</span>' : ''; ?>
                        </td>
                        <td><?= htmlspecialchars($st['email']); ?></td>
                        <td><?= htmlspecialchars($st['phone_number'] ?: '-'); ?></td>
                        <td onclick="event.stopPropagation();">
                            <?php if ($data['current_user']['role'] === 'Admin' && $st['id_staff'] != $data['current_user']['id_staff']) : ?>
                            <form action="<?= BASEURL; ?>/admin/team" method="post" class="d-inline">
                                <input type="hidden" name="action" value="update_role">
                                <input type="hidden" name="id_staff" value="<?= $st['id_staff']; ?>">
                                <select name="role" class="form-select form-select-sm rounded-pill px-3" onchange="this.form.submit()">
                                    <option value="Staff" <?= $st['role'] === 'Staff' ? 'selected' : ''; ?>>Staff</option>
                                    <option value="Admin" <?= $st['role'] === 'Admin' ? 'selected' : ''; ?>>Admin</option>
                                </select>
                            </form>
                            <?php else : ?>
                            <span class="badge bg-light text-secondary rounded-pill px-3 py-2"><?= $st['role']; ?></span>
                            <?php endif; ?>
                        </td>
                        <td><span class="badge bg-success rounded-pill px-3 py-2">Active</span></td>
                        <td onclick="event.stopPropagation();">
                            <div class="d-flex align-items-center justify-content-center gap-1">
                                <!-- Tombol Lihat Detail Data Diri (Hanya Admin) -->
                                <?php if ($data['current_user']['role'] === 'Admin') : ?>
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 btn-view-staff"
                                        data-id="<?= $st['id_staff']; ?>"
                                        data-name="<?= htmlspecialchars($st['staff_name'] ?? ''); ?>"
                                        data-email="<?= htmlspecialchars($st['email'] ?? ''); ?>"
                                        data-phone="<?= htmlspecialchars($st['phone_number'] ?? ''); ?>"
                                        data-nik="<?= htmlspecialchars($st['nik'] ?? ''); ?>"
                                        data-gender="<?= htmlspecialchars($st['jenis_kelamin'] ?? ''); ?>"
                                        data-address="<?= htmlspecialchars($st['alamat'] ?? ''); ?>"
                                        data-role="<?= htmlspecialchars($st['role'] ?? 'Staff'); ?>"
                                        data-is-me="<?= $st['id_staff'] == $data['current_user']['id_staff'] ? '1' : '0'; ?>">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </button>
                                <?php endif; ?>

                                <?php if ($data['current_user']['role'] === 'Admin' && $st['id_staff'] != $data['current_user']['id_staff']) : ?>
                                <a href="<?= BASEURL; ?>/admin/removeStaff/<?= $st['id_staff']; ?>" class="btn btn-danger btn-sm rounded-pill px-3" onclick="return confirm('Yakin ingin menghapus staff ini?');">Remove</a>
                                <?php elseif ($st['id_staff'] == $data['current_user']['id_staff']) : ?>
                                <a href="<?= BASEURL; ?>/admin/setting" class="btn btn-light btn-sm rounded-pill px-3 border">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <?php else : ?>
                                <button class="btn btn-secondary btn-sm rounded-pill px-3" disabled>Remove</button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Detail Data Diri Staf (Hanya Admin) -->
<?php if ($data['current_user']['role'] === 'Admin') : ?>
<div class="modal fade" id="staffDetailModal" tabindex="-1" aria-labelledby="staffDetailModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow p-3">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="staffDetailModalLabel">
                    <i class="bi bi-person-lines-fill text-primary me-2"></i> Detail Data Diri Staf
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-3">
                <!-- Header Profil Staf -->
                <div class="d-flex align-items-center gap-3 p-3 bg-light rounded-4 mb-3">
                    <div id="modalStaffAvatar" class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" 
                         style="width: 58px; height: 58px; font-size: 1.5rem; font-weight: 700;">
                        S
                    </div>
                    <div class="flex-grow-1">
                        <h5 id="modalStaffName" class="fw-bold mb-1 text-dark">-</h5>
                        <div id="modalStaffEmail" class="text-muted small mb-1">-</div>
                        <div class="d-flex gap-2">
                            <span id="modalStaffRoleBadge" class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-1 small fw-bold">
                                Staff
                            </span>
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1 small fw-bold">
                                Active
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Data Diri Lengkap -->
                <div class="card border-0 bg-white rounded-4 shadow-sm p-3">
                    <div class="row g-3">
                        <!-- NOMOR INDUK KARYAWAN (NIK) -->
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">
                                <i class="bi bi-card-heading text-primary me-1"></i> NOMOR INDUK KARYAWAN
                            </div>
                            <div id="modalStaffNik" class="fw-bold text-dark fs-6">-</div>
                        </div>

                        <!-- JENIS KELAMIN -->
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">
                                <i class="bi bi-gender-ambiguous text-primary me-1"></i> Jenis Kelamin
                            </div>
                            <div id="modalStaffGender" class="fw-bold text-dark fs-6">-</div>
                        </div>

                        <!-- NOMOR TELEPON -->
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">
                                <i class="bi bi-telephone text-primary me-1"></i> Telepon / WhatsApp
                            </div>
                            <div id="modalStaffPhone" class="fw-semibold text-dark">-</div>
                        </div>

                        <!-- ID STAFF SISTEM -->
                        <div class="col-sm-6">
                            <div class="text-muted small mb-1">
                                <i class="bi bi-hash text-primary me-1"></i> Staff ID Sistem
                            </div>
                            <div id="modalStaffIdSys" class="fw-semibold text-dark">-</div>
                        </div>

                        <!-- ALAMAT LENGKAP -->
                        <div class="col-12">
                            <div class="text-muted small mb-1">
                                <i class="bi bi-geo-alt text-primary me-1"></i> Alamat Lengkap
                            </div>
                            <div id="modalStaffAddress" class="fw-semibold text-dark p-3 bg-light rounded-3" style="min-height: 50px;">-</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0 d-flex justify-content-between">
                <div id="modalStaffEditAction"></div>
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<?php endif; ?>

<script src="<?= BASEURL; ?>/js/admin.js"></script>
