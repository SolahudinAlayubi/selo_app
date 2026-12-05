<?php 
    $total_semua = count($data['menu']);
    $total_dish = 0; $total_snack = 0; $total_drink = 0;
    
    foreach($data['menu'] as $m) {
        $kat = strtolower($m['category'] ?? '');
        if($kat == 'dish') $total_dish++;
        elseif($kat == 'snaks' || $kat == 'snack') $total_snack++;
        elseif($kat == 'drinks' || $kat == 'drink') $total_drink++;
    }
?>

<div class="container-fluid px-4 py-4 main-content-wrapper" id="mainContent">
    <div class="header-section">
        <!-- Header Area -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="brand-title mb-0">Jule Store</h1>
            <div class="d-flex gap-3 align-items-center">
                <div class="top-badge">
                    <i class="bi bi-calendar4 me-2"></i><span id="liveDate">Memuat...</span>
                </div>
                <div class="top-badge">
                    <i class="bi bi-clock me-2"></i><span id="liveClock">Memuat...</span>
                </div>
                <button class="btn-cancel" onclick="window.location.reload();">Cancel Order</button>
            </div>
        </div>

        <!-- Category Area -->
        <div class="d-flex gap-3 mb-4 overflow-auto pb-1" id="categoryContainer">
            <div class="cat-card active" data-filter="all">
                <div class="cat-icon"><i class="bi bi-cup-straw"></i></div>
                <div class="cat-title">All Menu</div>
                <div class="cat-items"><?= $total_semua; ?> Items</div>
            </div>
            <div class="cat-card" data-filter="dish">
                <div class="cat-icon"><i class="bi bi-egg-fried"></i></div>
                <div class="cat-title">Dish</div>
                <div class="cat-items"><?= $total_dish; ?> Items</div>
            </div>
            <div class="cat-card" data-filter="snaks">
                <div class="cat-icon"><i class="bi bi-basket"></i></div>
                <div class="cat-title">Snaks</div>
                <div class="cat-items"><?= $total_snack; ?> Items</div>
            </div>
            <div class="cat-card" data-filter="drinks">
                <div class="cat-icon"><i class="bi bi-cup-hot"></i></div>
                <div class="cat-title">Drinks</div>
                <div class="cat-items"><?= $total_drink; ?> Items</div>
            </div>
        </div>

        <!-- Search Area -->
        <div class="mb-4">
            <input type="text" id="searchInput" class="form-control search-bar w-100" placeholder="Search something on your mind ...">
        </div>
    </div>

<!-- Product Grid Area -->
    <div class="row row-cols-2 row-cols-md-4 row-cols-xl-5 g-3" id="productGrid">
        <?php foreach( $data['menu'] as $mn ) : 
            $kategori_item = strtolower($mn['category'] ?? 'all');
        ?>
        <div class="col menu-item" data-category="<?= $kategori_item; ?>">
            
            <div class="prod-card d-flex flex-column">
                
                <!-- BAGIAN ATAS KARTU: Hanya ini yang bisa diklik untuk membuka Modal -->
                <div style="cursor: pointer;"
                     data-bs-toggle="modal" 
                     data-bs-target="#productModal"
                     data-name="<?= htmlspecialchars($mn['menu_name'] ?? ''); ?>"
                     data-desc="<?= htmlspecialchars($mn['description'] ?? 'Tidak ada deskripsi untuk menu ini.'); ?>"
                     data-img="<?= BASEURL; ?>/img/<?= htmlspecialchars($mn['image'] ?? 'default.jpg'); ?>">
                    
                    <div class="prod-img-box">
                        <img src="<?= BASEURL; ?>/img/<?= htmlspecialchars($mn['image'] ?? 'default.jpg'); ?>" alt="<?= htmlspecialchars($mn['menu_name'] ?? ''); ?>">
                    </div>
                    <div class="prod-title text-truncate menu-name" title="<?= htmlspecialchars($mn['menu_name'] ?? ''); ?>">
                        <?= htmlspecialchars($mn['menu_name'] ?? ''); ?>
                    </div>
                </div>

                <!-- BAGIAN BAWAH KARTU: Harga dan Tombol Tambah -->
                <div class="d-flex justify-content-between align-items-center mt-2 px-2 pb-2">
                    <div class="prod-price" style="font-weight: 600; color: #333;">
                        Rp <?= number_format($mn['price'] ?? 0, 0, ',', '.'); ?>
                    </div>
                    <div class="prod-action-area" data-nama="<?= htmlspecialchars($mn['menu_name'] ?? ''); ?>" data-harga="<?= $mn['price'] ?? 0; ?>">
                        <button class="btn-add-initial btn btn-primary btn-sm rounded-pill" onclick="tambahAwal(this)">
                            + Tambah
                        </button>
                        <div class="qty-control-inline d-none">
                            <button type="button" class="btn btn-sm btn-outline-primary rounded-circle" onclick="ubahQtyInline(this, -1)">-</button>
                            <span class="qty-number mx-2">0</span>
                            <button type="button" class="btn btn-sm btn-primary rounded-circle" onclick="ubahQtyInline(this, 1)">+</button>
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
        <?php endforeach; ?>
    </div>


<!-- SIDEBAR KERANJANG -->
    <div id="cartSidebar" class="cart-sidebar shadow d-flex flex-column">
        <div class="cart-header text-center mb-3 position-relative">
            <button type="button" class="btn-close position-absolute top-0 end-0" id="closeCartBtn" aria-label="Close" style="cursor: pointer;"></button>
            <input type="text" id="customerName" class="form-control text-center fw-bold border-0 border-bottom mb-1 pb-2" placeholder="Masukkan Nama Customer..." style="font-size: 1.2rem; color: #444; box-shadow: none; border-radius: 0; background: transparent;">
            <div class="text-muted mt-2" style="font-size: 0.75rem;">Order id : <span id="orderIdDisplay">#0001</span></div>
        </div>

        <!-- Toggle Dine In / Take Away -->
        <div class="d-flex bg-light rounded-pill p-1 mb-3">
            <button type="button" class="flex-fill btn rounded-pill active-toggle shadow-sm py-1 order-type-btn" data-type="Dine In" style="font-size: 0.8rem;">Dine In</button>
            <button type="button" class="flex-fill btn rounded-pill py-1 text-muted border-0 order-type-btn" data-type="Take Away" style="font-size: 0.8rem;">Take Away</button>
        </div>
        <input type="hidden" id="orderType" value="Dine In">

        <!-- Area Daftar Pesanan -->
        <div class="cart-items-container flex-grow-1 overflow-auto mb-3" id="cartItemsArea" style="max-height: 40vh;">
            <div class="text-center text-muted mt-5" id="emptyCartMsg" style="font-size: 0.85rem;">Belum ada pesanan.</div>
        </div>

        <!-- Area Kalkulasi Total & Tombol Place Order -->
        <div class="cart-footer border-top pt-3 mt-auto bg-white">
            <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem; color: #888;">
                <span>Subtotal</span><span id="subtotalLabel">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-1" style="font-size: 0.85rem; color: #888;">
                <span>Tax (PPN 11%)</span><span id="taxLabel">Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size: 0.85rem; color: #10c46e;">
                <span>Discount</span><span>Rp 0</span>
            </div>
            <div class="d-flex justify-content-between mb-3 fw-bold" style="font-size: 1.1rem; color: #444;">
                <span>TOTAL</span><span id="totalLabel">Rp 0</span>
            </div>
            
            <!-- Tombol Place Order yang Diperbaiki agar Pasti Muncul -->
            <button type="button" class="btn btn-primary w-100 rounded-pill fw-bold text-white py-2 shadow-sm" id="btnPlaceOrder" style="background-color: #1d90ff; border: none;">
                Place Order
            </button>
        </div>
    </div>

 <!-- Modal Detail Produk (Popup saat menu diklik) -->
    <div class="modal fade" id="productModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 p-4 text-center">
        <div class="modal-header border-0 pb-0">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body pt-0">
            <!-- Gambar Produk -->
            <div class="mb-3 bg-light rounded-4 p-3 d-flex justify-content-center align-items-center" style="height: 180px;">
            <img id="modalProductImg" src="" alt="" style="max-height: 150px; max-width: 100%; object-fit: contain;">
            </div>
            <!-- Nama Menu -->
            <h4 id="modalProductTitle" class="fw-bold text-dark mb-2"></h4>
            <!-- Deskripsi -->
            <p id="modalProductDesc" class="text-muted small px-3 mb-0" style="line-height: 1.5;"></p>
        </div>
        </div>
    </div>
    </div>

<!-- Floating Cart -->
<button class="fab-cart" id="cartBtn">
    <i class="bi bi-cart-fill"></i>
</button>
