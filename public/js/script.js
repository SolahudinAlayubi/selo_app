// 1. Live Clock & Date (Bahasa Indonesia)
function updateDateTime() {
    const now = new Date();
    const clockEl = document.getElementById('liveClock');
    if (clockEl) {
        clockEl.innerText = now.toLocaleTimeString('id-ID', { 
            hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' 
        }).replace(/:/g, '.');
    }
    const dateEl = document.getElementById('liveDate');
    if (dateEl) {
        dateEl.innerText = now.toLocaleDateString('id-ID', { weekday: 'short', day: '2-digit', month: 'short', year: 'numeric' });
    }
}
updateDateTime();
setInterval(updateDateTime, 1000);

// 2. Filter Kategori Menu
const catCards = document.querySelectorAll('.cat-card');
const menuItems = document.querySelectorAll('.menu-item');

catCards.forEach(card => {
    card.addEventListener('click', function() {
        catCards.forEach(c => c.classList.remove('active'));
        this.classList.add('active');
        const filterValue = this.getAttribute('data-filter').trim().toLowerCase();
        menuItems.forEach(item => {
            const itemCategory = item.getAttribute('data-category').trim().toLowerCase();
            if(filterValue === 'all' || itemCategory === filterValue) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
});

// 3. Live Search Bar
const searchInput = document.getElementById('searchInput');
if(searchInput) {
    searchInput.addEventListener('keyup', function(e) {
        const searchText = e.target.value.toLowerCase();
        menuItems.forEach(item => {
            const menuName = item.querySelector('.menu-name').innerText.toLowerCase();
            if(menuName.includes(searchText)) {
                item.style.display = 'block';
            } else {
                item.style.display = 'none';
            }
        });
    });
}

// 4. Sidebar Keranjang & Kalkulasi Total
let cartData = [];
let subtotal = 0;
const emptyCartMsg = document.getElementById('emptyCartMsg');
const cartItemsArea = document.getElementById('cartItemsArea');
const subtotalLabel = document.getElementById('subtotalLabel');
const taxLabel = document.getElementById('taxLabel');
const totalLabel = document.getElementById('totalLabel');
const cartBtn = document.getElementById('cartBtn');
const cartSidebar = document.getElementById('cartSidebar');
const mainContent = document.getElementById('mainContent');
const closeCartBtn = document.getElementById('closeCartBtn');

// Fungsi pembuka / penutup sidebar yang otomatis menyesuaikan layout menu utama
function toggleCart(forceOpen) {
    if (!cartSidebar) return;
    const shouldOpen = typeof forceOpen === 'boolean' ? forceOpen : !cartSidebar.classList.contains('show');
    if (shouldOpen) {
        cartSidebar.classList.add('show');
        if (mainContent) mainContent.classList.add('cart-open');
        document.body.classList.add('cart-open');
    } else {
        cartSidebar.classList.remove('show');
        if (mainContent) mainContent.classList.remove('cart-open');
        document.body.classList.remove('cart-open');
    }
}

// Logika Toggle saat tombol cart diklik
if(cartBtn) {
    cartBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleCart();
    });
}

// Tombol silang (close) di dalam sidebar
if(closeCartBtn) {
    closeCartBtn.addEventListener('click', function(e) {
        e.stopPropagation();
        toggleCart(false);
    });
}

// Logika untuk menyembunyikan sidebar saat klik di luar area sidebar
document.addEventListener('click', function(e) {
    if (cartSidebar && cartSidebar.classList.contains('show')) {
        if (!cartSidebar.contains(e.target) && !e.target.closest('.btn-add') && !e.target.closest('#cartBtn')) {
            toggleCart(false);
        }
    }
});

// Mencegah sidebar tertutup saat mengklik area di DALAM sidebar itu sendiri
if(cartSidebar) {
    cartSidebar.addEventListener('click', function(e) {
        e.stopPropagation();
    });
}

function formatRupiah(angka) {
    return 'Rp ' + parseInt(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

function updateCartUI() {
    if(cartData.length === 0) {
        emptyCartMsg.style.display = 'block';
    } else {
        emptyCartMsg.style.display = 'none';
    }

    const items = cartItemsArea.querySelectorAll('.cart-item-card');
    items.forEach(item => item.remove());

    subtotal = 0;

    cartData.forEach((item, index) => {
        subtotal += parseInt(item.harga) * item.qty;
        
        const div = document.createElement('div');
        div.className = 'cart-item-card';
        div.innerHTML = `
            <div class="cart-item-details">
                <div class="cart-item-title">${item.nama}</div>
                <div class="cart-item-price">${formatRupiah(item.harga)}</div>
            </div>
            <div class="qty-control">
                <button type="button" class="btn-qty" onclick="ubahQty(${index}, -1)">-</button>
                <span class="qty-number">${item.qty}</span>
                <button type="button" class="btn-qty" onclick="ubahQty(${index}, 1)">+</button>
            </div>
        `;
        cartItemsArea.appendChild(div);
    });

    // Sync inline counter di kartu menu
    document.querySelectorAll('.prod-action-area').forEach(parent => {
        const nama = parent.getAttribute('data-nama');
        const cartItem = cartData.find(item => item.nama === nama);
        const btnInitial = parent.querySelector('.btn-add-initial');
        const qtyControl = parent.querySelector('.qty-control-inline');
        const qtyNum = parent.querySelector('.qty-number');

        if (cartItem && cartItem.qty > 0) {
            btnInitial.classList.add('d-none');
            qtyControl.classList.remove('d-none');
            qtyNum.innerText = cartItem.qty;
        } else {
            btnInitial.classList.remove('d-none');
            qtyControl.classList.add('d-none');
            qtyNum.innerText = '0';
        }
    });

    const tax = Math.round(subtotal * 0.11);
    const total = subtotal + tax;

    subtotalLabel.innerText = formatRupiah(subtotal);
    taxLabel.innerText = formatRupiah(tax);
    totalLabel.innerText = formatRupiah(total);
}

window.ubahQty = function(index, jumlah) {
    cartData[index].qty += jumlah;
    if (cartData[index].qty <= 0) {
        cartData.splice(index, 1);
    }
    updateCartUI();
};

document.querySelectorAll('.btn-add').forEach(btn => {
    btn.addEventListener('click', function(e) {
        e.stopPropagation(); 
        
        const nama = this.getAttribute('data-nama');
        const harga = this.getAttribute('data-harga');
        
        const existingItem = cartData.find(item => item.nama === nama);
        if (existingItem) {
            existingItem.qty += 1;
        } else {
            cartData.push({ nama: nama, harga: harga, qty: 1 });
        }
        
        updateCartUI();
    });
});

// 5. Animasi Sliding Panel Login & Register (Khusus Halaman Auth)
window.tambahAwal = function(btn) {
    const parent = btn.closest('.prod-action-area');
    const nama = parent.getAttribute('data-nama');
    const harga = parent.getAttribute('data-harga');
    
    btn.classList.add('d-none');
    parent.querySelector('.qty-control-inline').classList.remove('d-none');
    
    const existingItem = cartData.find(item => item.nama === nama);
    if (!existingItem) {
        cartData.push({ nama: nama, harga: harga, qty: 1 });
    }
    
    parent.querySelector('.qty-number').innerText = '1';
    updateCartUI();
};

window.ubahQtyInline = function(btn, jumlah) {
    const parent = btn.closest('.prod-action-area');
    const nama = parent.getAttribute('data-nama');
    
    const index = cartData.findIndex(item => item.nama === nama);
    if (index > -1) {
        cartData[index].qty += jumlah;
        if (cartData[index].qty <= 0) {
            cartData.splice(index, 1);
            parent.querySelector('.btn-add-initial').classList.remove('d-none');
            parent.querySelector('.qty-control-inline').classList.add('d-none');
        } else {
            parent.querySelector('.qty-number').innerText = cartData[index].qty;
        }
    }
    updateCartUI();
};

document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('authContainer');
    const registerBtn = document.getElementById('showRegister');
    const loginBtn = document.getElementById('showLogin');

    if (registerBtn && loginBtn && container) {
        registerBtn.addEventListener('click', () => {
            container.classList.add('active');
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove('active');
        });
    }
});

// 6. Menampilkan Detail Produk ke Modal saat Kartu Diklik
const productModal = document.getElementById('productModal');
if (productModal) {
    productModal.addEventListener('show.bs.modal', function (event) {
        const card = event.relatedTarget;
        const name = card.getAttribute('data-name');
        const desc = card.getAttribute('data-desc');
        const img = card.getAttribute('data-img');
        document.getElementById('modalProductTitle').innerText = name;
        document.getElementById('modalProductDesc').innerText = desc;
        document.getElementById('modalProductImg').setAttribute('src', img);
    });
}

// Toggle Dine In / Take Away
const orderTypeBtns = document.querySelectorAll('.order-type-btn');
const orderTypeInput = document.getElementById('orderType');
if (orderTypeBtns.length > 0 && orderTypeInput) {
    orderTypeBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            orderTypeBtns.forEach(b => {
                b.classList.remove('active-toggle', 'shadow-sm');
                b.classList.add('text-muted', 'border-0');
            });
            this.classList.add('active-toggle', 'shadow-sm');
            this.classList.remove('text-muted', 'border-0');
            orderTypeInput.value = this.getAttribute('data-type');
        });
    });
}

// Aksi Tombol Place Order
const btnPlaceOrder = document.getElementById('btnPlaceOrder');
if (btnPlaceOrder) {
    btnPlaceOrder.addEventListener('click', function() {
        const customerName = document.getElementById('customerName').value;
        const orderType = document.getElementById('orderType').value;
        
        if (cartData.length === 0) {
            alert('Keranjang masih kosong!');
            return;
        }
        if (customerName.trim() === '') {
            alert('Mohon masukkan Nama Customer!');
            return;
        }

        const tax = Math.round(subtotal * 0.11);
        const total = subtotal + tax;

        // Siapkan data untuk dikirim ke backend
        const payload = {
            customer_name: customerName,
            order_type: orderType || 'Dine In',
            cart: cartData, 
            subtotal: subtotal,
            tax: tax,
            total: total
        };

        // Ganti teks tombol menjadi loading
        const originalText = this.innerHTML;
        this.innerHTML = 'Processing...';
        this.disabled = true;

        fetch(BASEURL + '/pesanan/placeOrder', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(async response => {
            const rawText = await response.text();
            try {
                return JSON.parse(rawText);
            } catch (err) {
                console.error("Server Error Output:", rawText); 
                throw new Error("Terdapat error pada file PHP (Cek tab Network -> Response).");
            }
        })
        .then(res => {
            if (res.status === 'success') {
                window.location.href = BASEURL + '/pesanan/payment/' + res.id_order;
            } else {
                alert('Gagal: ' + res.message);
                btnPlaceOrder.innerHTML = originalText;
                btnPlaceOrder.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            alert('Proses gagal: ' + err.message);
            btnPlaceOrder.innerHTML = originalText;
            btnPlaceOrder.disabled = false;
        });
    });    
}