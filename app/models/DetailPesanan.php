<?php
// ============================================================
// app/models/DetailPesanan.php
// ============================================================

require_once __DIR__ . '/../core/Model.php';

class DetailPesanan extends Model
{
    protected string $table      = 'detail_pesanan';
    protected string $primaryKey = 'id_detail';

    public function getByPesanan(int $idPesanan): array
    {
        return $this->table('detail_pesanan dp')
                    ->select('dp.*', 'm.nama_menu', 'm.status_menu')
                    ->leftJoin('menu m', 'dp.id_menu = m.id_menu')
                    ->where('dp.id_pesanan', '=', $idPesanan)
                    ->get();
    }

    public function topMenus(int $limit = 5): array
    {
        return $this->table('detail_pesanan dp')
                    ->select('m.nama_menu', 'SUM(dp.jumlah) AS total_terjual')
                    ->leftJoin('menu m', 'dp.id_menu = m.id_menu')
                    ->groupBy('dp.id_menu', 'm.nama_menu')
                    ->orderBy('total_terjual', 'DESC')
                    ->limit($limit)
                    ->get();
    }
}
