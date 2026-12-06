<?php
// ============================================================
// app/controllers/PembayaranController.php
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Pembayaran.php';
require_once __DIR__ . '/../models/Pesanan.php';
require_once __DIR__ . '/../models/DetailPesanan.php';

class PembayaranController extends Controller
{
    private Pembayaran   $pembayaranModel;
    private Pesanan      $pesananModel;
    private DetailPesanan $detailModel;

    public function __construct()
    {
        $this->pembayaranModel = new Pembayaran();
        $this->pesananModel    = new Pesanan();
        $this->detailModel     = new DetailPesanan();
    }

    // GET /pembayaran/{id_pesanan}
    public function form(string $idPesanan): void
    {
        $this->requireAuth();
        $pesanan    = $this->pesananModel->getDetailWithItems((int)$idPesanan);
        if (!$pesanan) {
            $this->flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('/pesanan');
        }
        if ($pesanan['pembayaran']['status_pembayaran'] === 'lunas') {
            $this->flash('info', 'Pesanan ini sudah lunas.');
            $this->redirect('/pesanan/' . $idPesanan . '/detail');
        }
        $token = $this->generateToken();
        $flash = $this->getFlash();
        $user  = $this->currentUser();
        $this->view('pembayaran/proses', compact('pesanan', 'token', 'flash', 'user'));
    }

    // POST /pembayaran/{id_pesanan}/proses
    public function proses(string $idPesanan): void
    {
        $this->requireAuth();
        if (!$this->verifyToken()) {
            $this->flash('error', 'Token tidak valid.');
            $this->redirect('/pembayaran/' . $idPesanan);
        }

        $pesanan = $this->pesananModel->getDetailWithItems((int)$idPesanan);
        if (!$pesanan) {
            $this->flash('error', 'Pesanan tidak ditemukan.');
            $this->redirect('/pesanan');
        }

        $metode = $this->input('metode_pembayaran', 'tunai');
        if (!in_array($metode, ['tunai', 'qris'], true)) {
            $this->flash('error', 'Metode pembayaran tidak valid.');
            $this->redirect('/pembayaran/' . $idPesanan);
        }

        try {
            $this->pembayaranModel->processPayment((int)$idPesanan, $metode);
            $this->flash('success', 'Pembayaran berhasil dicatat. Pesanan selesai!');
            $this->redirect('/pesanan/' . $idPesanan . '/struk');
        } catch (\Throwable $e) {
            $this->flash('error', 'Gagal memproses pembayaran: ' . $e->getMessage());
            $this->redirect('/pembayaran/' . $idPesanan);
        }
    }
}
