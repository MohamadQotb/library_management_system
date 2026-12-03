<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Http\Resources\CategoryResource;
use App\Repositories\Eloquent\CategoryRepository;


class CategoryController extends Controller
{

    public function __construct(protected CategoryRepository $categoryRepository) {}
    public function index()
    {
        $categories = $this->categoryRepository->all();
        return $this->successResponse("Categories Retrieved Successfully", CategoryResource::collection($categories), 200);
    }
    public function create(StoreCategoryRequest $request)
    {
        $data = $request->validated();
        $category = $this->categoryRepository->create($data);
        return $this->successResponse("Category Created Successfully", new CategoryResource($category), 201);
    }
    public function update(int $id, UpdateCategoryRequest $request)
    {
        $data = $request->validated();
        $category = $this->categoryRepository->update($id, $data);
        return $this->successResponse("Category Updated Successfully", new CategoryResource($category), 200);
    }
    public function destroy(int $id)
    {
        if ($this->categoryRepository->hasBooks($id)) {
            return $this->errorResponse(
                "Cannot delete category because it has associated books",
                null,
                409
            );
        }

        $this->categoryRepository->delete($id);

        return $this->successResponse("Category deleted successfully", null, 200);
    }
    public function show(int $id)
    {
        $category = $this->categoryRepository->show($id);
        return $this->successResponse("Category Retrieved Successfully", new CategoryResource($category), 200);
    }
}
