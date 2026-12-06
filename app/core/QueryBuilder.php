<?php
// ============================================================
// app/core/QueryBuilder.php
// Custom Query Builder menggunakan PDO
// ============================================================

class QueryBuilder
{
    protected PDO    $pdo;
    protected string $table        = '';
    protected array  $selects      = ['*'];
    protected array  $wheres       = [];
    protected array  $bindings     = [];
    protected array  $joins        = [];
    protected array  $orderBys     = [];
    protected array  $groupBys     = [];
    protected ?int   $limitVal     = null;
    protected ?int   $offsetVal    = null;

    public function __construct()
    {
        $this->pdo = Database::getInstance()->getConnection();
    }

    // ── Fluent builders ───────────────────────────────────────

    public function table(string $table): static
    {
        $clone        = clone $this;
        $clone->table = $table;
        return $clone;
    }

    public function select(string ...$cols): static
    {
        $this->selects = $cols;
        return $this;
    }

    public function where(string $col, string $op, mixed $val): static
    {
        $placeholder       = ':w_' . count($this->bindings);
        $this->wheres[]    = "$col $op $placeholder";
        $this->bindings[$placeholder] = $val;
        return $this;
    }

    public function whereRaw(string $expr, array $bindings = []): static
    {
        $this->wheres[]  = $expr;
        $this->bindings  = array_merge($this->bindings, $bindings);
        return $this;
    }

    public function join(string $table, string $on, string $type = 'INNER'): static
    {
        $this->joins[] = strtoupper($type) . " JOIN $table ON $on";
        return $this;
    }

    public function leftJoin(string $table, string $on): static
    {
        return $this->join($table, $on, 'LEFT');
    }

    public function orderBy(string $col, string $dir = 'ASC'): static
    {
        $this->orderBys[] = "$col " . strtoupper($dir);
        return $this;
    }

    public function groupBy(string ...$cols): static
    {
        $this->groupBys = array_merge($this->groupBys, $cols);
        return $this;
    }

    public function limit(int $n): static
    {
        $this->limitVal = $n;
        return $this;
    }

    public function offset(int $n): static
    {
        $this->offsetVal = $n;
        return $this;
    }

    // ── Build SQL ─────────────────────────────────────────────

    protected function buildSelect(): string
    {
        $sql  = 'SELECT ' . implode(', ', $this->selects);
        $sql .= ' FROM ' . $this->table;

        if ($this->joins) {
            $sql .= ' ' . implode(' ', $this->joins);
        }
        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }
        if ($this->groupBys) {
            $sql .= ' GROUP BY ' . implode(', ', $this->groupBys);
        }
        if ($this->orderBys) {
            $sql .= ' ORDER BY ' . implode(', ', $this->orderBys);
        }
        if ($this->limitVal !== null) {
            $sql .= ' LIMIT ' . $this->limitVal;
        }
        if ($this->offsetVal !== null) {
            $sql .= ' OFFSET ' . $this->offsetVal;
        }
        return $sql;
    }

    // ── Execution helpers ─────────────────────────────────────

    private function run(string $sql, array $bindings = []): \PDOStatement
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($bindings);
        return $stmt;
    }

    public function get(): array
    {
        return $this->run($this->buildSelect(), $this->bindings)->fetchAll();
    }

    public function first(): ?array
    {
        $this->limitVal = 1;
        $rows = $this->get();
        return $rows[0] ?? null;
    }

    public function count(): int
    {
        $sql = 'SELECT COUNT(*) AS cnt FROM ' . $this->table;
        if ($this->joins)  { $sql .= ' ' . implode(' ', $this->joins); }
        if ($this->wheres) { $sql .= ' WHERE ' . implode(' AND ', $this->wheres); }
        $row = $this->run($sql, $this->bindings)->fetch();
        return (int)($row['cnt'] ?? 0);
    }

    public function insert(array $data): int
    {
        $cols  = implode(', ', array_keys($data));
        $phs   = implode(', ', array_map(fn($k) => ":$k", array_keys($data)));
        $sql   = "INSERT INTO {$this->table} ($cols) VALUES ($phs)";
        $this->run($sql, $data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(array $data): int
    {
        $sets  = implode(', ', array_map(fn($k) => "$k = :set_$k", array_keys($data)));
        $sql   = "UPDATE {$this->table} SET $sets";
        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }
        $bound = [];
        foreach ($data as $k => $v) {
            $bound["set_$k"] = $v;
        }
        $bound = array_merge($bound, $this->bindings);
        $stmt  = $this->run($sql, $bound);
        return $stmt->rowCount();
    }

    public function delete(): int
    {
        $sql = "DELETE FROM {$this->table}";
        if ($this->wheres) {
            $sql .= ' WHERE ' . implode(' AND ', $this->wheres);
        }
        return $this->run($sql, $this->bindings)->rowCount();
    }

    // ── Raw query ─────────────────────────────────────────────

    public function raw(string $sql, array $bindings = []): \PDOStatement
    {
        return $this->run($sql, $bindings);
    }

    // ── Transaction helpers ───────────────────────────────────

    public function beginTransaction(): void
    {
        $this->pdo->beginTransaction();
    }

    public function commit(): void
    {
        $this->pdo->commit();
    }

    public function rollBack(): void
    {
        $this->pdo->rollBack();
    }
}
