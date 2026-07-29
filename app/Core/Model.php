<?php

namespace App\Core;

abstract class Model
{
    protected string $table = '';
    protected string $primaryKey = 'id';
    protected ?int $restauranteId = null;

    public function __construct(?int $restauranteId = null)
    {
        $this->restauranteId = $restauranteId ?? ($_SESSION['restaurante']['id'] ?? null);
    }

    public function find(int $id): ?array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id";
        $params = ['id' => $id];
        if ($this->restauranteId !== null && $this->hasTenantColumn()) {
            $sql .= ' AND restaurante_id = :rid';
            $params['rid'] = $this->restauranteId;
        }
        return Database::fetch($sql . ' LIMIT 1', $params);
    }

    public function all(string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}`";
        $params = [];
        if ($this->restauranteId !== null && $this->hasTenantColumn()) {
            $sql .= ' WHERE restaurante_id = :rid';
            $params['rid'] = $this->restauranteId;
        }
        $sql .= " ORDER BY {$orderBy}";
        return Database::fetchAll($sql, $params);
    }

    public function create(array $data): int
    {
        if ($this->restauranteId !== null && $this->hasTenantColumn() && !isset($data['restaurante_id'])) {
            $data['restaurante_id'] = $this->restauranteId;
        }
        return Database::insert($this->table, $data);
    }

    public function update(int $id, array $data): int
    {
        $where = "`{$this->primaryKey}` = :id";
        $params = ['id' => $id];
        if ($this->restauranteId !== null && $this->hasTenantColumn()) {
            $where .= ' AND restaurante_id = :rid';
            $params['rid'] = $this->restauranteId;
        }
        return Database::update($this->table, $data, $where, $params);
    }

    public function delete(int $id): int
    {
        $sql = "DELETE FROM `{$this->table}` WHERE `{$this->primaryKey}` = :id";
        $params = ['id' => $id];
        if ($this->restauranteId !== null && $this->hasTenantColumn()) {
            $sql .= ' AND restaurante_id = :rid';
            $params['rid'] = $this->restauranteId;
        }
        return Database::query($sql, $params)->rowCount();
    }

    public function where(string $sqlWhere, array $params = [], string $orderBy = 'id DESC'): array
    {
        $sql = "SELECT * FROM `{$this->table}` WHERE {$sqlWhere}";
        if ($this->restauranteId !== null && $this->hasTenantColumn()) {
            $sql .= ' AND restaurante_id = :_rid';
            $params['_rid'] = $this->restauranteId;
        }
        $sql .= " ORDER BY {$orderBy}";
        return Database::fetchAll($sql, $params);
    }

    public function firstWhere(string $sqlWhere, array $params = []): ?array
    {
        $rows = $this->where($sqlWhere, $params);
        return $rows[0] ?? null;
    }

    protected function hasTenantColumn(): bool
    {
        return true;
    }
}
