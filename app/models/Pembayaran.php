<?php
// ============================================================
// app/models/Pembayaran.php
// ============================================================

require_once __DIR__ . '/../core/Model.php';

class Pembayaran extends Model
{
    protected string $table      = 'pembayaran';
    protected string $primaryKey = 'id_pembayaran';

    public function getByPesanan(int $idPesanan): ?array
    {
        return $this->table($this->table)
                    ->where('id_pesanan', '=', $idPesanan)
                    ->first();
    }

    // Proses pelunasan pembayaran (ACID Transaction)
    public function processPayment(int $idPesanan, string $metode): bool
    {
        $this->beginTransaction();
        try {
            // Update pembayaran → lunas
            $this->table('pembayaran')
                 ->where('id_pesanan', '=', $idPesanan)
                 ->update([
                     'metode_pembayaran' => $metode,
                     'waktu_pembayaran'  => date('Y-m-d H:i:s'),
                     'status_pembayaran' => 'lunas',
                 ]);

            // Update status pesanan → selesai
            $this->table('pesanan')
                 ->where('id_pesanan', '=', $idPesanan)
                 ->update(['status_pesanan' => 'selesai']);

            $this->commit();
            return true;
        } catch (\Throwable $e) {
            $this->rollBack();
            throw $e;
        }
    }

    public function getWithPesanan(int $idPesanan): ?array
    {
        return $this->table('pembayaran pay')
                    ->select('pay.*', 'p.nama_pelanggan', 'p.jenis_pesanan',
                             'p.metode_pemesanan', 'p.tanggal_waktu', 'u.nama_user')
                    ->leftJoin('pesanan p', 'pay.id_pesanan = p.id_pesanan')
                    ->leftJoin('users u', 'p.id_user = u.id_user')
                    ->where('pay.id_pesanan', '=', $idPesanan)
                    ->first();
    }
}
