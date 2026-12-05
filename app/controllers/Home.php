<?php
class Home extends Controller {
    public function index() {
        $data['judul'] = 'Home - Our UMKM';
        
        // Mengambil data dari tabel menu
        $data['menu'] = $this->model('Menu_model')->getAllMenu();
        
        $this->view('templates/header', $data);
        $this->view('home/index', $data);
        $this->view('templates/footer');
    }
}