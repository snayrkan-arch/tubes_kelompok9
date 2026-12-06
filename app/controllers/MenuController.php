<?php
// ============================================================
// app/controllers/MenuController.php
// Dapat diakses: pemilik & karyawan
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Menu.php';

class MenuController extends Controller
{
    private Menu $menuModel;

    public function __construct()
    {
        $this->menuModel = new Menu();
    }

    // GET /menu
    public function index(): void
    {
        $this->requireAuth();
        $menus = $this->menuModel->allMenu();
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('menu/index', compact('menus', 'token', 'flash', 'user'));
    }

    // GET /menu/tambah
    public function create(): void
    {
        $this->requireAuth();
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('menu/create', compact('token', 'flash', 'user'));
    }

    // POST /menu/tambah
    public function store(): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/menu/tambah');
        }

        $nama   = $this->input('nama_menu');
        $harga  = (float) str_replace(',', '.', $this->input('harga'));
        $status = $this->input('status_menu', 'tersedia');

        if (empty($nama) || $harga < 0) {
            $this->flash('error', 'Nama menu dan harga wajib diisi dengan benar.');
            $this->redirect('/menu/tambah');
        }

        $this->menuModel->create([
            'nama_menu'   => $nama,
            'harga'       => $harga,
            'status_menu' => $status,
        ]);

        $this->flash('success', "Menu \"$nama\" berhasil ditambahkan.");
        $this->redirect('/menu');
    }

    // GET /menu/edit/{id}
    public function edit(string $id): void
    {
        $this->requireAuth();
        $menu = $this->menuModel->find((int)$id);
        if (!$menu) {
            $this->flash('error', 'Menu tidak ditemukan.');
            $this->redirect('/menu');
        }
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('menu/edit', compact('menu', 'token', 'flash', 'user'));
    }

    // POST /menu/edit/{id}
    public function update(string $id): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/menu/edit/' . $id);
        }

        $menu = $this->menuModel->find((int)$id);
        if (!$menu) {
            $this->flash('error', 'Menu tidak ditemukan.');
            $this->redirect('/menu');
        }

        $nama   = $this->input('nama_menu');
        $harga  = (float) str_replace(',', '.', $this->input('harga'));
        $status = $this->input('status_menu', 'tersedia');

        if (empty($nama) || $harga < 0) {
            $this->flash('error', 'Nama menu dan harga wajib diisi dengan benar.');
            $this->redirect('/menu/edit/' . $id);
        }

        $this->menuModel->save((int)$id, [
            'nama_menu'   => $nama,
            'harga'       => $harga,
            'status_menu' => $status,
        ]);

        $this->flash('success', "Menu \"$nama\" berhasil diperbarui.");
        $this->redirect('/menu');
    }

    // POST /menu/hapus/{id}
    public function delete(string $id): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/menu');
        }

        $menu = $this->menuModel->find((int)$id);
        if (!$menu) {
            $this->flash('error', 'Menu tidak ditemukan.');
            $this->redirect('/menu');
        }

        try {
            $this->menuModel->destroy((int)$id);
            $this->flash('success', 'Menu berhasil dihapus.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Gagal menghapus menu: menu mungkin sudah digunakan dalam pesanan.');
        }
        $this->redirect('/menu');
    }

    // POST /menu/toggle/{id}
    public function toggle(string $id): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/menu');
        }

        $menu = $this->menuModel->find((int)$id);
        if (!$menu) {
            $this->flash('error', 'Menu tidak ditemukan.');
            $this->redirect('/menu');
        }

        $this->menuModel->toggleStatus((int)$id);
        $newStatus = $menu['status_menu'] === 'tersedia' ? 'habis' : 'tersedia';
        $this->flash('success', "Status menu diubah menjadi \"$newStatus\".");
        $this->redirect('/menu');
    }
}
