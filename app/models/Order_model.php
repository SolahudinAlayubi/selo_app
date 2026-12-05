<?php
class Order_model {
    private $table = 'orders';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // daftar antrean 
    public function getAllOrders() {
        $this->cancelExpiredOrders();
        
        $this->db->query("SELECT * FROM " . $this->table . " ORDER BY created_date DESC");
        return $this->db->resultSet();
    }

    // Otomatis membatalkan pesanan yang belum dibayar 
    public function cancelExpiredOrders() {
        $query = "UPDATE " . $this->table . " 
                  SET status = 3 
                  WHERE status = 0 AND created_date < (NOW() - INTERVAL 10 MINUTE)";
        $this->db->query($query);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Membatalkan pesanan 
    public function cancelOrder($id_order) {
        $query = "UPDATE " . $this->table . " SET status = 3 WHERE id_order = :id_order";
        $this->db->query($query);
        $this->db->bind('id_order', $id_order);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Menghitung jumlah total order yang masuk 
    public function countTotalOrders() {
        $this->db->query("SELECT COUNT(*) as total FROM " . $this->table . " WHERE status = 1");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    // Menghitung jumlah pelanggan unik hari ini
    public function countTotalCustomers() {
        $this->db->query("SELECT COUNT(DISTINCT customer_name) as total FROM " . $this->table . " WHERE status != 3 AND DATE(created_date) = CURDATE()");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    // Menghitung total keseluruhan penjualan 
    public function sumTotalSales() {
        $this->db->query("SELECT SUM(total_payment) as total FROM " . $this->table . " WHERE status = 2");
        $result = $this->db->single();
        return $result['total'] ?? 0;
    }

    // Menyimpan pesanan baru 
    public function createOrder($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (id_order, customer_name, order_type, subtotal, tax, discount, total_payment, status) 
                  VALUES (:id_order, :customer_name, :order_type, :subtotal, :tax, :discount, :total_payment, 0)";
        
        $this->db->query($query);
        $this->db->bind('id_order', $data['id_order']);
        $this->db->bind('customer_name', $data['customer_name']);
        $this->db->bind('order_type', $data['order_type']);
        $this->db->bind('subtotal', $data['subtotal']);
        $this->db->bind('tax', $data['tax']);
        $this->db->bind('discount', $data['discount'] ?? 0);
        $this->db->bind('total_payment', $data['total_payment']);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Mengambil data pesanan spesifik untuk halaman pembayaran 
    public function getOrderById($id_order) {
        $this->db->query("SELECT *, TIMESTAMPDIFF(SECOND, created_date, NOW()) as elapsed_seconds FROM " . $this->table . " WHERE id_order = :id_order");
        $this->db->bind('id_order', $id_order);
        return $this->db->single();
    }

    public function getOrderItems($id_order) {
        $this->db->query("SELECT d.*, m.menu_name FROM order_details d LEFT JOIN menu m ON d.id_menu = m.id_menu WHERE d.id_order = :id_order");
        $this->db->bind('id_order', $id_order);
        return $this->db->resultSet();
    }

    public function addOrderItem($data) {
        $query = "INSERT INTO order_details (id_order, id_menu, quantity, item_subtotal) 
                  VALUES (:id_order, :id_menu, :quantity, :item_subtotal)";
        $this->db->query($query);
        $this->db->bind('id_order', $data['id_order']);
        $this->db->bind('id_menu', $data['id_menu']);
        $this->db->bind('quantity', $data['qty']);
        $this->db->bind('item_subtotal', $data['price'] * $data['qty']);
        return $this->db->execute();
    }

    public function getLastError() {
        return $this->db->getError();
    }

    // Update status pesanan setelah dibayar
    public function updateStatusProcess($id_order) {
        $query = "UPDATE " . $this->table . " SET status = 1 WHERE id_order = :id_order";
        $this->db->query($query);
        $this->db->bind('id_order', $id_order);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Update status pesanan secara umum
    public function updateStatus($id_order, $status) {
        $this->db->query("UPDATE " . $this->table . " SET status = :status WHERE id_order = :id_order");
        $this->db->bind('status', $status);
        $this->db->bind('id_order', $id_order);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function createPayment($data) {
        $query = "INSERT INTO payments (id_order, payment_method, amount_paid, payment_status, status) 
                  VALUES (:id_order, :payment_method, :amount_paid, :payment_status, 1)";
        $this->db->query($query);
        $this->db->bind('id_order', $data['id_order']);
        $this->db->bind('payment_method', $data['payment_method']);
        $this->db->bind('amount_paid', $data['amount_paid']);
        $this->db->bind('payment_status', $data['payment_status']);
        $this->db->execute();
        return $this->db->rowCount();
    }

    public function updatePaymentStatus($id_order, $status) {
        $query = "UPDATE payments SET payment_status = :status WHERE id_order = :id_order";
        $this->db->query($query);
        $this->db->bind('status', $status);
        $this->db->bind('id_order', $id_order);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // --- METODE LAPORAN PENJUALAN (REPORTING) ---

    // Ringkasan metrik penjualan dalam rentang tanggal
    public function getReportSummary($startDate, $endDate) {
        $query = "SELECT 
            COUNT(CASE WHEN status IN (1, 2) THEN 1 END) as total_paid_orders,
            COALESCE(SUM(CASE WHEN status IN (1, 2) THEN total_payment END), 0) as total_revenue,
            COUNT(CASE WHEN status = 3 THEN 1 END) as total_cancelled,
            COUNT(CASE WHEN status = 0 THEN 1 END) as total_pending,
            COUNT(DISTINCT CASE WHEN status IN (1, 2) THEN customer_name END) as unique_customers
            FROM " . $this->table . " 
            WHERE DATE(created_date) BETWEEN :start_date AND :end_date";
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        return $this->db->single();
    }

    // Menghitung jumlah total item/porsi makanan terjual
    public function getTotalItemsSold($startDate, $endDate) {
        $query = "SELECT COALESCE(SUM(d.quantity), 0) as total_items
                  FROM order_details d
                  JOIN " . $this->table . " o ON d.id_order = o.id_order
                  WHERE o.status IN (1, 2) AND DATE(o.created_date) BETWEEN :start_date AND :end_date";
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        $res = $this->db->single();
        return (int)($res['total_items'] ?? 0);
    }

    // Data tren penjualan harian untuk visualisasi grafik
    public function getDailySales($startDate, $endDate) {
        $query = "SELECT 
            DATE(created_date) as order_day,
            COALESCE(SUM(CASE WHEN status IN (1, 2) THEN total_payment END), 0) as daily_revenue,
            COUNT(CASE WHEN status IN (1, 2) THEN 1 END) as daily_orders
            FROM " . $this->table . "
            WHERE DATE(created_date) BETWEEN :start_date AND :end_date
            GROUP BY DATE(created_date)
            ORDER BY order_day ASC";
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        return $this->db->resultSet();
    }

    // 5 Menu terlaris dalam rentang waktu tertentu
    public function getTopSellingMenu($startDate, $endDate, $limit = 5) {
        $query = "SELECT m.menu_name, m.category, m.image, m.price,
                  SUM(d.quantity) as total_qty, 
                  SUM(d.item_subtotal) as total_sales
                  FROM order_details d
                  JOIN " . $this->table . " o ON d.id_order = o.id_order
                  JOIN menu m ON d.id_menu = m.id_menu
                  WHERE o.status IN (1, 2) AND DATE(o.created_date) BETWEEN :start_date AND :end_date
                  GROUP BY m.id_menu, m.menu_name, m.category, m.image, m.price
                  ORDER BY total_qty DESC LIMIT " . (int)$limit;
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        return $this->db->resultSet();
    }

    // Breakdown penjualan berdasarkan kategori menu (Dish, Snack, Drinks)
    public function getCategorySales($startDate, $endDate) {
        $query = "SELECT COALESCE(NULLIF(m.category, ''), 'Other') as category_name,
                  SUM(d.quantity) as total_qty,
                  SUM(d.item_subtotal) as total_sales
                  FROM order_details d
                  JOIN " . $this->table . " o ON d.id_order = o.id_order
                  JOIN menu m ON d.id_menu = m.id_menu
                  WHERE o.status IN (1, 2) AND DATE(o.created_date) BETWEEN :start_date AND :end_date
                  GROUP BY m.category
                  ORDER BY total_sales DESC";
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        return $this->db->resultSet();
    }

    // Riwayat seluruh pesanan untuk tabel transaksi laporan
    public function getOrdersReportList($startDate, $endDate) {
        $query = "SELECT o.*, p.payment_method
                  FROM " . $this->table . " o
                  LEFT JOIN payments p ON o.id_order = p.id_order
                  WHERE DATE(o.created_date) BETWEEN :start_date AND :end_date
                  ORDER BY o.created_date DESC";
        $this->db->query($query);
        $this->db->bind('start_date', $startDate);
        $this->db->bind('end_date', $endDate);
        return $this->db->resultSet();
    }
}
