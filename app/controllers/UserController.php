<?php
// ============================================================
// app/controllers/UserController.php
// Hanya dapat diakses: pemilik
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class UserController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // GET /users
    public function index(): void
    {
        $this->requireRole('pemilik');
        $users = $this->userModel->allWithoutPassword();
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('users/index', compact('users', 'token', 'flash', 'user'));
    }

    // GET /users/tambah
    public function create(): void
    {
        $this->requireRole('pemilik');
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('users/create', compact('token', 'flash', 'user'));
    }

    // POST /users/tambah
    public function store(): void
    {
        $this->requireRole('pemilik');
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/users/tambah');
        }

        $username  = $this->input('username');
        $nama      = $this->input('nama_user');
        $telepon   = $this->input('no_telepon');
        $password  = $_POST['password'] ?? '';
        $role      = $this->input('role', 'karyawan');

        if (empty($username) || empty($nama) || empty($telepon) || strlen($password) < 6) {
            $this->flash('error', 'Semua field wajib diisi. Password minimal 6 karakter.');
            $this->redirect('/users/tambah');
        }

        // Cek duplikat username
        if ($this->userModel->findByUsername($username)) {
            $this->flash('error', "Username \"$username\" sudah digunakan.");
            $this->redirect('/users/tambah');
        }

        $this->userModel->createUser([
            'username'  => $username,
            'nama_user' => $nama,
            'no_telepon'=> $telepon,
            'password'  => $password,
            'role'      => $role,
        ]);

        $this->flash('success', "Akun \"$username\" berhasil dibuat.");
        $this->redirect('/users');
    }

    // GET /users/edit/{id}
    public function edit(string $id): void
    {
        $this->requireRole('pemilik');
        $editUser = $this->userModel->find((int)$id);
        if (!$editUser) {
            $this->flash('error', 'Pengguna tidak ditemukan.');
            $this->redirect('/users');
        }
        unset($editUser['password']);
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('users/edit', compact('editUser', 'token', 'flash', 'user'));
    }

    // POST /users/edit/{id}
    public function update(string $id): void
    {
        $this->requireRole('pemilik');
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/users/edit/' . $id);
        }

        $editUser = $this->userModel->find((int)$id);
        if (!$editUser) {
            $this->flash('error', 'Pengguna tidak ditemukan.');
            $this->redirect('/users');
        }

        $username = $this->input('username');
        $nama     = $this->input('nama_user');
        $telepon  = $this->input('no_telepon');
        $password = $_POST['password'] ?? '';
        $role     = $this->input('role', 'karyawan');

        if (empty($username) || empty($nama) || empty($telepon)) {
            $this->flash('error', 'Username, nama, dan nomor telepon wajib diisi.');
            $this->redirect('/users/edit/' . $id);
        }

        // Cek duplikat username (selain diri sendiri)
        $existing = $this->userModel->findByUsername($username);
        if ($existing && (int)$existing['id_user'] !== (int)$id) {
            $this->flash('error', "Username \"$username\" sudah digunakan.");
            $this->redirect('/users/edit/' . $id);
        }

        $this->userModel->updateUser((int)$id, [
            'username'   => $username,
            'nama_user'  => $nama,
            'no_telepon' => $telepon,
            'password'   => $password,
            'role'       => $role,
        ]);

        $this->flash('success', "Akun \"$username\" berhasil diperbarui.");
        $this->redirect('/users');
    }

    // POST /users/hapus/{id}
    public function delete(string $id): void
    {
        $this->requireRole('pemilik');
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/users');
        }

        // Jangan hapus diri sendiri
        if ((int)$id === (int)($_SESSION['user']['id_user'] ?? 0)) {
            $this->flash('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
            $this->redirect('/users');
        }

        $editUser = $this->userModel->find((int)$id);
        if (!$editUser) {
            $this->flash('error', 'Pengguna tidak ditemukan.');
            $this->redirect('/users');
        }

        try {
            $this->userModel->destroy((int)$id);
            $this->flash('success', 'Akun berhasil dihapus.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Gagal menghapus akun: pengguna mungkin memiliki data pesanan terkait.');
        }
        $this->redirect('/users');
    }
}
