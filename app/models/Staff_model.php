<?php
class Staff_model {
    private $table = 'staff';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    // Mengambil data staff berdasarkan email untuk login manual
    public function getStaffByEmail($email) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE email = :email AND IsDeleted = 0");
        $this->db->bind('email', $email);
        return $this->db->single();
    }

    // Menambahkan data staff baru (Register)
    public function registerStaff($data, $createdBy = 'System') {
        $companyCode = 'UMKM01'; 
        // Menggunakan Bcrypt standar industri yang aman, bukan MD5
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT); 
        $role = $data['role'] ?? 'Staff';

        $query = "INSERT INTO staff (CompanyCode, staff_name, email, phone_number, password, role, IsDeleted, created_by, CreatedBy) 
                  VALUES (:company, :name, :email, :phone, :password, :role, 0, :creator, :creator)";
        
        $this->db->query($query);
        $this->db->bind('company', $companyCode);
        $this->db->bind('name', htmlspecialchars(trim($data['name'])));
        $this->db->bind('email', filter_var(trim($data['email']), FILTER_SANITIZE_EMAIL));
        $this->db->bind('phone', htmlspecialchars(trim($data['telephone'] ?? '')));
        $this->db->bind('password', $hashedPassword);
        $this->db->bind('role', $role);
        $this->db->bind('creator', $createdBy);

        $this->db->execute();
        return $this->db->rowCount();
    }

    // Update role staff
    public function updateRole($id_staff, $role) {
        $this->db->query("UPDATE staff SET role = :role WHERE id_staff = :id_staff");
        $this->db->bind('role', $role);
        $this->db->bind('id_staff', $id_staff);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Hapus staff (Soft delete)
    public function deleteStaff($id_staff) {
        $this->db->query("UPDATE staff SET IsDeleted = 1 WHERE id_staff = :id_staff");
        $this->db->bind('id_staff', $id_staff);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Update password (untuk migrasi password MD5 lama ke Bcrypt saat login)
    public function updatePassword($id_staff, $newHashedPassword) {
        $this->db->query("UPDATE staff SET password = :password WHERE id_staff = :id_staff");
        $this->db->bind('password', $newHashedPassword);
        $this->db->bind('id_staff', $id_staff);
        $this->db->execute();
        return $this->db->rowCount();
    }

    // Mengambil semua data staff yang aktif
    public function getAllStaff() {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE IsDeleted = 0 ORDER BY id_staff ASC");
        return $this->db->resultSet();
    }

    // Pengecekan atau Auto-Register untuk Google Login
    public function loginOrRegisterGoogle($email, $name) {
        $staff = $this->getStaffByEmail($email);
        
        if ($staff) {
            return $staff; 
        } else {
            $companyCode = 'UMKM01';
            $query = "INSERT INTO staff (CompanyCode, staff_name, email, phone_number, password, IsDeleted) 
                      VALUES (:company, :name, :email, '', '', 0)";
            
            $this->db->query($query);
            $this->db->bind('company', $companyCode);
            $this->db->bind('name', $name);
            $this->db->bind('email', $email);
            
            $this->db->execute();
            
            return $this->getStaffByEmail($email);
        }
    }

    // Mengambil data staff berdasarkan ID
    public function getStaffById($id_staff) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_staff = :id_staff AND IsDeleted = 0");
        $this->db->bind('id_staff', $id_staff);
        return $this->db->single();
    }

    // Update data diri staff (Nama, Telepon, NIK, Jenis Kelamin, Alamat, Password baru jika diisi)
    public function updateStaffProfile($data) {
        $id = $data['id_staff'];
        $name = htmlspecialchars(trim($data['staff_name']));
        $phone = htmlspecialchars(trim($data['phone_number'] ?? ''));
        $nik = htmlspecialchars(trim($data['nik'] ?? ''));
        $jenis_kelamin = htmlspecialchars(trim($data['jenis_kelamin'] ?? ''));
        $alamat = htmlspecialchars(trim($data['alamat'] ?? ''));

        if (!empty($data['password'])) {
            $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
            $query = "UPDATE " . $this->table . " 
                      SET staff_name = :name, 
                          phone_number = :phone, 
                          nik = :nik, 
                          jenis_kelamin = :jenis_kelamin, 
                          alamat = :alamat, 
                          password = :password 
                      WHERE id_staff = :id";
            $this->db->query($query);
            $this->db->bind('password', $hashedPassword);
        } else {
            $query = "UPDATE " . $this->table . " 
                      SET staff_name = :name, 
                          phone_number = :phone, 
                          nik = :nik, 
                          jenis_kelamin = :jenis_kelamin, 
                          alamat = :alamat 
                      WHERE id_staff = :id";
            $this->db->query($query);
        }

        $this->db->bind('name', $name);
        $this->db->bind('phone', $phone);
        $this->db->bind('nik', $nik);
        $this->db->bind('jenis_kelamin', $jenis_kelamin);
        $this->db->bind('alamat', $alamat);
        $this->db->bind('id', $id);

        $this->db->execute();
        return $this->db->rowCount();
    }
}