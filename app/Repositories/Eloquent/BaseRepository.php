<?php

namespace App\Repositories\Eloquent;

use App\Repositories\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;


abstract class BaseRepository implements BaseRepositoryInterface
{
    public function __construct(protected Model $model) {}

    public function all(array $relations = [], array $counts = []): Collection
    {
        return $this->model->with($relations)->withCount($counts)->latest()->get();
    }

    public function show(int $id, array $relations = [], array $counts = []): Model
    {
        return $this->model->with($relations)->withCount($counts)->findOrFail($id);
    }
    public function update(int $id, array $data = []): Model
    {
        $result = $this->model->findOrFail($id);
        $result->update($data);
        return $result->fresh();
    }
    public function create(array $data = []): Model
    {
        return $this->model->create($data);
    }
    public function delete(int $id): bool
    {
        $result = $this->model->findOrFail($id);
        return (bool)$result->delete();
    }
}
