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
                <li><a href="<?= BASEURL; ?>/admin/setting" class="active"><i class="bi bi-gear-fill"></i> Setting</a></li>
                <li><a href="<?= BASEURL; ?>/auth/logout" class="text-danger" onclick="return confirm('Yakin ingin logout?');"><i class="bi bi-box-arrow-right"></i> Logout</a></li>
            </ul>
        </div>
    </div>

    <!-- Main Content Area -->
    <div class="admin-content">
        <!-- Top Navbar Admin -->
        <div class="admin-topbar mb-4">
            <div>
                <h4 class="fw-bold text-dark mb-0">Pengaturan Data Diri Staf</h4>
                <div class="text-muted small">Lengkapi informasi identitas, kepegawaian, dan kontak akun Anda</div>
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
                            <a class="dropdown-item py-2 active" href="<?= BASEURL; ?>/admin/setting">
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

        <!-- Alert Notifikasi -->
        <?php if (!empty($_SESSION['profile_success'])) : ?>
        <div class="alert alert-success alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-check-circle-fill fs-5 text-success me-2"></i>
            <div><?= htmlspecialchars($_SESSION['profile_success']); ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['profile_success']); ?>
        <?php endif; ?>

        <?php if (!empty($_SESSION['profile_error'])) : ?>
        <div class="alert alert-danger alert-dismissible fade show rounded-4 border-0 shadow-sm d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill fs-5 text-danger me-2"></i>
            <div><?= htmlspecialchars($_SESSION['profile_error']); ?></div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        <?php unset($_SESSION['profile_error']); ?>
        <?php endif; ?>

        <!-- Form Lengkapi Data Diri -->
        <div class="row g-4">
            <!-- Kolom Kiri: Kartu Ringkasan Profil -->
            <div class="col-lg-4">
                <div class="card border-0 rounded-4 shadow-sm p-4 text-center bg-white h-100">
                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3 shadow" 
                         style="width: 88px; height: 88px; font-size: 2.2rem; font-weight: 700;">
                        <?= htmlspecialchars(substr($data['staff']['staff_name'] ?? 'S', 0, 1)); ?>
                    </div>
                    <h5 class="fw-bold mb-1 text-dark"><?= htmlspecialchars($data['staff']['staff_name'] ?? 'Staff'); ?></h5>
                    <p class="text-muted small mb-2"><?= htmlspecialchars($data['staff']['email'] ?? '-'); ?></p>
                    
                    <div class="d-flex justify-content-center gap-2 mb-3">
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3 py-2 small fw-bold">
                            <i class="bi bi-shield-check me-1"></i> <?= htmlspecialchars($data['staff']['role'] ?? 'Staff'); ?>
                        </span>
                        <span class="badge bg-light text-secondary border rounded-pill px-3 py-2 small">
                            ID: SF<?= str_pad($data['staff']['id_staff'] ?? 1, 3, '0', STR_PAD_LEFT); ?>
                        </span>
                    </div>

                    <hr class="my-3 text-muted">

                    <div class="text-start small">
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                            <span class="text-muted"><i class="bi bi-card-heading me-2 text-primary"></i> NIK:</span>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($data['staff']['nik'] ?: 'Belum diisi'); ?></span>
                        </div>
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                            <span class="text-muted"><i class="bi bi-gender-ambiguous me-2 text-primary"></i> Jenis Kelamin:</span>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($data['staff']['jenis_kelamin'] ?: 'Belum dipilih'); ?></span>
                        </div>
                        <div class="mb-2 d-flex align-items-center justify-content-between">
                            <span class="text-muted"><i class="bi bi-telephone me-2 text-primary"></i> Telepon:</span>
                            <span class="fw-bold text-dark"><?= htmlspecialchars($data['staff']['phone_number'] ?: 'Belum diisi'); ?></span>
                        </div>
                        <div class="mb-0">
                            <span class="text-muted d-block mb-1"><i class="bi bi-geo-alt me-2 text-primary"></i> Alamat:</span>
                            <span class="fw-semibold text-dark d-block ps-4"><?= nl2br(htmlspecialchars($data['staff']['alamat'] ?: 'Belum diisi')); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Lengkapi Data Diri -->
            <div class="col-lg-8">
                <div class="card border-0 rounded-4 shadow-sm p-4 bg-white">
                    <div class="d-flex align-items-center justify-content-between pb-3 mb-4 border-bottom">
                        <div>
                            <h5 class="fw-bold text-dark mb-0">Data Diri</h5>
                            <span class="text-muted small">Silakan lengkapi Data diri </span>
                        </div>
                    </div>

                    <form action="<?= BASEURL; ?>/admin/updateProfile" method="POST">
                        <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?? ''; ?>">

                        <div class="row g-3 mb-4">
                            <!-- NOMOR INDUK KARYAWAN (NIK) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">
                                    <i class="bi bi-card-heading text-primary me-1"></i> NOMOR INDUK KARYAWAN (NIK) <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control rounded-3 py-2" name="nik" 
                                       value="<?= htmlspecialchars($data['staff']['nik'] ?? ''); ?>" 
                                       placeholder="Contoh: NIK-2026-001 atau 320123456789" required>
                                <div class="form-text small text-muted">Nomor induk resmi karyawan di UMKM.</div>
                            </div>

                            <!-- JENIS KELAMIN -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">
                                    <i class="bi bi-gender-ambiguous text-primary me-1"></i> JENIS KELAMIN <span class="text-danger">*</span>
                                </label>
                                <select class="form-select rounded-3 py-2" name="jenis_kelamin" required>
                                    <option value="" disabled <?= empty($data['staff']['jenis_kelamin']) ? 'selected' : ''; ?>>-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki" <?= ($data['staff']['jenis_kelamin'] ?? '') === 'Laki-laki' ? 'selected' : ''; ?>>Laki-laki</option>
                                    <option value="Perempuan" <?= ($data['staff']['jenis_kelamin'] ?? '') === 'Perempuan' ? 'selected' : ''; ?>>Perempuan</option>
                                </select>
                                <div class="form-text small text-muted">Pilih jenis kelamin sesuai data identitas.</div>
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- NAMA LENGKAP -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">
                                    <i class="bi bi-person text-primary me-1"></i> Nama Lengkap <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control rounded-3 py-2" name="staff_name" 
                                       value="<?= htmlspecialchars($data['staff']['staff_name'] ?? ''); ?>" 
                                       placeholder="Nama lengkap Anda..." required>
                            </div>

                            <!-- NOMOR TELEPON / WHATSAPP -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-dark">
                                    <i class="bi bi-telephone text-primary me-1"></i> Nomor Telepon / WhatsApp
                                </label>
                                <input type="tel" class="form-control rounded-3 py-2" name="phone_number" 
                                       value="<?= htmlspecialchars($data['staff']['phone_number'] ?? ''); ?>" 
                                       placeholder="Contoh: 081234567890">
                            </div>
                        </div>

                        <!-- ALAMAT LENGKAP -->
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-dark">
                                <i class="bi bi-geo-alt text-primary me-1"></i> ALAMAT LENGKAP <span class="text-danger">*</span>
                            </label>
                            <textarea class="form-control rounded-3" name="alamat" rows="3" 
                                      placeholder="Masukkan alamat domisili lengkap (nama jalan, RT/RW, kelurahan, kecamatan, kota/kabupaten, kode pos)..." required><?= htmlspecialchars($data['staff']['alamat'] ?? ''); ?></textarea>
                            <div class="form-text small text-muted">Alamat domisili staf.</div>
                        </div>

                        <div class="row g-3 mb-4">
                            <!-- EMAIL (READONLY) -->
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-secondary">
                                    <i class="bi bi-envelope text-muted me-1"></i> Email Akun (Login)
                                </label>
                                <input type="email" class="form-control rounded-3 bg-light text-muted py-2" 
                                       value="<?= htmlspecialchars($data['staff']['email'] ?? ''); ?>" disabled readonly>
                                <div class="form-text small text-muted">Email adalah identitas login utama akun Anda.</div>
                            </div>
                        <div class="d-flex align-items-center gap-3 pt-3 border-top">
                            <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Data Diri
                            </button>
                            <a href="<?= BASEURL; ?>/admin" class="btn btn-light rounded-pill px-4 py-2">
                                Batal / Dashboard
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
