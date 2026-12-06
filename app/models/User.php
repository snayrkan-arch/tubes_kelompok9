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
        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        return $this->create($data);
    }

    public function updateUser(int $id, array $data): int
    {
        if (!empty($data['password'])) {
            $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT, ['cost' => 12]);
        } else {
            unset($data['password']);
        }
        return $this->save($id, $data);
    }

    public function verifyPassword(string $plain, string $hash): bool
    {
        return password_verify($plain, $hash);
    }

    public function countByRole(string $role): int
    {
        return $this->table($this->table)
                    ->where('role', '=', $role)
                    ->count();
    }
}
