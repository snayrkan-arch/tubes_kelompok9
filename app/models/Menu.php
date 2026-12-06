<?php
// ============================================================
// app/models/Menu.php
// ============================================================

require_once __DIR__ . '/../core/Model.php';

class Menu extends Model
{
    protected string $table      = 'menu';
    protected string $primaryKey = 'id_menu';

    public function allAvailable(): array
    {
        return $this->table($this->table)
                    ->where('status_menu', '=', 'tersedia')
                    ->orderBy('nama_menu', 'ASC')
                    ->get();
    }

    public function allMenu(): array
    {
        return $this->table($this->table)
                    ->orderBy('nama_menu', 'ASC')
                    ->get();
    }

    public function toggleStatus(int $id): int
    {
        $menu = $this->find($id);
        if (!$menu) return 0;
        $newStatus = $menu['status_menu'] === 'tersedia' ? 'habis' : 'tersedia';
        return $this->save($id, ['status_menu' => $newStatus]);
    }

    public function countAvailable(): int
    {
        return $this->table($this->table)
                    ->where('status_menu', '=', 'tersedia')
                    ->count();
    }

    public function countHabis(): int
    {
        return $this->table($this->table)
                    ->where('status_menu', '=', 'habis')
                    ->count();
    }
}
