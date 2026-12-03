<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Repositories\Interfaces\CategoryRepositoryInterface;


class CategoryController extends Controller
{

    public function __construct(protected CategoryRepositoryInterface $categoryRepository) {}
    public function index()
    {
        $categories = $this->categoryRepository->all([], ['books']);
        return $this->successResponse("Categories Retrieved Successfully", CategoryResource::collection($categories), 200);
    }
    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $category = $this->categoryRepository->create($data);
        return $this->successResponse("Category Created Successfully", new CategoryResource($category), 201);
    }
    public function update(UpdateCategoryRequest $request, int $id)
    {
        $data = $request->validated();
        $category = $this->categoryRepository->update($id, $data);
        return $this->successResponse("Category Updated Successfully", new CategoryResource($category), 200);
    }
    public function destroy(int $id)
    {
        if (!$this->categoryRepository->deleteIfEmpty($id)) {
            return $this->errorResponse(
                "Cannot delete category because it has associated books",
                null,
                409
            );
        }

        return $this->successResponse("Category deleted successfully", null, 200);
    }
    public function show(int $id)
    {
        $category = $this->categoryRepository->show($id, [], ['books']);
        return $this->successResponse("Category Retrieved Successfully", new CategoryResource($category), 200);
    }
}
