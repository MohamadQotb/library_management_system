<?php

namespace App\Http\Requests\Book;

use App\Http\Requests\BaseApiRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

class UpdateBookRequest extends BaseApiRequest
{

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $book = $this->route('book');
        $bookId = is_object($book) ? $book->id : $book;
        return [
            'title' => [
                'sometimes',
                'required',
                'string',
                'min:3',
                'max:255',
                Rule::unique('books', 'title')->ignore($bookId),
            ],
            'author'      => ['sometimes', 'required', 'string', 'min:3', 'max:150'],
            'price'       => ['sometimes', 'required', 'numeric', 'min:0', 'max:99999999.99'],
            'category_id' => ['sometimes', 'required', 'integer', 'exists:categories,id'],
        ];
    }
}
