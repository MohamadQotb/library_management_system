<?php

namespace App\Repositories\Eloquent;

use App\Models\Category;
use App\Repositories\Interfaces\CategoryRepositoryInterface;

class CategoryRepository extends BaseRepository implements CategoryRepositoryInterface
{
    public function __construct(Category $model)
    {
        parent::__construct($model);
    }

    public function deleteIfEmpty(int $id): bool
    {
        $category = $this->model->findOrFail($id);

        if ($category->books()->exists()) {
            return false;
        }

        return (bool) $category->delete();
    }
}
