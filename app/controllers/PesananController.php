<?php
// ============================================================
// app/controllers/PesananController.php
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Pesanan.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/DetailPesanan.php';

class PesananController extends Controller
{
    private Pesanan      $pesananModel;
    private Menu         $menuModel;
    private DetailPesanan $detailModel;

    public function __construct()
    {
        $this->pesananModel = new Pesanan();
        $this->menuModel    = new Menu();
        $this->detailModel  = new DetailPesanan();
    }

    // GET /pesanan
    public function index(): void
    {
        $this->requireAuth();
        $filters = [
            'status'  => $_GET['status']  ?? '',
            'tanggal' => $_GET['tanggal'] ?? '',
        ];
        $pesanan = $this->pesananModel->allWithDetails($filters);
        $flash   = $this->getFlash();
        $user    = $this->currentUser();
        $this->view('pesanan/index', compact('pesanan', 'flash', 'user', 'filters'));
    }

    // GET /pesanan/baru
    public function create(): void
    {
        $this->requireAuth();
        $menus = $this->menuModel->allAvailable();
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('pesanan/create', compact('menus', 'token', 'flash', 'user'));
    }

    // POST /pesanan/baru
    public function store(): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/pesanan/baru');
        }

        $namaPelanggan  = $this->input('nama_pelanggan');
        $nomorPelanggan = $this->input('nomor_pelanggan');
        $metodePesanan  = $this->input('metode_pemesanan', 'langsung');
        $jenisPesanan   = $this->input('jenis_pesanan', 'dine_in');
        $idMenus        = $_POST['id_menu']  ?? [];
        $jumlahArr      = $_POST['jumlah']   ?? [];

        if (empty($namaPelanggan)) {
            $this->flash('error', 'Nama pelanggan wajib diisi.');
            $this->redirect('/pesanan/baru');
        }

        // Susun item yang jumlahnya > 0
        $items = [];
        $menus = $this->menuModel->allAvailable();
        $menuMap = [];
        foreach ($menus as $m) {
            $menuMap[$m['id_menu']] = $m;
        }

        foreach ($idMenus as $i => $idMenu) {
            $jumlah = (int)($jumlahArr[$i] ?? 0);
            if ($jumlah <= 0) continue;
            if (!isset($menuMap[$idMenu])) continue;
            $harga    = (float)$menuMap[$idMenu]['harga'];
            $items[] = [
                'id_menu'      => (int)$idMenu,
                'jumlah'       => $jumlah,
                'harga_satuan' => $harga,
                'subtotal'     => $harga * $jumlah,
            ];
        }

        if (empty($items)) {
            $this->flash('error', 'Pilih minimal satu menu dengan jumlah lebih dari 0.');
            $this->redirect('/pesanan/baru');
        }

        $orderData = [
            'id_user'          => (int)$_SESSION['user']['id_user'],
            'nama_pelanggan'   => $namaPelanggan,
            'nomor_pelanggan'  => $nomorPelanggan ?: null,
            'metode_pemesanan' => $metodePesanan,
            'jenis_pesanan'    => $jenisPesanan,
            'status_pesanan'   => 'menunggu',
        ];

        try {
            $id = $this->pesananModel->createOrderWithItems($orderData, $items);
            $this->flash('success', "Pesanan #$id berhasil dibuat.");
            $this->redirect('/pesanan/' . $id . '/detail');
        } catch (\Throwable $e) {
            $this->flash('error', 'Gagal menyimpan pesanan: ' . $e->getMessage());
            $this->redirect('/pesanan/baru');
        }
    }

    // GET /pesanan/{id}/detail
    public function detail(string $id): void
    {
        $this->requireAuth();
        $pesanan = $this->pesananModel->getDetailWithItems((int)$id);
        if (!$pesanan) {
            $this->flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('/pesanan');
        }
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('pesanan/detail', compact('pesanan', 'token', 'flash', 'user'));
    }

    // POST /pesanan/{id}/status
    public function updateStatus(string $id): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/pesanan/' . $id . '/detail');
        }

        $status   = $this->input('status_pesanan');
        $allowed  = ['menunggu', 'diproses', 'selesai', 'dibatalkan'];
        if (!in_array($status, $allowed, true)) {
            $this->flash('error', 'Status tidak valid.');
            $this->redirect('/pesanan/' . $id . '/detail');
        }

        $this->pesananModel->updateStatus((int)$id, $status);
        $this->flash('success', 'Status pesanan berhasil diperbarui.');
        $this->redirect('/pesanan/' . $id . '/detail');
    }

    // GET /pesanan/{id}/struk
    public function struk(string $id): void
    {
        $this->requireAuth();
        $pesanan = $this->pesananModel->getDetailWithItems((int)$id);
        if (!$pesanan) {
            $this->flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('/pesanan');
        }
        $user = $this->currentUser();
        $this->view('pesanan/struk', compact('pesanan', 'user'), 'print');
    }

    // POST /pesanan/{id}/hapus
    public function delete(string $id): void
    {
        $this->requireRole('pemilik');
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/pesanan');
        }
        try {
            $this->pesananModel->destroy((int)$id);
            $this->flash('success', 'Pesanan berhasil dihapus.');
        } catch (\Throwable $e) {
            $this->flash('error', 'Gagal menghapus pesanan.');
        }
        $this->redirect('/pesanan');
    }
}
