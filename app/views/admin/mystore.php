<div class="admin-wrapper">
    <!-- Sidebar -->
    <div class="admin-sidebar">
        <h2 class="sidebar-brand">SeloApp</h2>
        <ul class="sidebar-menu">
            <li><a href="<?= BASEURL; ?>/admin"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
            <li><a href="<?= BASEURL; ?>/admin/mystore" class="active"><i class="bi bi-shop"></i> My Store</a></li>
            <li><a href="<?= BASEURL; ?>/admin/report"><i class="bi bi-pie-chart-fill"></i> Report</a></li>
            <li><a href="<?= BASEURL; ?>/admin/team"><i class="bi bi-people-fill"></i> Team</a></li>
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
                <span class="fw-bold text-secondary">My store</span>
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

        <!-- Tombol Tambah Menu -->
        <?php if ($data['current_user']['role'] === 'Admin') : ?>
        <div class="mb-4">
            <button class="btn-add-menu shadow-sm" data-bs-toggle="modal" data-bs-target="#formModal">
                <i class="bi bi-plus-lg me-1"></i> Add Menu
            </button>
        </div>
        <?php endif; ?>

        <!-- Tabel Produk My Store -->
        <div class="store-table table-responsive">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Picture</th>
                        <th>Price</th>
                        <?php if ($data['current_user']['role'] === 'Admin') : ?>
                        <th class="text-center">Action</th>
                        <?php endif; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($data['menu'] as $mn) : ?>
                    <tr>
                        <td><?= htmlspecialchars(str_starts_with((string)($mn['id_menu'] ?? ''), 'M') ? $mn['id_menu'] : 'M' . str_pad($mn['id_menu'] ?? 1, 3, '0', STR_PAD_LEFT)); ?></td>
                        <td class="fw-bold"><?= htmlspecialchars($mn['menu_name'] ?? ''); ?></td>
                        <td><?= htmlspecialchars(ucfirst($mn['category'] ?? 'Dish')); ?></td>
                        
                        <td>
                            <img src="<?= BASEURL; ?>/img/<?= htmlspecialchars($mn['image'] ?? 'default.jpg'); ?>" width="50" height="50" style="object-fit: cover; border-radius: 8px;">
                        </td>
                        <td class="fw-bold">Rp <?= number_format($mn['price'] ?? 0, 0, ',', '.'); ?></td>
                        
                        <?php if ($data['current_user']['role'] === 'Admin') : ?>
                        <td class="text-center">
                            <a href="#" class="btn-edit-action text-decoration-none me-2 tampilModalUbah" data-id="<?= htmlspecialchars($mn['id_menu']); ?>">Edit</a>
                            <a href="<?= BASEURL; ?>/admin/hapus/<?= htmlspecialchars($mn['id_menu']); ?>?csrf_token=<?= $data['csrf_token'] ?? ''; ?>" class="btn-delete-action text-decoration-none" onclick="return confirm('Yakin ingin menghapus menu ini?');">Delete</a>
                        </td>
                        <?php endif; ?>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Menu -->
<div class="modal fade" id="formModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content border-0 rounded-4 p-3">
      <div class="modal-header border-0">
        <h5 class="modal-title fw-bold">Tambah Menu Baru</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= BASEURL; ?>/admin/tambah" method="POST" enctype="multipart/form-data">
          <input type="hidden" name="csrf_token" value="<?= $data['csrf_token'] ?? ''; ?>">
          <input type="hidden" name="id_menu" id="id_menu">
          <div class="modal-body">
              <div class="mb-3">
                  <label class="form-label small fw-bold">Nama Menu</label>
                  <input type="text" class="form-control" name="menu_name" id="menu_name" required>
              </div>
              <div class="mb-3">
                  <label class="form-label small fw-bold">Kategori</label>
                  <select class="form-control" name="category" id="category">
                      <option value="dish">Dish</option>
                      <option value="snaks">Snaks</option>
                      <option value="drinks">Drinks</option>
                  </select>
              </div>

              <!-- TAMBAHAN DESKRIPSI -->
              <div class="mb-3">
                  <label class="form-label small fw-bold">Deskripsi</label>
                  <textarea class="form-control" name="description" id="description" rows="2" placeholder="Masukkan deskripsi menu..."></textarea>
              </div>

              <div class="mb-3">
                  <label class="form-label small fw-bold">Harga (Rp)</label>
                  <input type="number" class="form-control" name="price" id="price" required>
              </div>
              <div class="mb-3">
                  <label class="form-label small fw-bold">Modal (Cost)</label>
                  <input type="number" class="form-control" name="cost" id="cost" value="0">
              </div>
             <div class="mb-3">
                <label class="form-label small fw-bold">Unggah Gambar Menu</label>
                <!-- Ubah type menjadi "file" agar bisa memilih gambar dari komputer -->
                <input type="file" class="form-control" name="image" id="image" accept="image/*">
            </div>
          </div>
          <div class="modal-footer border-0">
              <button type="submit" class="btn btn-primary rounded-pill px-4">Simpan Menu</button>
          </div>
      </form>
    </div>
  </div>
</div>
<script src="<?= BASEURL; ?>/js/admin.js"></script>