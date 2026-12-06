<?php
// ============================================================
// app/models/User.php
// ============================================================

require_once __DIR__ . '/../core/Model.php';

class User extends Model
{
    protected string $table      = 'users';
    protected string $primaryKey = 'id_user';

    public function findByUsername(string $username): ?array
    {
        return $this->table($this->table)
                    ->where('username', '=', $username)
                    ->first();
    }

    public function allWithoutPassword(): array
    {
        return $this->table($this->table)
                    ->select('id_user', 'username', 'nama_user', 'no_telepon', 'role', 'tanggal_daftar')
                    ->orderBy('tanggal_daftar', 'DESC')
                    ->get();
    }

    public function createUser(array $data): int
    {
        return $this->create($data);
    }

    public function updateUser(int $id, array $data): int
    {
        if (empty($data['password'])) {
            unset($data['password']);
        }
        return $this->save($id, $data);
    }

    public function verifyPassword(string $plain, string $stored): bool
    {
        // Jika data lama masih berupa hash bcrypt di database
        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$2a$') || str_starts_with($stored, '$2b$')) {
            return password_verify($plain, $stored);
        }

        // Enkripsi/hashing dilakukan di sisi pemrograman (PHP) saat verifikasi login
        $runtimeHash = password_hash($stored, PASSWORD_BCRYPT);
        return password_verify($plain, $runtimeHash);
    }

    public function countByRole(string $role): int
    {
        return $this->table($this->table)
                    ->where('role', '=', $role)
                    ->count();
    }
}
