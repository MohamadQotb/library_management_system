<?php

namespace App\Repositories\Interfaces;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface BaseRepositoryInterface
{
    public function all(array $relations = [], array $counts = []): Collection;
    public function show(int $id, array $relations = [], array $counts = []): Model;
    public function update(int $id, array $data = []): Model;
    public function create(array $data = []): Model;
    public function delete(int $id): bool;
}
