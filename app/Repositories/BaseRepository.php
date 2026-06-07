<?php

namespace App\Repositories;

use App\Interfaces\RepositoryInterface;
use Illuminate\Support\Facades\DB;

abstract class BaseRepository implements RepositoryInterface
{
    protected string $tableName = '';

    public function __construct()
    {
        if (empty($this->tableName)) {
            throw new \Exception("Repository error: tableName must be defined in child class.");
        }
    }

    protected function select(): string
    {
        return "SELECT * FROM `{$this->tableName}`";
    }

    public function getAll(): array
    {
        $sql = $this->select() . " ORDER BY name";
        return DB::select($sql);
    }

    public function find(int $id): ?array
    {
        $sql = $this->select() . " WHERE `{$this->tableName}`.id = ?";
        $result = DB::select($sql, [$id]);
        return $result ? (array) $result[0] : null;
    }

    public function create(array $data): ?int
    {
        DB::table($this->tableName)->insert($data);
        return (int) DB::getPdo()->lastInsertId() ?: null;
    }

    public function update(int $id, array $data): ?array
    {
        DB::table($this->tableName)->where('id', $id)->update($data);
        return $this->find($id);
    }

    public function delete(int $id): bool
    {
        return DB::table($this->tableName)->where('id', $id)->delete() > 0;
    }
}
