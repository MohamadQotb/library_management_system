<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Book\IndexBookRequest;
use App\Http\Requests\Book\StoreBookRequest;
use App\Http\Requests\Book\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Repositories\Interfaces\BookRepositoryInterface;

class BookController extends Controller
{
    public function __construct(protected BookRepositoryInterface $bookRepository) {}
    public function index(IndexBookRequest $request)
    {
        $validated = $request->validated();
        $perPage = (int) ($validated['per_page'] ?? 10);
        $books = $this->bookRepository->paginateWithFilters($validated, $perPage);
        return $this->paginatedResponse("Books Retrieved Successfully", BookResource::collection($books), 200);
    }
    public function show(int $id)
    {
        $book = $this->bookRepository->show($id, ['category']);
        return $this->successResponse("Book Retrieved Successfully", new BookResource($book), 200);
    }
    public function store(StoreBookRequest $request)
    {
        $validated = $request->validated();
        $book = $this->bookRepository->create($validated);
        $book->load('category');
        return $this->successResponse("Book Created Successfully", new BookResource($book), 201);
    }
    public function update(UpdateBookRequest $request, int $id)
    {
        $validated = $request->validated();
        $book = $this->bookRepository->update($id, $validated);
        $book->load('category');
        return $this->successResponse("Book Updated Successfully", new BookResource($book), 200);
    }
    public function destroy(int $id)
    {
        $this->bookRepository->delete($id);
        return $this->successResponse("Book Deleted Successfully", null, 200);
    }
}
