<?php

namespace App\Interfaces;

interface RepositoryInterface
{
    public function getAll(): array;
    public function find(int $id): ?array;
    public function create(array $data): ?int;
    public function update(int $id, array $data): ?array;
    public function delete(int $id): bool;
}
