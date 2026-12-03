<?php

namespace App\Http\Requests\Book;

use App\Http\Requests\BaseApiRequest;
use Illuminate\Contracts\Validation\ValidationRule;

class StoreBookRequest extends BaseApiRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => "required|string|min:3|max:255|unique:books,title",
            "author" => "required|string|min:3|max:150",
            "price" => "required|numeric|min:0|max:99999999.99",
            "category_id" => "required|integer|exists:categories,id",
        ];
    }
}
