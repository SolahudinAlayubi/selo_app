<?php
class Menu_model {
    private $table = 'menu';
    private $db;

    public function __construct() {
        $this->db = new Database;
    }

    public function getAllMenu() {
        $this->db->query('SELECT * FROM ' . $this->table);
        return $this->db->resultSet();
    }

    public function tambahDataMenu($data, $imageName) {
        $query = "INSERT INTO " . $this->table . " 
                  (menu_name, category, description, price, image) 
                  VALUES (:menu_name, :category, :description, :price, :image)";
        
        $this->db->query($query);
        $this->db->bind('menu_name', htmlspecialchars($data['menu_name']));
        $this->db->bind('category', htmlspecialchars($data['category']));
        $this->db->bind('description', htmlspecialchars($data['description']));
        $this->db->bind('price', floatval($data['price']));
        $this->db->bind('image', $imageName);

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function getMenuById($id) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE id_menu = :id");
        $this->db->bind('id', $id);
        return $this->db->single();
    }

    public function getMenuByName($name) {
        $this->db->query("SELECT * FROM " . $this->table . " WHERE menu_name = :name");
        $this->db->bind('name', $name);
        return $this->db->single();
    }

    public function ubahDataMenu($data, $imageName = null) {
        if ($imageName) {
            $query = "UPDATE " . $this->table . " SET 
                        menu_name = :menu_name, 
                        category = :category, 
                        description = :description, 
                        price = :price, 
                        image = :image 
                      WHERE id_menu = :id_menu";
        } else {
            $query = "UPDATE " . $this->table . " SET 
                        menu_name = :menu_name, 
                        category = :category, 
                        description = :description, 
                        price = :price 
                      WHERE id_menu = :id_menu";
        }
        
        $this->db->query($query);
        $this->db->bind('id_menu', $data['id_menu']);
        $this->db->bind('menu_name', htmlspecialchars($data['menu_name']));
        $this->db->bind('category', htmlspecialchars($data['category']));
        $this->db->bind('description', htmlspecialchars($data['description']));
        $this->db->bind('price', floatval($data['price']));
        if ($imageName) {
            $this->db->bind('image', $imageName);
        }

        $this->db->execute();
        return $this->db->rowCount();
    }

    public function hapusDataMenu($id) {
        $this->db->query("DELETE FROM " . $this->table . " WHERE id_menu = :id");
        $this->db->bind('id', $id);
        $this->db->execute();
        return $this->db->rowCount();
    }
}