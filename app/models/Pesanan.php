<?php
// ============================================================
// app/models/Pesanan.php
// ============================================================

require_once __DIR__ . '/../core/Model.php';

class Pesanan extends Model
{
    protected string $table      = 'pesanan';
    protected string $primaryKey = 'id_pesanan';

    // Buat pesanan + detail sekaligus (ACID Transaction)
    public function createOrderWithItems(array $orderData, array $items): int
    {
        $this->beginTransaction();
        try {
            // 1. Insert pesanan
            $id = $this->table('pesanan')->insert($orderData);

            // 2. Insert setiap item detail
            foreach ($items as $item) {
                $item['id_pesanan'] = $id;
                $this->table('detail_pesanan')->insert($item);
            }

            // 3. Insert record pembayaran awal (belum lunas)
            $totalBayar = array_sum(array_column($items, 'subtotal'));
            $this->table('pembayaran')->insert([
                'id_pesanan'        => $id,
                'metode_pembayaran' => 'tunai',
                'total_bayar'       => $totalBayar,
                'waktu_pembayaran'  => null,
                'status_pembayaran' => 'belum_lunas',
            ]);

            $this->commit();
            return $id;
        } catch (\Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    // Semua pesanan dengan info user & status pembayaran
    public function allWithDetails(array $filters = []): array
    {
        $qb = $this->table('pesanan p')
            ->select(
                'p.*',
                'u.nama_user',
                'pay.status_pembayaran',
                'pay.metode_pembayaran',
                'pay.total_bayar'
            )
            ->leftJoin('users u', 'p.id_user = u.id_user')
            ->leftJoin('pembayaran pay', 'p.id_pesanan = pay.id_pesanan')
            ->orderBy('p.tanggal_waktu', 'DESC');

        if (!empty($filters['status'])) {
            $qb = $qb->where('p.status_pesanan', '=', $filters['status']);
        }
        if (!empty($filters['tanggal'])) {
            $qb = $qb->whereRaw('DATE(p.tanggal_waktu) = :tgl', [':tgl' => $filters['tanggal']]);
        }

        return $qb->get();
    }

    // Detail pesanan lengkap beserta item
    public function getDetailWithItems(int $id): ?array
    {
        $pesanan = $this->table('pesanan p')
            ->select('p.*', 'u.nama_user', 'u.no_telepon AS no_kasir')
            ->leftJoin('users u', 'p.id_user = u.id_user')
            ->where('p.id_pesanan', '=', $id)
            ->first();

        if (!$pesanan) return null;

        $pesanan['items'] = $this->table('detail_pesanan dp')
            ->select('dp.*', 'm.nama_menu')
            ->leftJoin('menu m', 'dp.id_menu = m.id_menu')
            ->where('dp.id_pesanan', '=', $id)
            ->get();

        $pesanan['pembayaran'] = $this->table('pembayaran')
            ->where('id_pesanan', '=', $id)
            ->first();

        return $pesanan;
    }

    public function updateStatus(int $id, string $status): int
    {
        return $this->save($id, ['status_pesanan' => $status]);
    }

    // Statistik dashboard
    public function countToday(): int
    {
        return $this->table('pesanan')
                    ->whereRaw("DATE(tanggal_waktu) = CURDATE()")
                    ->count();
    }

    public function countByStatus(string $status): int
    {
        return $this->table('pesanan')
                    ->where('status_pesanan', '=', $status)
                    ->count();
    }

    public function countUnpaid(): int
    {
        $row = $this->raw(
            "SELECT COUNT(*) AS cnt
             FROM pembayaran pay
             JOIN pesanan p ON p.id_pesanan = pay.id_pesanan
             WHERE pay.status_pembayaran = 'belum_lunas'
               AND p.status_pesanan != 'dibatalkan'"
        )->fetch();
        return (int)($row['cnt'] ?? 0);
    }

    public function totalOmzetToday(): float
    {
        $row = $this->raw(
            "SELECT COALESCE(SUM(pay.total_bayar),0) AS omzet
             FROM pesanan p
             JOIN pembayaran pay ON p.id_pesanan = pay.id_pesanan
             WHERE DATE(p.tanggal_waktu) = CURDATE()
               AND pay.status_pembayaran = 'lunas'"
        )->fetch();
        return (float)($row['omzet'] ?? 0);
    }

    public function totalOmzetAll(): float
    {
        $row = $this->raw(
            "SELECT COALESCE(SUM(pay.total_bayar),0) AS omzet
             FROM pesanan p
             JOIN pembayaran pay ON p.id_pesanan = pay.id_pesanan
             WHERE pay.status_pembayaran = 'lunas'"
        )->fetch();
        return (float)($row['omzet'] ?? 0);
    }

    public function recentOrders(int $limit = 10): array
    {
        return $this->table('pesanan p')
            ->select('p.id_pesanan', 'p.nama_pelanggan', 'p.metode_pemesanan', 'p.jenis_pesanan',
                     'p.status_pesanan', 'p.tanggal_waktu', 'pay.total_bayar', 'pay.status_pembayaran')
            ->leftJoin('pembayaran pay', 'p.id_pesanan = pay.id_pesanan')
            ->orderBy('p.tanggal_waktu', 'DESC')
            ->limit($limit)
            ->get();
    }
}
