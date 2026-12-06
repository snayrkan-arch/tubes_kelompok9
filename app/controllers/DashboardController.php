<?php
// ============================================================
// app/controllers/DashboardController.php
// ============================================================

require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Pesanan.php';
require_once __DIR__ . '/../models/Menu.php';
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/DetailPesanan.php';

class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();

        $pesananModel  = new Pesanan();
        $menuModel     = new Menu();
        $userModel     = new User();
        $detailModel   = new DetailPesanan();

        $user          = $this->currentUser();
        $isPemilik     = $this->isPemilik();

        $stats = [
            'pesanan_hari_ini' => $pesananModel->countToday(),
            'pesanan_menunggu' => $pesananModel->countByStatus('menunggu'),
            'pesanan_diproses' => $pesananModel->countByStatus('diproses'),
            'belum_dibayar'    => $pesananModel->countUnpaid(),
            'menu_tersedia'    => $menuModel->countAvailable(),
            'menu_habis'       => $menuModel->countHabis(),
            'omzet_hari_ini'   => $pesananModel->totalOmzetToday(),
        ];

        if ($isPemilik) {
            $stats['omzet_total']     = $pesananModel->totalOmzetAll();
            $stats['jumlah_karyawan'] = $userModel->countByRole('karyawan');
        }

        $recentOrders = $pesananModel->recentOrders(10);
        $topMenus     = $detailModel->topMenus(5);
        $flash        = $this->getFlash();

        $this->view('dashboard/index', compact(
            'user', 'isPemilik', 'stats', 'recentOrders', 'topMenus', 'flash'
        ));
    }
}
