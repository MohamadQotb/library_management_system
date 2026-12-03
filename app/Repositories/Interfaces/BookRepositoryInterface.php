<?php

namespace App\Repositories\Interfaces;

interface BookRepositoryInterface extends BaseRepositoryInterface
{
    public function paginateWithFilters(array $filters = [], int $perPage = 10);
}
