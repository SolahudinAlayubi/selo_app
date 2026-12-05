function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}

document.addEventListener("DOMContentLoaded", function() {
    const filterBtns = document.querySelectorAll(".filter-btn");
    const adminSearch = document.querySelector(".admin-search");

    // Fungsi terpadu untuk menyaring antrean berdasarkan Tab Status dan Search Bar
    window.applyBillingFilters = function() {
        const activeFilterBtn = document.querySelector(".filter-btn.btn-primary");
        const activeTab = activeFilterBtn ? (activeFilterBtn.getAttribute("data-filter") || "all").trim().toLowerCase() : "all";
        const query = adminSearch ? adminSearch.value.trim().toLowerCase() : "";

        const currentQueueItems = document.querySelectorAll(".queue-item");
        const currentNoMessage = document.getElementById("noQueueMessage");
        let visibleCount = 0;

        currentQueueItems.forEach(item => {
            const itemStatus = (item.getAttribute("data-status") || "").toLowerCase();
            const itemText = item.innerText.toLowerCase();

            // 1. Cek kecocokan Tab Status (all, pending, process, completed, cancelled)
            const matchTab = (activeTab === "all" || itemStatus === activeTab);

            // 2. Cek kecocokan Search Query (mencocokkan nama customer, order id, order type, status)
            const matchSearch = (!query || itemText.includes(query) || itemStatus.includes(query));

            if (matchTab && matchSearch) {
                item.classList.remove("d-none");
                item.classList.add("d-flex");
                visibleCount++;
            } else {
                item.classList.remove("d-flex");
                item.classList.add("d-none");
            }
        });

        // Tampilkan pesan kosong jika tidak ada item yang cocok
        if (currentNoMessage) {
            if (visibleCount === 0 && currentQueueItems.length > 0) {
                currentNoMessage.classList.remove("d-none");
                if (query) {
                    currentNoMessage.innerText = `Tidak ada pesanan yang cocok dengan pencarian "${query}".`;
                } else {
                    currentNoMessage.innerText = "Tidak ada pesanan dengan status tersebut.";
                }
            } else {
                currentNoMessage.classList.add("d-none");
            }
        }
    };

    // Event listener untuk Search Bar (Pencarian real-time)
    if (adminSearch) {
        adminSearch.addEventListener("input", window.applyBillingFilters);
    }

    // Event listener untuk tombol filter tab status
    filterBtns.forEach(btn => {
        btn.addEventListener("click", function() {
            filterBtns.forEach(b => {
                b.classList.remove("btn-primary", "fw-bold");
                b.classList.add("btn-light", "text-muted");
            });
            this.classList.remove("btn-light", "text-muted");
            this.classList.add("btn-primary", "fw-bold");

            window.applyBillingFilters();
        });
    });

    // Polling data otomatis setiap 5 detik
    let lastOrderCount = null;
    let notifications = [];
    
    updateDashboard();
    setInterval(updateDashboard, 5000);

    function updateDashboard() {
        const statTotalOrders = document.getElementById('stat-total-orders');
        const statTotalCustomers = document.getElementById('stat-total-customers');
        const statTotalSales = document.getElementById('stat-total-sales');
        const queueList = document.getElementById('billingQueueList');
        const notificationList = document.getElementById('notificationList');
        const notificationBell = document.getElementById('notificationBell');
        const notificationCount = document.getElementById('notificationCount');

        fetch(BASEURL + '/admin/getOrdersData')
            .then(res => res.json())
            .then(data => {
                // Notifikasi pesanan baru (bandingkan berdasarkan ID pesanan terbaru)
                if (data.orders && data.orders.length > 0) {
                    const latestOrderId = data.orders[0].id_order;
                    
                    // Inisialisasi lastOrderCount pada load pertama tanpa trigger notif
                    if (lastOrderCount === null) {
                        lastOrderCount = latestOrderId;
                    } else if (latestOrderId !== lastOrderCount) {
                        // Jika ada data pesanan baru
                        const newOrder = data.orders[0];
                        notifications.unshift({
                            message: `Pesanan baru dari ${newOrder.customer_name} (Rp ${parseInt(newOrder.total_payment).toLocaleString('id-ID')})`,
                            time: new Date(newOrder.created_date).toLocaleTimeString()
                        });
                        
                        if (notificationCount) {
                            const count = parseInt(notificationCount.innerText || '0') + 1;
                            notificationCount.innerText = count;
                            notificationCount.classList.remove('d-none');
                        }
                        
                        if (notificationBell) {
                            notificationBell.classList.add('text-danger');
                            notificationBell.style.animation = 'blink 1s infinite';
                        }
                        
                        if (notificationList) {
                            notificationList.innerHTML = notifications.map(n => `
                                <li class="notification-item">
                                    <div class="fw-semibold">${n.message}</div>
                                    <div class="text-muted small">${n.time}</div>
                                </li>
                            `).join('');
                        }
                        lastOrderCount = latestOrderId;
                    }
                }

                // Update Statistik
                if (statTotalOrders) statTotalOrders.innerText = data.total_orders;
                if (statTotalCustomers) statTotalCustomers.innerText = data.total_customers;
                if (statTotalSales) statTotalSales.innerText = 'Rp ' + parseInt(data.total_sales).toLocaleString('id-ID');

                // Klik bell untuk hilangkan notifikasi
                if (notificationBell) {
                    notificationBell.addEventListener('click', function() {
                        this.classList.remove('text-danger');
                        this.style.animation = 'none';
                        if (notificationCount) {
                            notificationCount.innerText = '0';
                            notificationCount.classList.add('d-none');
                        }
                    });
                }

                // Update Billing Queue
                if (queueList) {
                    if (data.orders.length === 0) {
                        queueList.innerHTML = '<div class="text-center text-muted py-4" style="font-size: 0.85rem;">Belum ada antrean pesanan masuk.</div>';
                        return;
                    }

                    queueList.innerHTML = data.orders.map(ord => {
                        const statusNum = parseInt(ord.status);
                        let filterStatus = 'pending', statusText = 'Pending', badgeClass = 'bg-warning-subtle text-warning';
                        
                        if (statusNum === 2) { filterStatus = 'completed'; statusText = 'Completed'; badgeClass = 'bg-success-subtle text-success'; }
                        else if (statusNum === 1) { filterStatus = 'process'; statusText = 'Process'; badgeClass = 'bg-info-subtle text-info'; }
                        else if (statusNum === 3) { filterStatus = 'cancelled'; statusText = 'Cancelled'; badgeClass = 'bg-danger-subtle text-danger'; }

                        const safeCustomer = escapeHtml(ord.customer_name);
                        const safeOrderType = escapeHtml(ord.order_type || '-');
                        const safeOrderId = escapeHtml(ord.id_order);
                        const shortId = safeOrderId.substring(0, 8);

                        return `
                            <div class="d-flex justify-content-between align-items-center p-3 border-bottom queue-item" data-status="${filterStatus}">
                                <div>
                                    <h6 class="fw-bold mb-1 text-dark">${safeCustomer}</h6>
                                    <div class="text-muted" style="font-size: 0.8rem;">
                                        Order Id : <span class="fw-semibold">#${shortId}</span> | 
                                        Order Type : <span class="fw-semibold">${safeOrderType}</span>
                                    </div>
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">${new Date(ord.created_date).toLocaleString()}</div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold fs-6 text-dark mb-1">Rp ${parseInt(ord.total_payment).toLocaleString('id-ID')}</div>
                                    <div class="d-flex align-items-center gap-2 justify-content-end">
                                        <span class="badge ${badgeClass} px-3 py-1 rounded-pill fw-bold" style="font-size: 0.75rem;">${statusText}</span>
                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="showDetail('${safeOrderId}', ${statusNum})" title="Lihat Detail">Detail</button>
                                    </div>
                                </div>
                            </div>
                        `;
                    }).join('') + '<div id="noQueueMessage" class="text-center text-muted py-4 d-none" style="font-size: 0.85rem;">Tidak ada pesanan dengan status tersebut.</div>';

                    // Terapkan filter tab & search yang sedang aktif
                    window.applyBillingFilters();
                }
            })
            .catch(err => {}); // Silent catch untuk error di halaman selain dashboard
    }
});

function showDetail(id_order, status) {
    console.log("Fetching: " + BASEURL + '/admin/getOrderDetail/' + id_order);
    fetch(BASEURL + '/admin/getOrderDetail/' + id_order)
        .then(res => res.json())
        .then(data => {
            console.log(data);
            const modalEl = document.getElementById('orderDetailModal');
            const modal = new bootstrap.Modal(modalEl);
            const itemsBody = document.getElementById('orderItemsBody');
            const modalFooter = document.getElementById('modalFooter');
            
            const safeCustomer = escapeHtml(data.order.customer_name);
            const safeOrderType = escapeHtml(data.order.order_type || '-');
            document.getElementById('orderInfo').innerHTML = `<strong>Customer:</strong> ${safeCustomer}<br><strong>Type:</strong> ${safeOrderType}`;
            
            itemsBody.innerHTML = data.items.map(i => {
                const name = escapeHtml(i.menu_name || 'Menu'); 
                const qty = parseInt(i.quantity || 0);
                const price = parseInt(i.item_subtotal || 0);
                return `<tr><td>${name}</td><td class="text-center">${qty}</td><td class="text-end">Rp ${price.toLocaleString('id-ID')}</td></tr>`;
            }).join('');

            // baris Subtotal, PPN, dan Total Harga
            const subtotal = parseInt(data.order.subtotal || 0);
            const tax = parseInt(data.order.tax || 0);
            const discount = parseInt(data.order.discount || 0);
            const total = parseInt(data.order.total_payment || 0);

            let summaryHtml = `
                <tr class="border-top">
                    <td colspan="2" class="pt-3 text-muted">Subtotal</td>
                    <td class="text-end pt-3 text-muted">Rp ${subtotal.toLocaleString('id-ID')}</td>
                </tr>
                <tr>
                    <td colspan="2" class="text-muted">PPN (11%)</td>
                    <td class="text-end text-muted">Rp ${tax.toLocaleString('id-ID')}</td>
                </tr>`;

            if (discount > 0) {
                summaryHtml += `
                <tr>
                    <td colspan="2" class="text-muted">Discount</td>
                    <td class="text-end text-muted">- Rp ${discount.toLocaleString('id-ID')}</td>
                </tr>`;
            }

            summaryHtml += `
                <tr class="fw-bold">
                    <td colspan="2" class="pt-2">Total Harga</td>
                    <td class="text-end pt-2">Rp ${total.toLocaleString('id-ID')}</td>
                </tr>
            `;
            
            itemsBody.innerHTML += summaryHtml;
            
            // Tampilkan tombol Tandai Selesai HANYA jika status adalah Process (1)
            if (status === 1) {
                modalFooter.innerHTML = `<button class="btn btn-success w-100 rounded-pill" onclick="markCompleted('${id_order}')">Tandai Selesai</button>`;
                modalFooter.classList.remove('d-none');
            } else {
                modalFooter.innerHTML = '';
                modalFooter.classList.add('d-none');
            }
            
            modal.show();
        })
        .catch(err => console.error("Fetch Error:", err));
}

function markCompleted(id_order) {
    fetch(BASEURL + '/admin/updateOrderStatus', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ id_order: id_order, status: 2 })
    })
    .then(res => res.json())
    .then(res => { if (res.status === 'success') location.reload(); else alert('Gagal.'); });
}

document.addEventListener('DOMContentLoaded', function() {
    const btnAddMenu = document.querySelector('.btn-add-menu');
    if (btnAddMenu) {
        btnAddMenu.addEventListener('click', function() {
            document.querySelector('.modal-title').innerText = 'Tambah Menu Baru';
            document.querySelector('.modal-content form').setAttribute('action', BASEURL + '/admin/tambah');
            document.getElementById('id_menu').value = '';
            document.getElementById('menu_name').value = '';
            document.getElementById('category').value = 'dish';
            document.getElementById('description').value = '';
            document.getElementById('price').value = '';
            document.getElementById('cost').value = '0';
            document.getElementById('image').setAttribute('required', 'required');
        });
    }

    const tombolUbah = document.querySelectorAll('.tampilModalUbah');
    tombolUbah.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.querySelector('.modal-title').innerText = 'Ubah Menu';
            document.querySelector('.modal-content form').setAttribute('action', BASEURL + '/admin/ubah');
            document.getElementById('image').removeAttribute('required');

            const id = this.getAttribute('data-id');
            
            fetch(BASEURL + '/admin/getubah', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: 'id=' + id
            })
            .then(res => res.json())
            .then(data => {
                document.getElementById('id_menu').value = data.id_menu;
                document.getElementById('menu_name').value = data.menu_name;
                document.getElementById('category').value = data.category;
                document.getElementById('description').value = data.description || '';
                document.getElementById('price').value = data.price;
                document.getElementById('cost').value = data.cost || 0;
                
                // Buka modal secara manual setelah data terisi
                const modalEl = document.getElementById('formModal');
                const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
                modal.show();
            });
        });
    });
    const staffDetailModalEl = document.getElementById('staffDetailModal');
    if (staffDetailModalEl) {
        const staffDetailModal = new bootstrap.Modal(staffDetailModalEl);
        
        function openStaffDetail(el) {
            document.getElementById('modalStaffName').innerText = el.getAttribute('data-name');
            document.getElementById('modalStaffEmail').innerText = el.getAttribute('data-email');
            document.getElementById('modalStaffNik').innerText = el.getAttribute('data-nik') || '-';
            document.getElementById('modalStaffGender').innerText = el.getAttribute('data-gender') || '-';
            document.getElementById('modalStaffPhone').innerText = el.getAttribute('data-phone') || '-';
            document.getElementById('modalStaffIdSys').innerText = 'SF' + String(el.getAttribute('data-id')).padStart(3, '0');
            document.getElementById('modalStaffAddress').innerText = el.getAttribute('data-address') || '-';
            
            const avatar = document.getElementById('modalStaffAvatar');
            avatar.innerText = (el.getAttribute('data-name') || 'S').substring(0, 1).toUpperCase();
            
            document.getElementById('modalStaffRoleBadge').innerText = el.getAttribute('data-role');

            staffDetailModal.show();
        }

        // Klik tombol Detail
        document.querySelectorAll('.btn-view-staff').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                openStaffDetail(this);
                console.log("Detail clicked");
            });
        });

        // Klik baris tabel (khusus Admin)
        document.querySelectorAll('.staff-row').forEach(row => {
            row.addEventListener('click', function() {
                if (window.getComputedStyle(this).cursor === 'pointer') {
                    openStaffDetail(this);
                    console.log("Row clicked");
                }
            });
        });
    }
});