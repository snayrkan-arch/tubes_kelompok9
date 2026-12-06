<?php
// ============================================================
// app/controllers/AuthController.php
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class AuthController extends Controller
{
    private User $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    // GET /login
    public function loginForm(): void
    {
        if (!empty($_SESSION['user'])) {
            $this->redirect('/dashboard');
        }
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $this->view('auth/login', compact('token', 'flash'), 'auth');
    }

    // POST /login
    public function loginPost(): void
    {
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid, silakan coba lagi.');
            $this->redirect('/login');
        }

        $username = $this->input('username');
        $password = $_POST['password'] ?? '';

        $user = $this->userModel->findByUsername($username);

        if (!$user || !$this->userModel->verifyPassword($password, $user['password'])) {
            $this->flash('error', 'Username atau password salah.');
            $this->redirect('/login');
        }

        // Simpan ke session (tanpa password)
        unset($user['password']);
        $_SESSION['user']          = $user;
        $_SESSION['login_time']    = time();

        $this->flash('success', 'Selamat datang, ' . $user['nama_user'] . '!');
        $this->redirect('/dashboard');
    }

    // GET /logout
    public function logout(): void
    {
        session_unset();
        session_destroy();
        session_start();
        $this->flash('success', 'Berhasil keluar dari sistem.');
        $this->redirect('/login');
    }
}
