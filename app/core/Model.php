<?php
// ============================================================
// app/core/Model.php
// Base Model — wraps QueryBuilder
// ============================================================

abstract class Model extends QueryBuilder
{
    protected string $table      = '';
    protected string $primaryKey = 'id';

    public function __construct()
    {
        parent::__construct();
    }

    // Shorthand: find by PK
    public function find(int $id): ?array
    {
        return $this->table($this->table)
                    ->where($this->primaryKey, '=', $id)
                    ->first();
    }

    // All rows
    public function all(string $orderCol = '', string $dir = 'ASC'): array
    {
        $qb = $this->table($this->table);
        if ($orderCol) {
            $qb = $qb->orderBy($orderCol, $dir);
        }
        return $qb->get();
    }

    // Create
    public function create(array $data): int
    {
        return $this->table($this->table)->insert($data);
    }

    // Update by PK
    public function save(int $id, array $data): int
    {
        return $this->table($this->table)
                    ->where($this->primaryKey, '=', $id)
                    ->update($data);
    }

    // Delete by PK
    public function destroy(int $id): int
    {
        return $this->table($this->table)
                    ->where($this->primaryKey, '=', $id)
                    ->delete();
    }
}
